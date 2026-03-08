<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ __('Razorpay Checkout') }}</title>
    <style>
        .razorpay-payment-button {
            display: none;
        }
    </style>
</head>
<body>
    <form action="{{ route('subscription.razorpay.success') }}" method="POST">
        @csrf
        <script
            src="https://checkout.razorpay.com/v1/checkout.js"
            data-key="{{ $razorpayKey }}"
            data-currency="{{ $currencyCode }}"
            data-amount="{{ (int) round($amount * 100) }}"
            data-buttontext=""
            data-name="{{ $razorpayName }}"
            data-description="{{ $razorpayDescription }}"
            data-image="{{ $razorpayImage }}"
            data-prefill.name="{{ auth()->user()?->name }}"
            data-prefill.email="{{ auth()->user()?->email }}"
            data-theme.color="{{ $razorpayThemeColor }}">
        </script>
    </form>

    <script>
        "use strict";
        document.addEventListener('DOMContentLoaded', function() {
            var button = document.querySelector('.razorpay-payment-button');
            if (button) {
                button.click();
            }
        });
    </script>
</body>
</html>
