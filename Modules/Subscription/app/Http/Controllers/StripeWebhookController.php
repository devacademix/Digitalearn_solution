<?php

namespace Modules\Subscription\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Modules\Subscription\app\Models\SubscriptionInvoice;
use Modules\Subscription\app\Models\UserSubscription;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $basicPayment = Cache::get('basic_payment');
        $secret = env('STRIPE_SUBSCRIPTION_WEBHOOK_SECRET');

        if (!$basicPayment || empty($basicPayment->stripe_secret) || empty($secret)) {
            return response()->json(['message' => 'Webhook secret missing'], 400);
        }

        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature');

        try {
            \Stripe\Stripe::setApiKey($basicPayment->stripe_secret);
            $event = \Stripe\Webhook::constructEvent($payload, $signature, $secret);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        switch ($event->type) {
            case 'customer.subscription.updated':
            case 'customer.subscription.created':
                $subscription = $event->data->object;
                $record = UserSubscription::where('gateway_sub_id', $subscription->id)->first();
                if ($record) {
                    $record->update([
                        'status' => $subscription->status,
                        'starts_at' => isset($subscription->current_period_start) ? Carbon::createFromTimestamp($subscription->current_period_start) : $record->starts_at,
                        'ends_at' => isset($subscription->current_period_end) ? Carbon::createFromTimestamp($subscription->current_period_end) : $record->ends_at,
                        'auto_renew' => !($subscription->cancel_at_period_end ?? false),
                    ]);
                }
                break;

            case 'customer.subscription.deleted':
                $subscription = $event->data->object;
                UserSubscription::where('gateway_sub_id', $subscription->id)->update([
                    'status' => 'cancelled',
                    'auto_renew' => false,
                    'cancelled_at' => now(),
                    'ends_at' => isset($subscription->ended_at) ? Carbon::createFromTimestamp($subscription->ended_at) : now(),
                ]);
                break;

            case 'invoice.paid':
                $invoice = $event->data->object;
                $record = UserSubscription::where('gateway_sub_id', $invoice->subscription ?? null)->first();
                if ($record) {
                    SubscriptionInvoice::updateOrCreate(
                        ['gateway_txn_id' => $invoice->id],
                        [
                            'user_subscription_id' => $record->id,
                            'amount' => ($invoice->amount_paid ?? 0) / 100,
                            'currency_code' => strtoupper($invoice->currency ?? 'USD'),
                            'status' => 'paid',
                            'paid_at' => now(),
                        ]
                    );

                    $record->update(['status' => 'active']);
                }
                break;

            case 'invoice.payment_failed':
                $invoice = $event->data->object;
                UserSubscription::where('gateway_sub_id', $invoice->subscription ?? null)->update([
                    'status' => 'past_due',
                ]);
                break;
        }

        return response()->json(['received' => true]);
    }
}
