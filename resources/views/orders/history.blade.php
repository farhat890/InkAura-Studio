@extends('layouts.app')

@section('title', 'My Orders - InkAura Studio')

@section('content')

<section style="padding: 80px 0;">
    <div class="container">
        
        <!-- Page Header -->
        <div class="text-center mb-5">
            <div class="section-eyebrow">✦ ORDER HISTORY ✦</div>
            <h1 class="section-title">My <span class="gold-italic">Orders</span></h1>
            <p class="section-subtitle mx-auto">
                Track and manage all your handmade calligraphy orders.
            </p>
        </div>

        @if(session('success'))
        <div style="background: rgba(74, 222, 128, 0.1); border: 1px solid #4ade80; color: #4ade80; padding: 20px; margin-bottom: 30px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif

        @if($orders->count() > 0)
        
        <div style="background: var(--bg-card); border: 1px solid var(--gold-border); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: var(--bg-secondary); border-bottom: 1px solid var(--gold-border);">
                    <tr>
                        <th style="padding: 20px; text-align: left; color: var(--gold); font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase;">ORDER #</th>
                        <th style="padding: 20px; text-align: left; color: var(--gold); font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase;">DATE</th>
                        <th style="padding: 20px; text-align: left; color: var(--gold); font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase;">TOTAL</th>
                        <th style="padding: 20px; text-align: left; color: var(--gold); font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase;">STATUS</th>
                        <th style="padding: 20px; text-align: right; color: var(--gold); font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase;">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr style="border-bottom: 1px solid var(--gold-border);">
                        <td style="padding: 20px; color: var(--text-primary); font-weight: 600;">
                            #{{ $order->order_number }}
                        </td>
                        <td style="padding: 20px; color: var(--text-secondary);">
                            {{ $order->created_at->format('d M Y') }}
                        </td>
                        <td style="padding: 20px; color: var(--gold); font-family: var(--font-display); font-size: 1.2rem;">
                            Rs. {{ number_format($order->total_amount) }}
                        </td>
                        <td style="padding: 20px;">
                            @if($order->status == 'pending')
                                <span style="padding: 5px 15px; background: rgba(251, 191, 36, 0.1); border: 1px solid #fbbf24; color: #fbbf24; font-size: 0.7rem; letter-spacing: 0.1em; text-transform: uppercase;">Pending</span>
                            @elseif($order->status == 'paid')
                                <span style="padding: 5px 15px; background: rgba(74, 222, 128, 0.1); border: 1px solid #4ade80; color: #4ade80; font-size: 0.7rem; letter-spacing: 0.1em; text-transform: uppercase;">Paid</span>
                            @elseif($order->status == 'processing')
                                <span style="padding: 5px 15px; background: rgba(96, 165, 250, 0.1); border: 1px solid #60a5fa; color: #60a5fa; font-size: 0.7rem; letter-spacing: 0.1em; text-transform: uppercase;">Processing</span>
                            @elseif($order->status == 'shipped')
                                <span style="padding: 5px 15px; background: rgba(167, 139, 250, 0.1); border: 1px solid #a78bfa; color: #a78bfa; font-size: 0.7rem; letter-spacing: 0.1em; text-transform: uppercase;">Shipped</span>
                            @elseif($order->status == 'delivered')
                                <span style="padding: 5px 15px; background: rgba(74, 222, 128, 0.2); border: 1px solid #4ade80; color: #4ade80; font-size: 0.7rem; letter-spacing: 0.1em; text-transform: uppercase;">Delivered</span>
                            @else
                                <span style="padding: 5px 15px; background: rgba(248, 113, 113, 0.1); border: 1px solid #f87171; color: #f87171; font-size: 0.7rem; letter-spacing: 0.1em; text-transform: uppercase;">{{ ucfirst($order->status) }}</span>
                            @endif
                        </td>
                        <td style="padding: 20px; text-align: right;">
                            <a href="{{ route('orders.track', $order->id) }}" class="btn-outline-gold" style="padding: 8px 20px; font-size: 0.7rem; text-decoration: none;">
                                <i class="fas fa-eye"></i> Track
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($orders->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $orders->links() }}
        </div>
        @endif

        @else
        
        <!-- Empty State -->
        <div class="text-center py-5">
            <i class="fas fa-shopping-bag" style="font-size: 6rem; color: var(--gold); opacity: 0.2;"></i>
            <h3 style="font-family: var(--font-display); font-size: 2rem; color: var(--text-primary); margin-top: 30px;">
                No Orders <span class="gold-italic">Yet</span>
            </h3>
            <p style="color: var(--text-muted); margin: 20px 0;">
                You haven't placed any orders yet. Start exploring our collection!
            </p>
            <a href="{{ route('shop.index') }}" class="btn-gold">
                EXPLORE COLLECTION <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
        @endif
    </div>
</section>

@endsection