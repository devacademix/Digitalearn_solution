@extends('admin.master_layout')
@section('title')
    <title>{{ __('Edit Subscription Feature') }}</title>
@endsection
@section('admin-content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>{{ __('Edit Subscription Feature') }}</h1>
        </div>
        <div class="section-body">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.subscription-features.update', $feature->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('subscription::features.partials.form', ['feature' => $feature])
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
