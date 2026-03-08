@extends('admin.master_layout')
@section('title')
    <title>{{ __('Create Subscription Plan') }}</title>
@endsection
@section('admin-content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>{{ __('Create Subscription Plan') }}</h1>
        </div>
        <div class="section-body">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.subscription-plans.store') }}" method="POST">
                        @csrf
                        @include('subscription::plans.partials.form', ['plan' => null, 'assigned' => collect()])
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
