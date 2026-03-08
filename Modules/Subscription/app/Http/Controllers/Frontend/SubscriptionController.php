<?php

namespace Modules\Subscription\app\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Modules\Subscription\app\Models\SubscriptionInvoice;
use Modules\Subscription\app\Models\SubscriptionPlan;
use Modules\Subscription\app\Models\UserSubscription;
use Razorpay\Api\Api;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class SubscriptionController extends Controller
{
    public function pricing()
    {
        $plans = SubscriptionPlan::with(['features' => function ($query) {
            $query->where('is_active', 1)->orderBy('sort_order');
        }])->where('is_active', 1)->orderBy('sort_order')->get();

        $basicPayment = Cache::get('basic_payment');
        $paymentSetting = Cache::get('payment_setting');

        $gateways = [
            'stripe' => $basicPayment && $basicPayment->stripe_status === 'active' && !empty($basicPayment->stripe_secret),
            'paypal' => $basicPayment && $basicPayment->paypal_status === 'active' && !empty($basicPayment->paypal_client_id) && !empty($basicPayment->paypal_secret_key),
            'razorpay' => $paymentSetting && $paymentSetting->razorpay_status === 'active' && !empty($paymentSetting->razorpay_key) && !empty($paymentSetting->razorpay_secret),
        ];

        return view('subscription::frontend.pricing', compact('plans', 'gateways'));
    }

    public function mySubscription()
    {
        $user = userAuth();
        $subscription = UserSubscription::with('plan')->where('user_id', $user->id)->latest('id')->first();
        $invoices = SubscriptionInvoice::whereHas('userSubscription', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->latest('id')->paginate(10);

        return view('subscription::frontend.my-subscription', compact('subscription', 'invoices'));
    }

    public function subscribeStripe(Request $request): RedirectResponse
    {
        // Fallback: if frontend JS doesn't switch form action, route by selected gateway here.
        if ($request->filled('gateway') && $request->gateway !== 'stripe') {
            if ($request->gateway === 'paypal') {
                return $this->subscribePaypal($request);
            }

            if ($request->gateway === 'razorpay') {
                return $this->subscribeRazorpay($request);
            }

            return back()->with(['messege' => __('Selected gateway is invalid.'), 'alert-type' => 'error']);
        }

        $validated = $request->validate([
            'plan_id' => ['required', 'exists:subscription_plans,id'],
            'billing_cycle' => ['required', 'in:monthly,yearly'],
        ]);

        $plan = SubscriptionPlan::where('is_active', 1)->findOrFail($validated['plan_id']);
        $user = userAuth();
        $amount = $this->getPlanAmount($plan, $validated['billing_cycle']);

        $basicPayment = Cache::get('basic_payment');

        if (!$basicPayment || $basicPayment->stripe_status !== 'active' || empty($basicPayment->stripe_secret)) {
            return back()->with(['messege' => __('Stripe is not configured right now.'), 'alert-type' => 'error']);
        }

        \Stripe\Stripe::setApiKey($basicPayment->stripe_secret);

        $session = \Stripe\Checkout\Session::create([
            'mode' => 'subscription',
            'customer_email' => $user->email,
            'line_items' => [[
                'price_data' => [
                    'currency' => strtolower($plan->currency_code),
                    'unit_amount' => (int) round($amount * 100),
                    'recurring' => [
                        'interval' => $validated['billing_cycle'] === 'yearly' ? 'year' : 'month',
                    ],
                    'product_data' => [
                        'name' => $plan->name,
                    ],
                ],
                'quantity' => 1,
            ]],
            'metadata' => [
                'user_id' => (string) $user->id,
                'plan_id' => (string) $plan->id,
                'billing_cycle' => $validated['billing_cycle'],
            ],
            'success_url' => route('subscription.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('subscription.pricing'),
        ]);

        return redirect()->away($session->url);
    }

    public function subscribePaypal(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'plan_id' => ['required', 'exists:subscription_plans,id'],
            'billing_cycle' => ['required', 'in:monthly,yearly'],
        ]);

        $plan = SubscriptionPlan::where('is_active', 1)->findOrFail($validated['plan_id']);
        $basicPayment = Cache::get('basic_payment');

        if (!$basicPayment || $basicPayment->paypal_status !== 'active' || empty($basicPayment->paypal_client_id) || empty($basicPayment->paypal_secret_key)) {
            return back()->with(['messege' => __('PayPal is not configured right now.'), 'alert-type' => 'error']);
        }

        config(['paypal.mode' => $basicPayment->paypal_account_mode]);

        if ($basicPayment->paypal_account_mode === 'sandbox') {
            config(['paypal.sandbox.client_id' => $basicPayment->paypal_client_id]);
            config(['paypal.sandbox.client_secret' => $basicPayment->paypal_secret_key]);
        } else {
            config(['paypal.live.client_id' => $basicPayment->paypal_client_id]);
            config(['paypal.live.client_secret' => $basicPayment->paypal_secret_key]);
        }

        $amount = $this->getPlanAmount($plan, $validated['billing_cycle']);

        try {
            $provider = new PayPalClient();
            $provider->setApiCredentials(config('paypal'));
            $provider->getAccessToken();

            $response = $provider->createOrder([
                'intent' => 'CAPTURE',
                'application_context' => [
                    'return_url' => route('subscription.paypal.success'),
                    'cancel_url' => route('subscription.pricing'),
                ],
                'purchase_units' => [[
                    'amount' => [
                        'currency_code' => strtoupper($plan->currency_code),
                        'value' => number_format($amount, 2, '.', ''),
                    ],
                ]],
            ]);
        } catch (\Exception $exception) {
            info($exception->getMessage());
            return back()->with(['messege' => __('Payment failed, please try again.'), 'alert-type' => 'error']);
        }

        if (!isset($response['id'])) {
            return back()->with(['messege' => __('Payment failed, please try again.'), 'alert-type' => 'error']);
        }

        Session::put('subscription_checkout', [
            'user_id' => userAuth()->id,
            'plan_id' => $plan->id,
            'billing_cycle' => $validated['billing_cycle'],
            'amount' => (float) $amount,
            'currency_code' => strtoupper($plan->currency_code),
            'gateway' => 'paypal',
        ]);

        foreach ($response['links'] as $link) {
            if (($link['rel'] ?? null) === 'approve') {
                return redirect()->away($link['href']);
            }
        }

        Session::forget('subscription_checkout');
        return back()->with(['messege' => __('Payment failed, please try again.'), 'alert-type' => 'error']);
    }

    public function paypalSuccess(Request $request): RedirectResponse
    {
        $checkout = Session::get('subscription_checkout');
        $basicPayment = Cache::get('basic_payment');

        if (!$checkout || empty($request->token) || !$basicPayment) {
            return redirect()->route('subscription.pricing')->with(['messege' => __('Payment verification failed.'), 'alert-type' => 'error']);
        }

        config(['paypal.mode' => $basicPayment->paypal_account_mode]);

        if ($basicPayment->paypal_account_mode === 'sandbox') {
            config(['paypal.sandbox.client_id' => $basicPayment->paypal_client_id]);
            config(['paypal.sandbox.client_secret' => $basicPayment->paypal_secret_key]);
        } else {
            config(['paypal.live.client_id' => $basicPayment->paypal_client_id]);
            config(['paypal.live.client_secret' => $basicPayment->paypal_secret_key]);
        }

        try {
            $provider = new PayPalClient();
            $provider->setApiCredentials(config('paypal'));
            $provider->getAccessToken();
            $response = $provider->capturePaymentOrder($request->token);
        } catch (\Exception $exception) {
            info($exception->getMessage());
            return redirect()->route('subscription.pricing')->with(['messege' => __('Payment verification failed.'), 'alert-type' => 'error']);
        }

        if (($response['status'] ?? null) !== 'COMPLETED') {
            Session::forget('subscription_checkout');
            return redirect()->route('subscription.pricing')->with(['messege' => __('Payment failed, please try again.'), 'alert-type' => 'error']);
        }

        $plan = SubscriptionPlan::where('is_active', 1)->find($checkout['plan_id']);

        if (!$plan || (int) $checkout['user_id'] !== userAuth()->id) {
            Session::forget('subscription_checkout');
            return redirect()->route('subscription.pricing')->with(['messege' => __('Subscription checkout data is invalid.'), 'alert-type' => 'error']);
        }

        $captureId = $response['purchase_units'][0]['payments']['captures'][0]['id'] ?? $request->token;
        $paidAmount = (float) ($response['purchase_units'][0]['payments']['captures'][0]['amount']['value'] ?? $checkout['amount']);
        $paidCurrency = strtoupper($response['purchase_units'][0]['payments']['captures'][0]['amount']['currency_code'] ?? $checkout['currency_code']);

        $this->activateManualSubscription(
            userAuth()->id,
            $plan->id,
            $checkout['billing_cycle'],
            'paypal',
            $captureId,
            $paidAmount,
            $paidCurrency
        );

        Session::forget('subscription_checkout');
        return redirect()->route('student.subscription')->with(['messege' => __('Subscription activated successfully.'), 'alert-type' => 'success']);
    }

    public function subscribeRazorpay(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => ['required', 'exists:subscription_plans,id'],
            'billing_cycle' => ['required', 'in:monthly,yearly'],
        ]);

        $paymentSetting = Cache::get('payment_setting');

        if (!$paymentSetting || $paymentSetting->razorpay_status !== 'active' || empty($paymentSetting->razorpay_key) || empty($paymentSetting->razorpay_secret)) {
            return back()->with(['messege' => __('Razorpay is not configured right now.'), 'alert-type' => 'error']);
        }

        $plan = SubscriptionPlan::where('is_active', 1)->findOrFail($validated['plan_id']);
        $amount = $this->getPlanAmount($plan, $validated['billing_cycle']);

        Session::put('subscription_checkout', [
            'user_id' => userAuth()->id,
            'plan_id' => $plan->id,
            'billing_cycle' => $validated['billing_cycle'],
            'amount' => (float) $amount,
            'currency_code' => strtoupper($plan->currency_code),
            'gateway' => 'razorpay',
        ]);

        return view('subscription::frontend.razorpay-checkout', [
            'razorpayKey' => $paymentSetting->razorpay_key,
            'razorpayName' => $paymentSetting->razorpay_name ?? cache()->get('setting')->app_name,
            'razorpayDescription' => $paymentSetting->razorpay_description ?? __('Subscription payment'),
            'razorpayImage' => !empty($paymentSetting->razorpay_image) ? asset($paymentSetting->razorpay_image) : '',
            'razorpayThemeColor' => $paymentSetting->razorpay_theme_color ?? '#3c7be5',
            'amount' => $amount,
            'currencyCode' => strtoupper($plan->currency_code),
        ]);
    }

    public function razorpaySuccess(Request $request): RedirectResponse
    {
        $request->validate([
            'razorpay_payment_id' => ['required', 'string'],
        ]);

        $checkout = Session::get('subscription_checkout');
        $paymentSetting = Cache::get('payment_setting');

        if (
            !$checkout ||
            ($checkout['gateway'] ?? null) !== 'razorpay' ||
            (int) ($checkout['user_id'] ?? 0) !== userAuth()->id ||
            !$paymentSetting ||
            empty($paymentSetting->razorpay_key) ||
            empty($paymentSetting->razorpay_secret)
        ) {
            return redirect()->route('subscription.pricing')->with(['messege' => __('Payment verification failed.'), 'alert-type' => 'error']);
        }

        try {
            $api = new Api($paymentSetting->razorpay_key, $paymentSetting->razorpay_secret);
            $payment = $api->payment->fetch($request->razorpay_payment_id);

            if (($payment['status'] ?? '') !== 'captured') {
                $payment = $api->payment->fetch($request->razorpay_payment_id)->capture([
                    'amount' => $payment['amount'],
                ]);
            }
        } catch (\Exception $exception) {
            info($exception->getMessage());
            return redirect()->route('subscription.pricing')->with(['messege' => __('Payment failed, please try again.'), 'alert-type' => 'error']);
        }

        $plan = SubscriptionPlan::where('is_active', 1)->find($checkout['plan_id']);
        if (!$plan) {
            Session::forget('subscription_checkout');
            return redirect()->route('subscription.pricing')->with(['messege' => __('Plan not found.'), 'alert-type' => 'error']);
        }

        $this->activateManualSubscription(
            userAuth()->id,
            $plan->id,
            $checkout['billing_cycle'],
            'razorpay',
            $request->razorpay_payment_id,
            ((float) ($payment['amount'] ?? 0)) / 100,
            strtoupper($payment['currency'] ?? $checkout['currency_code'])
        );

        Session::forget('subscription_checkout');
        return redirect()->route('student.subscription')->with(['messege' => __('Subscription activated successfully.'), 'alert-type' => 'success']);
    }

    public function success(Request $request): RedirectResponse
    {
        $request->validate([
            'session_id' => ['required', 'string'],
        ]);

        $basicPayment = Cache::get('basic_payment');

        if (!$basicPayment || empty($basicPayment->stripe_secret)) {
            return redirect()->route('subscription.pricing')->with(['messege' => __('Stripe is not configured.'), 'alert-type' => 'error']);
        }

        \Stripe\Stripe::setApiKey($basicPayment->stripe_secret);

        $session = \Stripe\Checkout\Session::retrieve($request->session_id, ['expand' => ['subscription']]);

        if (!$session || $session->status !== 'complete') {
            return redirect()->route('subscription.pricing')->with(['messege' => __('Payment verification failed.'), 'alert-type' => 'error']);
        }

        $subscriptionData = $session->subscription;
        $userId = (int) ($session->metadata->user_id ?? userAuth()->id);
        $planId = (int) ($session->metadata->plan_id ?? 0);

        if (!$planId) {
            return redirect()->route('subscription.pricing')->with(['messege' => __('Plan information missing.'), 'alert-type' => 'error']);
        }

        UserSubscription::where('user_id', $userId)->whereIn('status', ['active', 'trialing', 'past_due'])->update([
            'status' => 'cancelled',
            'auto_renew' => false,
            'cancelled_at' => now(),
        ]);

        $userSubscription = UserSubscription::updateOrCreate(
            ['gateway_sub_id' => $subscriptionData->id],
            [
                'user_id' => $userId,
                'plan_id' => $planId,
                'status' => $subscriptionData->status,
                'starts_at' => isset($subscriptionData->current_period_start) ? Carbon::createFromTimestamp($subscriptionData->current_period_start) : now(),
                'ends_at' => isset($subscriptionData->current_period_end) ? Carbon::createFromTimestamp($subscriptionData->current_period_end) : null,
                'gateway' => 'stripe',
                'auto_renew' => !($subscriptionData->cancel_at_period_end ?? false),
                'cancelled_at' => null,
            ]
        );

        SubscriptionInvoice::updateOrCreate(
            ['gateway_txn_id' => $session->id],
            [
                'user_subscription_id' => $userSubscription->id,
                'amount' => ($session->amount_total ?? 0) / 100,
                'currency_code' => strtoupper($session->currency ?? 'USD'),
                'status' => 'paid',
                'paid_at' => now(),
            ]
        );

        return redirect()->route('student.subscription')->with(['messege' => __('Subscription activated successfully.'), 'alert-type' => 'success']);
    }

    public function cancel(Request $request): RedirectResponse
    {
        $request->validate([
            'subscription_id' => ['required', 'integer', 'exists:user_subscriptions,id'],
        ]);

        $subscription = UserSubscription::where('id', $request->subscription_id)
            ->where('user_id', userAuth()->id)
            ->firstOrFail();

        if ($subscription->gateway === 'stripe' && $subscription->gateway_sub_id) {
            $basicPayment = Cache::get('basic_payment');

            if ($basicPayment && !empty($basicPayment->stripe_secret)) {
                \Stripe\Stripe::setApiKey($basicPayment->stripe_secret);
                \Stripe\Subscription::update($subscription->gateway_sub_id, [
                    'cancel_at_period_end' => true,
                ]);
            }
        }

        $subscription->update([
            'auto_renew' => false,
            'status' => 'cancel_pending',
            'cancelled_at' => now(),
        ]);

        return back()->with(['messege' => __('Subscription will be cancelled at period end.'), 'alert-type' => 'success']);
    }

    private function getPlanAmount(SubscriptionPlan $plan, string $billingCycle): float
    {
        return (float) ($billingCycle === 'yearly' ? ($plan->yearly_price ?? ($plan->monthly_price * 12)) : $plan->monthly_price);
    }

    private function getSubscriptionEndDate(string $billingCycle): Carbon
    {
        return $billingCycle === 'yearly' ? now()->addYear() : now()->addMonth();
    }

    private function activateManualSubscription(
        int $userId,
        int $planId,
        string $billingCycle,
        string $gateway,
        string $gatewayTxnId,
        float $amount,
        string $currencyCode
    ): void {
        UserSubscription::where('user_id', $userId)
            ->whereIn('status', ['active', 'trialing', 'past_due', 'cancel_pending'])
            ->update([
                'status' => 'cancelled',
                'auto_renew' => false,
                'cancelled_at' => now(),
            ]);

        $subscription = UserSubscription::create([
            'user_id' => $userId,
            'plan_id' => $planId,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => $this->getSubscriptionEndDate($billingCycle),
            'gateway' => $gateway,
            'gateway_sub_id' => $gatewayTxnId,
            'auto_renew' => false,
            'cancelled_at' => null,
        ]);

        SubscriptionInvoice::create([
            'user_subscription_id' => $subscription->id,
            'amount' => $amount,
            'currency_code' => strtoupper($currencyCode),
            'status' => 'paid',
            'gateway_txn_id' => $gatewayTxnId,
            'paid_at' => now(),
        ]);
    }
}
