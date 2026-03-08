@php
    $canShowSubscription = class_exists(\Nwidart\Modules\Facades\Module::class)
        && \Nwidart\Modules\Facades\Module::isEnabled('Subscription')
        && \Illuminate\Support\Facades\Route::has('subscription.pricing');

    $subscriptionPlans = collect();
    $subscriptionGateways = ['stripe' => false, 'paypal' => false, 'razorpay' => false];

    $featureRouteMap = [
        'training_sessions' => 'training-sessions',
        'resume_review' => 'resume-review',
        'linkedin_optimization' => 'linkedin-optimization',
        'job_application_support' => 'job-application-support',
        'community_access' => 'community-access',
        'mock_interviews' => 'mock-interviews',
        'career_mentor' => 'personalized-career-mentor',
        'priority_support' => 'priority-support',
    ];

    if ($canShowSubscription) {
        $subscriptionPlans = \Modules\Subscription\app\Models\SubscriptionPlan::with([
            'features' => function ($query) {
                $query->where('is_active', 1)->orderBy('sort_order');
            },
        ])->where('is_active', 1)->orderBy('sort_order')->take(3)->get();

        $basicPayment = cache()->get('basic_payment');
        $paymentSetting = cache()->get('payment_setting');

        $subscriptionGateways = [
            'stripe' => $basicPayment && $basicPayment->stripe_status === 'active' && !empty($basicPayment->stripe_secret),
            'paypal' => $basicPayment && $basicPayment->paypal_status === 'active' && !empty($basicPayment->paypal_client_id) && !empty($basicPayment->paypal_secret_key),
            'razorpay' => $paymentSetting && $paymentSetting->razorpay_status === 'active' && !empty($paymentSetting->razorpay_key) && !empty($paymentSetting->razorpay_secret),
        ];
    }
@endphp

