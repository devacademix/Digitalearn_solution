@extends('frontend.student-dashboard.layouts.master')
@section('meta_title', __('My Subscription') . ' || ' . $setting->app_name)

@section('dashboard-contents')
    <div class="dashboard__content-wrap">
        <div class="dashboard__content-title mb-4">
            <h4 class="title">{{ __('My Subscription') }}</h4>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                @if($subscription)
                    <h5 class="mb-2">{{ $subscription->plan?->name }}</h5>
                    <p class="mb-1"><strong>{{ __('Status') }}:</strong> {{ ucfirst(str_replace('_', ' ', $subscription->status)) }}</p>
                    <p class="mb-1"><strong>{{ __('Start Date') }}:</strong> {{ $subscription->starts_at ? formatDate($subscription->starts_at) : '--' }}</p>
                    <p class="mb-1"><strong>{{ __('End Date') }}:</strong> {{ $subscription->ends_at ? formatDate($subscription->ends_at) : '--' }}</p>
                    <p class="mb-3"><strong>{{ __('Auto Renew') }}:</strong> {{ $subscription->auto_renew ? __('Enabled') : __('Disabled') }}</p>

                    @if($subscription->auto_renew && in_array($subscription->status, ['active', 'trialing', 'past_due']))
                        <form action="{{ route('student.subscription.cancel') }}" method="POST">
                            @csrf
                            <input type="hidden" name="subscription_id" value="{{ $subscription->id }}">
                            <button type="submit" class="btn btn-danger">{{ __('Cancel At Period End') }}</button>
                        </form>
                    @endif
                @else
                    <p class="mb-3">{{ __('No active subscription found.') }}</p>
                    <a class="btn btn-primary" href="{{ route('subscription.pricing') }}">{{ __('View Plans') }}</a>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">{{ __('Subscription Invoices') }}</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>{{ __('ID') }}</th>
                                <th>{{ __('Amount') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Paid At') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($invoices as $invoice)
                                <tr>
                                    <td>#{{ $invoice->id }}</td>
                                    <td>{{ $invoice->currency_code }} {{ number_format($invoice->amount, 2) }}</td>
                                    <td>{{ ucfirst($invoice->status) }}</td>
                                    <td>{{ $invoice->paid_at ? formatDate($invoice->paid_at) : '--' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">{{ __('No invoice found.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="float-right">{{ $invoices->links() }}</div>
            </div>
        </div>
    </div>
@endsection
