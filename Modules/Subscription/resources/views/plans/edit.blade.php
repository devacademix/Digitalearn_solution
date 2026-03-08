@extends('admin.master_layout')
@section('title')
    <title>{{ __('Edit Subscription Plan') }}</title>
@endsection
@section('admin-content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>{{ __('Edit Subscription Plan') }}</h1>
        </div>
        <div class="section-body">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.subscription-plans.update', $plan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('subscription::plans.partials.form', ['plan' => $plan, 'assigned' => $assigned])
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