@if ($canShowSubscription && $subscriptionPlans->count() > 0)
    @push('styles')
        <style>
            .hsp-wrap {
                border-radius: 24px;
            }

            .hsp-card {
                position: relative;
                border-radius: 22px;
                padding: 1px;
                background: linear-gradient(135deg, rgba(59, 130, 246, 0.34), rgba(16, 185, 129, 0.28), rgba(99, 102, 241, 0.25));
                box-shadow: 0 16px 44px rgba(15, 23, 42, 0.08);
                transition: transform .25s ease, box-shadow .25s ease;
                height: 100%;
            }

            .hsp-card:hover {
                transform: translateY(-6px);
                box-shadow: 0 24px 56px rgba(15, 23, 42, 0.13);
            }

            .hsp-inner {
                background: linear-gradient(180deg, #ffffff 0%, #f9fbff 100%);
                border-radius: 21px;
                display: flex;
                flex-direction: column;
                height: 100%;
                overflow: hidden;
            }

            .hsp-head {
                text-align: center;
                color: #fff;
                padding: 22px 18px 16px;
            }

            .hsp-popular {
                margin-top: 8px;
                display: inline-flex;
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: .3px;
                background: rgba(255, 255, 255, 0.2);
                border: 1px solid rgba(255, 255, 255, 0.35);
                border-radius: 999px;
                padding: 4px 10px;
            }

            .hsp-body {
                padding: 20px;
                display: flex;
                flex-direction: column;
                flex: 1;
            }

            .hsp-price {
                font-size: 30px;
                font-weight: 800;
                color: #0f172a;
                line-height: 1.15;
                margin-bottom: 6px;
            }

            .hsp-price small {
                font-size: 14px;
                color: #64748b;
                font-weight: 600;
            }

            .hsp-yearly {
                color: #64748b;
                font-size: 12px;
                margin-bottom: 14px;
            }

            .hsp-features {
                list-style: none;
                padding: 0;
                margin: 0 0 16px;
                display: flex;
                flex-direction: column;
                gap: 9px;
                flex: 1;
            }

            .hsp-features li {
                display: flex;
                align-items: flex-start;
                gap: 9px;
                color: #334155;
                font-size: 13px;
                line-height: 1.35;
            }

            .hsp-check {
                width: 16px;
                height: 16px;
                border-radius: 999px;
                background: linear-gradient(135deg, #22c55e, #14b8a6);
                color: #fff;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 9px;
                margin-top: 1px;
                flex: 0 0 auto;
            }

            .hsp-feature-link {
                color: #0f172a;
                text-decoration: underline;
                text-underline-offset: 2px;
                transition: color .2s ease;
            }

            .hsp-feature-link:hover {
                color: #2563eb;
            }

            .hsp-select {
                border-radius: 10px;
                border: 1px solid #dbe5f1;
                box-shadow: none;
                font-size: 13px;
            }

            .hsp-btn {
                border: 0;
                width: 100%;
                border-radius: 11px;
                padding: 11px 14px;
                font-weight: 700;
                color: #fff;
                background: linear-gradient(135deg, #2563eb, #4f46e5);
                box-shadow: 0 11px 24px rgba(37, 99, 235, 0.24);
                transition: transform .2s ease, box-shadow .2s ease;
            }

            .hsp-btn:hover {
                transform: translateY(-1px);
                box-shadow: 0 15px 26px rgba(79, 70, 229, 0.28);
            }
        </style>
    @endpush

    <section class="section-py-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section__title text-center mb-50">
                        <span class="sub-title">{{ __('Flexible Plans') }}</span>
                        <h2 class="title">{{ __('Subscription Plans') }}</h2>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                @foreach ($subscriptionPlans as $plan)
                    <div class="col-xl-4 col-lg-6 col-md-8 mb-4">
                        <div class="hsp-card">
                            <div class="hsp-inner">
                                <div class="hsp-head" style="background: {{ $plan->color ?? '#3c7be5' }};">
                                    <h4 class="mb-0">{{ $plan->name }}</h4>
                                    @if ($plan->is_popular)
                                        <span class="hsp-popular">{{ $plan->badge_text ?: __('Most Popular') }}</span>
                                    @endif
                                </div>

                                <div class="hsp-body">
                                    <h3 class="hsp-price">{{ $plan->currency_code }} {{ number_format($plan->monthly_price, 0) }}<small>/{{ __('month') }}</small></h3>
                                    @if ($plan->yearly_price)
                                        <p class="hsp-yearly">{{ __('Yearly') }}: {{ $plan->currency_code }} {{ number_format($plan->yearly_price, 0) }}</p>
                                    @endif

                                    <ul class="hsp-features">
                                        @foreach ($plan->features as $feature)
                                            @if ($feature->pivot->is_enabled)
                                                <li>
                                                    <span class="hsp-check"><i class="fas fa-check"></i></span>
                                                    <span>
                                                        @if (isset($featureRouteMap[$feature->code]))
                                                            <a href="{{ route($featureRouteMap[$feature->code]) }}" class="hsp-feature-link">{{ $feature->name }}</a>
                                                        @else
                                                            {{ $feature->name }}
                                                        @endif
                                                        @if (!$feature->pivot->is_unlimited && !is_null($feature->pivot->limit_value))
                                                            ({{ $feature->pivot->limit_value }})
                                                        @endif
                                                    </span>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>

                                    @auth
                                        <form action="{{ route('subscription.subscribe.stripe') }}" method="POST" class="home-subscription-form">
                                            @csrf
                                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                            <div class="mb-2">
                                                <select name="billing_cycle" class="form-control hsp-select" required>
                                                    <option value="monthly">{{ __('Monthly Billing') }}</option>
                                                    <option value="yearly">{{ __('Yearly Billing') }}</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <select name="gateway" class="form-control hsp-select home-gateway-select" required>
                                                    @if (!empty($subscriptionGateways['stripe']))
                                                        <option value="stripe">{{ __('Stripe') }}</option>
                                                    @endif
                                                    @if (!empty($subscriptionGateways['paypal']))
                                                        <option value="paypal">{{ __('PayPal') }}</option>
                                                    @endif
                                                    @if (!empty($subscriptionGateways['razorpay']))
                                                        <option value="razorpay">{{ __('Razorpay') }}</option>
                                                    @endif
                                                </select>
                                            </div>
                                            <button type="submit" class="hsp-btn">{{ __('Subscribe') }}</button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}" class="hsp-btn text-center">{{ __('Login to Subscribe') }}</a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            "use strict";
            document.addEventListener('DOMContentLoaded', function() {
                var routeMap = {
                    stripe: "{{ route('subscription.subscribe.stripe') }}",
                    paypal: "{{ route('subscription.subscribe.paypal') }}",
                    razorpay: "{{ route('subscription.subscribe.razorpay') }}"
                };

                document.querySelectorAll('.home-subscription-form').forEach(function(form) {
                    var gatewaySelect = form.querySelector('.home-gateway-select');
                    if (!gatewaySelect) {
                        return;
                    }

                    form.addEventListener('submit', function() {
                        form.setAttribute('action', routeMap[gatewaySelect.value] || routeMap.stripe);
                    });
                });
            });
        </script>
    @endpush
@endif
