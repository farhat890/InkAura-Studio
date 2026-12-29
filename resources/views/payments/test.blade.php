
@extends('layouts.app')

@section('content')

<style>
    .test-payment-wrapper {
        max-width: 650px;
        margin: 50px auto;
        padding: 25px;
    }

    .test-payment-card {
        background: rgba(9, 17, 14, 0.92);
        backdrop-filter: blur(18px);
        border-radius: 18px;
        padding: 32px;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.56);
        border: 1px solid rgba(229, 185, 92, 0.38);
        color: #F8F4EA;
    }

    .test-payment-heading {
        text-align: center;
        margin-bottom: 25px;
    }

    .test-payment-heading h2 {
        color: #F6CF6B;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: 2rem;
    }

    .test-payment-heading p { color: #D4CCBC; }

    .test-payment-notice {
        background: rgba(245, 158, 11, 0.14);
        color: #FDE68A;
        border: 1px solid rgba(245, 158, 11, 0.45);
        padding: 13px;
        border-radius: 10px;
        margin-bottom: 22px;
        font-size: 14px;
    }

    .payment-summary {
        background: rgba(14, 28, 22, 0.92);
        border: 1px solid rgba(229, 185, 92, 0.25);
        padding: 18px;
        border-radius: 12px;
        margin-bottom: 22px;
    }

    .payment-summary p {
        display: flex;
        justify-content: space-between;
        margin: 9px 0;
        color: #E2DACB;
    }

    .payment-summary strong { color: #FFFFFF; }

    .payment-amount {
        color: #F6CF6B;
        font-size: 25px;
        font-weight: bold;
    }

    .test-payment-button {
        width: 100%;
        padding: 14px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 999px;
        color: white;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        cursor: pointer;
        margin-top: 12px;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .success-button {
        background: linear-gradient(135deg, #0D6B4A 0%, #22C55E 100%);
        box-shadow: 0 10px 24px rgba(25, 135, 84, 0.35);
    }

    .failed-button {
        background: linear-gradient(135deg, #991B1B 0%, #EF4444 100%);
        box-shadow: 0 10px 24px rgba(220, 53, 69, 0.35);
    }

    .test-payment-button:hover {
        transform: translateY(-2px);
        opacity: 0.96;
    }

    .payment-provider {
        text-align: center;
        padding: 12px;
        background: rgba(13, 94, 70, 0.28);
        border: 1px solid rgba(229, 185, 92, 0.35);
        border-radius: 10px;
        margin-bottom: 20px;
        color: #FCE9B2;
        font-weight: 600;
    }
</style>

<div class="test-payment-wrapper">

    <div class="test-payment-card">

        <div class="test-payment-heading">
            <h2>InkAura Studio Payment</h2>
            <p>Complete your test payment</p>
        </div>

        <div class="test-payment-notice">
            <strong>TEST MODE:</strong>
            This is a demonstration payment page.
            No real money will be transferred.
        </div>

        <div class="payment-provider">
            Payment Method:
            {{ ucfirst(str_replace('_', ' ', $order->payment->method ?? 'Online')) }}
        </div>

        <div class="payment-summary">

            <p>
                <span>Order Number</span>
                <strong>{{ $order->order_number }}</strong>
            </p>

            <p>
                <span>Order ID</span>
                <strong>#{{ $order->id }}</strong>
            </p>

            <p>
                <span>Payment Status</span>
                <strong>{{ ucfirst($order->payment->status ?? 'Pending') }}</strong>
            </p>

            <hr>

            <p>
                <span>Total Amount</span>
                <span class="payment-amount">
                    PKR {{ number_format($order->total_amount, 2) }}
                </span>
            </p>

        </div>

        <h4 style="color:#F6CF6B;">Choose Test Result</h4>

        <p style="color:#D4CCBC; font-size:14px;">
            Select an option below to test the payment process.
        </p>

        <form method="POST"
              action="{{ route('payment.test.process', $order->id) }}">
            @csrf

            <input type="hidden" name="result" value="success">

            <button type="submit"
                    class="test-payment-button success-button">
                Simulate Successful Payment
            </button>
        </form>

        <form method="POST"
              action="{{ route('payment.test.process', $order->id) }}">
            @csrf

            <input type="hidden" name="result" value="failed">

            <button type="submit"
                    class="test-payment-button failed-button">
                Simulate Failed Payment
            </button>
        </form>

        <div style="text-align:center; margin-top:22px;">
            <a href="{{ route('orders.track', $order->id) }}"
               style="color:#F4CE6A; text-decoration:none; font-weight:600;">
                Back to Order
            </a>
        </div>

    </div>

</div>

@endsection
