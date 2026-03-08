@extends('frontend.layouts.master')
@section('meta_title', __('Subscription Plans') . ' || ' . $setting->app_name)

@push('styles')
    <style>
        .sp-page {
            background: radial-gradient(circle at top left, rgba(17, 24, 39, 0.08), transparent 45%), radial-gradient(circle at bottom right, rgba(59, 130, 246, 0.08), transparent 40%);
        }

        .sp-pricing-wrap {
            border-radius: 24px;
        }

        .sp-plan-card {
            position: relative;
            border-radius: 22px;
            padding: 1px;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.35), rgba(16, 185, 129, 0.3), rgba(99, 102, 241, 0.28));
            box-shadow: 0 18px 50px rgba(15, 23, 42, 0.08);
            transition: transform 0.28s ease, box-shadow 0.28s ease;
            height: 100%;
        }

        .sp-plan-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.14);
        }

        .sp-plan-inner {
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
            border-radius: 21px;
            height: 100%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .sp-plan-head {
            padding: 26px 22px 18px;
            text-align: center;
            color: #fff;
            position: relative;
        }

        .sp-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .35px;
            text-transform: uppercase;
        }

        .sp-plan-body {
            padding: 22px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .sp-price {
            font-size: 34px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
            margin-bottom: 8px;
        }

        .sp-price small {
            font-size: 15px;
            color: #64748b;
            font-weight: 600;
        }

        .sp-yearly {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 16px;
        }

        .sp-feature-list {
            list-style: none;
            padding: 0;
            margin: 0 0 22px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex: 1;
        }

        .sp-feature-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: #334155;
            font-size: 14px;
            line-height: 1.35;
        }

        .sp-check {
            width: 18px;
            height: 18px;
            border-radius: 999px;
            background: linear-gradient(135deg, #22c55e, #14b8a6);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            flex: 0 0 auto;
            margin-top: 1px;
        }

        .sp-feature-link {
            color: #0f172a;
            text-decoration: underline;
            text-decoration-thickness: 1px;
            text-underline-offset: 2px;
            transition: color .2s ease;
        }

        .sp-feature-link:hover {
            color: #2563eb;
        }

        .sp-select-label {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
            display: block;
        }

        .sp-select {
            border-radius: 10px;
            border: 1px solid #dbe5f1;
            box-shadow: none;
            font-size: 14px;
        }

        .sp-btn {
            border: 0;
            width: 100%;
            border-radius: 12px;
            padding: 12px 16px;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            transition: transform .2s ease, box-shadow .2s ease;
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.25);
        }

        .sp-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 28px rgba(79, 70, 229, 0.28);
        }
    </style>
@endpush

@section('contents')
    <x-frontend.breadcrumb :title="__('Subscription Plans')" :links="[
        ['url' => route('home'), 'text' => __('Home')],
        ['url' => route('subscription.pricing'), 'text' => __('Subscription Plans')],
    ]" />

    @php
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
    @endphp

    <section class="section-py-120 sp-page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7 text-center mb-5">
                    <span class="sub-title">{{ __('Flexible Plans') }}</span>
                    <h2 class="title mb-2">{{ __('Choose Your Subscription Plan') }}</h2>
                    <p class="text-muted mb-0">{{ __('Select your plan, billing cycle, and payment gateway to start learning instantly.') }}</p>
                </div>
            </div>

            <div class="row justify-content-center">
                @foreach($plans as $plan)
                    <div class="col-xl-4 col-lg-6 col-md-8 mb-4">
                        <div class="sp-plan-card">
                            <div class="sp-plan-inner">
                                <div class="sp-plan-head" style="background: {{ $plan->color ?? '#3c7be5' }};">
                                    <h3 class="mb-0">{{ $plan->name }}</h3>
                                    @if($plan->is_popular)
                                        <span class="sp-badge">
                                            <i class="fas fa-star"></i>
                                            {{ $plan->badge_text ?: __('Most Popular') }}
                                        </span>
                                    @endif
                                </div>

                                <div class="sp-plan-body">
                                    <div class="sp-price">
                                        {{ $plan->currency_code }} {{ number_format($plan->monthly_price, 0) }}<small>/month</small>
                                    </div>
                                    @if($plan->yearly_price)
                                        <p class="sp-yearly">{{ __('Yearly') }}: {{ $plan->currency_code }} {{ number_format($plan->yearly_price, 0) }}</p>
                                    @endif

                                    <ul class="sp-feature-list">
                                        @foreach($plan->features as $feature)
                                            @if($feature->pivot->is_enabled)
                                                <li>
                                                    <span class="sp-check"><i class="fas fa-check"></i></span>
                                                    <span>
                                                        @if(isset($featureRouteMap[$feature->code]))
                                                            <a href="{{ route($featureRouteMap[$feature->code]) }}" class="sp-feature-link">{{ $feature->name }}</a>
                                                        @else
                                                            {{ $feature->name }}
                                                        @endif
                                                        @if(!$feature->pivot->is_unlimited && !is_null($feature->pivot->limit_value))
                                                            ({{ $feature->pivot->limit_value }})
                                                        @endif
                                                    </span>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>

                                    @auth
                                        <form action="{{ route('subscription.subscribe.stripe') }}" method="POST" class="subscription-form">
                                            @csrf
                                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">

                                            <div class="mb-3">
                                                <label class="sp-select-label">{{ __('Billing Cycle') }}</label>
                                                <select name="billing_cycle" class="form-control sp-select" required>
                                                    <option value="monthly">{{ __('Monthly Billing') }}</option>
                                                    <option value="yearly">{{ __('Yearly Billing') }}</option>
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="sp-select-label">{{ __('Payment Gateway') }}</label>
                                                <select name="gateway" class="form-control sp-select gateway-select" required>
                                                    @if(!empty($gateways['stripe']))
                                                        <option value="stripe">{{ __('Stripe') }}</option>
                                                    @endif
                                                    @if(!empty($gateways['paypal']))
                                                        <option value="paypal">{{ __('PayPal') }}</option>
                                                    @endif
                                                    @if(!empty($gateways['razorpay']))
                                                        <option value="razorpay">{{ __('Razorpay') }}</option>
                                                    @endif
                                                </select>
                                            </div>

                                            <button class="sp-btn" type="submit">{{ __('Subscribe Now') }}</button>
                                        </form>

                                        @if(empty($gateways['stripe']) && empty($gateways['paypal']) && empty($gateways['razorpay']))
                                            <p class="text-danger mt-2 mb-0">{{ __('No payment gateway is active right now.') }}</p>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="sp-btn text-center">{{ __('Login to Subscribe') }}</a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    "use strict";
    document.addEventListener('DOMContentLoaded', function() {
        var routeMap = {
            stripe: "{{ route('subscription.subscribe.stripe') }}",
            paypal: "{{ route('subscription.subscribe.paypal') }}",
            razorpay: "{{ route('subscription.subscribe.razorpay') }}"
        };

        document.querySelectorAll('.subscription-form').forEach(function(form) {
            var gatewaySelect = form.querySelector('.gateway-select');
            if (!gatewaySelect) {
                return;
            }

            form.addEventListener('submit', function() {
                var action = routeMap[gatewaySelect.value] || routeMap.stripe;
                form.setAttribute('action', action);
            });
        });
    });
</script>
@endpush
