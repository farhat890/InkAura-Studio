
@extends('layouts.app')

@section('title', 'Track Your Order | InkAura Studio')

@section('content')

<style>
    .track-page {
        min-height: 80vh;
        background: transparent;
        color: #F8F4EA;
        padding: 55px 20px;
    }

    .track-container {
        max-width: 950px;
        margin: auto;
    }

    .track-heading {
        text-align: center;
        margin-bottom: 35px;
    }

    .track-heading h1 {
        color: #F6CF6B;
        font-family: var(--font-display);
        font-size: 42px;
    }

    .track-card {
        background: rgba(9, 17, 14, 0.90);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(229, 185, 92, 0.34);
        border-radius: 16px;
        padding: 28px;
        margin-bottom: 22px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.48);
    }

    .track-card h2 {
        color: #F6CF6B;
        font-family: var(--font-display);
        font-size: 26px;
        margin-bottom: 20px;
    }

    .track-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .track-info div {
        padding: 15px;
        background: rgba(14, 28, 22, 0.90);
        border: 1px solid rgba(229, 185, 92, 0.24);
        border-radius: 10px;
    }

    .track-info small {
        display: block;
        color: #aaa;
        margin-bottom: 7px;
    }

    .track-info strong {
        color: #f0d58f;
        overflow-wrap: anywhere;
    }

    .track-status {
        display: inline-block;
        background: #332918;
        border: 1px solid #a78a4b;
        color: #f0d58f;
        padding: 8px 15px;
        text-transform: capitalize;
    }

    .payment-status {
        display: inline-block;
        padding: 8px 15px;
        border-radius: 4px;
        font-weight: bold;
        text-transform: capitalize;
    }

    .payment-paid {
        color: #75e6a0;
        background: #123321;
        border: 1px solid #23834a;
    }

    .payment-pending {
        color: #f5cf70;
        background: #382d13;
        border: 1px solid #a78a36;
    }

    .payment-failed {
        color: #ff8585;
        background: #3a1717;
        border: 1px solid #a83b3b;
    }

    .track-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid #38342c;
    }

    .track-item img {
        width: 75px;
        height: 75px;
        object-fit: cover;
        background: #333;
    }

    .track-item h3 {
        font-size: 15px;
        margin-bottom: 6px;
    }

    .track-item p {
        color: #aaa;
        font-size: 13px;
    }

    .track-button {
        display: inline-block;
        background: linear-gradient(135deg, #0D5E46 0%, #B88322 52%, #F6CF6B 100%);
        color: #FFFFFF;
        border: 1px solid rgba(255, 232, 168, 0.72);
        border-radius: 999px;
        padding: 13px 26px;
        text-decoration: none;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        font-size: 12px;
        margin-top: 15px;
    }

    .track-note {
        color: #aaa;
        line-height: 1.7;
        font-size: 13px;
        margin-top: 18px;
    }

    @media(max-width:600px) {
        .track-info {
            grid-template-columns: 1fr;
        }

        .track-card {
            padding: 18px;
        }
    }
</style>

@php
    $paymentStatus = strtolower(
        $order->payment->status
        ?? $order->payment_status
        ?? 'pending'
    );

    if (in_array($paymentStatus, ['completed', 'paid'])) {
        $paymentLabel = 'Paid';
        $paymentClass = 'payment-paid';
    } elseif ($paymentStatus === 'failed') {
        $paymentLabel = 'Failed';
        $paymentClass = 'payment-failed';
    } else {
        $paymentLabel = 'Pending';
        $paymentClass = 'payment-pending';
    }

    $paymentMethod = $order->payment->method
        ?? $order->payment_method
        ?? 'Not specified';

    if ($paymentMethod === 'cod') {
        $paymentMethod = 'Cash on Delivery';
    } else {
        $paymentMethod = ucfirst(str_replace('_', ' ', $paymentMethod));
    }
@endphp

<div class="track-page">
    <div class="track-container">

        <div class="track-heading">
            <h1>Order Tracking</h1>
            <p>Your InkAura Studio order details and progress</p>
        </div>

        <div class="track-card">
            <h2>Order Information</h2>

            <div class="track-info">
                <div>
                    <small>Order Number</small>
                    <strong>
                        {{ $order->order_number ?? '#' . $order->id }}
                    </strong>
                </div>

                <div>
                    <small>Order Date</small>
                    <strong>
                        {{ $order->created_at?->format('d M Y') ?? 'N/A' }}
                    </strong>
                </div>

                <div>
                    <small>Order Status</small>
                    <strong>
                        <span class="track-status">
                            {{ ucfirst($order->status ?? 'Pending') }}
                        </span>
                    </strong>
                </div>

                <div>
                    <small>Total Amount</small>
                    <strong>
                        Rs. {{ number_format((float) (
                            $order->total_amount
                            ?? $order->total
                            ?? $order->total_price
                            ?? 0
                        ), 2) }}
                    </strong>
                </div>
            </div>
        </div>

        <div class="track-card">
            <h2>Payment Information</h2>

            <div class="track-info">

                <div>
                    <small>Payment Method</small>
                    <strong>{{ $paymentMethod }}</strong>
                </div>

                <div>
                    <small>Payment Status</small>
                    <strong>
                        <span class="payment-status {{ $paymentClass }}">
                            {{ $paymentLabel }}
                        </span>
                    </strong>
                </div>

                @if($order->payment && $order->payment->transaction_id)
                    <div>
                        <small>Transaction ID</small>
                        <strong>
                            {{ $order->payment->transaction_id }}
                        </strong>
                    </div>
                @endif

                @if($order->payment && $order->payment->sender_name)
                    <div>
                        <small>Account / Sender Name</small>
                        <strong>{{ $order->payment->sender_name }}</strong>
                    </div>
                @endif

                @if($order->payment && $order->payment->sender_account)
                    <div>
                        <small>Account / Card Reference</small>
                        <strong>{{ $order->payment->sender_account }}</strong>
                    </div>
                @endif

                @if($order->payment && $order->payment->payment_details)
                    <div style="grid-column: 1 / -1;">
                        <small>Recorded Payment Details</small>
                        <strong style="font-weight:500;">{{ $order->payment->payment_details }}</strong>
                    </div>
                @endif

            </div>

            <p class="track-note">
                @if($paymentLabel === 'Paid')
                    Your payment has been successfully completed.
                @elseif($paymentLabel === 'Failed')
                    Your payment was unsuccessful. Please try the payment again.
                @elseif($paymentMethod === 'Cash on Delivery')
                    Your payment will be collected when your order arrives.
                @else
                    Your {{ $paymentMethod }} payment details have been sent to InkAura Studio (Farhat Shabeer · 03156246607) for live verification.
                @endif
            </p>
        </div>

        <div class="track-card">
            <h2>Ordered Artwork</h2>

            @forelse($order->items as $item)

                <div class="track-item">

                    @if($item->artwork && $item->artwork->image_url)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->artwork->image_url) }}"
                            alt="{{ $item->artwork->title }}"
                        >
                    @else
                        <div style="width:75px;height:75px;background:#333;"></div>
                    @endif

                    <div>
                        <h3>
                            {{ $item->artwork->title ?? 'Calligraphy Artwork' }}
                        </h3>

                        <p>
                            Quantity: {{ $item->quantity ?? 1 }}
                        </p>

                        <p>
                            Price: Rs.
                            {{ number_format((float) (
                                $item->price
                                ?? $item->unit_price
                                ?? 0
                            ), 2) }}
                        </p>
                    </div>

                </div>

            @empty
                <p>No artwork details available for this order.</p>
            @endforelse

        </div>

        <div class="track-card">
            <h2>Order Progress</h2>

            <p>
                Your order is currently:
                <span class="track-status">
                    {{ ucfirst($order->status ?? 'Pending') }}
                </span>
            </p>

            <p class="track-note">
                Our team will update your order status as it moves
                through confirmation, preparation, dispatch and delivery.
            </p>

            <a href="{{ url('/') }}" class="track-button">
                Continue Shopping
            </a>
        </div>

    </div>
</div>

@endsection
