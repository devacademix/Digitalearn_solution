@extends('admin.master_layout')
@section('title')
    <title>{{ __('Create Subscription Feature') }}</title>
@endsection
@section('admin-content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>{{ __('Create Subscription Feature') }}</h1>
        </div>
        <div class="section-body">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.subscription-features.store') }}" method="POST">
                        @csrf
                        @include('subscription::features.partials.form', ['feature' => null])
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
