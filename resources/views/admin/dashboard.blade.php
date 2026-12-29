@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page_title', 'Platform Overview')

@section('content')
<div class="row g-4 mb-4">
    @foreach([
        ['label' => 'Customers / Buyers', 'value' => $stats['total_users'] ?? 0, 'icon' => 'fa-users', 'color' => '#60A5FA'],
        ['label' => 'General Artists', 'value' => $stats['total_artists'] ?? 0, 'icon' => 'fa-palette', 'color' => '#34D399'],
        ['label' => 'Owner Studios', 'value' => $stats['total_owners'] ?? 0, 'icon' => 'fa-crown', 'color' => '#F6CF6B'],
        ['label' => 'Marketplace Orders', 'value' => $stats['total_orders'] ?? 0, 'icon' => 'fa-shopping-bag', 'color' => '#C084FC'],
    ] as $card)
        <div class="col-lg-3 col-md-6">
            <div class="adm-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span style="font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#CFC7B7;">{{ $card['label'] }}</span>
                    <i class="fa-solid {{ $card['icon'] }}" style="color:{{ $card['color'] }};font-size:1.3rem;"></i>
                </div>
                <div style="font-family:'Cormorant Garamond',serif;font-size:2.4rem;font-weight:700;color:#FFFFFF;">
                    {{ number_format($card['value']) }}
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="adm-card mb-4" style="border-left:4px solid #F6CF6B;">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <div style="font-size:11px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;color:#CFC7B7;">Total Completed Revenue</div>
            <div style="font-family:'Cormorant Garamond',serif;font-size:2.5rem;font-weight:700;color:#F6CF6B;">
                Rs. {{ number_format($stats['total_revenue'] ?? 0, 2) }}
            </div>
            <small class="text-muted">Artworks Listed: {{ $stats['total_artworks'] ?? 0 }} • AI Aura Custom Requests: {{ $stats['custom_orders'] ?? 0 }}</small>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.orders') }}" class="btn-adm-primary">View All Orders <i class="fa-solid fa-arrow-right"></i></a>
            <a href="{{ route('admin.custom-orders') }}" class="btn-adm-primary" style="background:linear-gradient(135deg,#0D5E46,#2563EB);">AI Aura Requests</a>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="adm-card d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:#CFC7B7;">Pending Artist Applications</div>
                <div style="font-size:2rem;font-weight:700;color:#FDE68A;">{{ $stats['pending_artists'] ?? 0 }}</div>
            </div>
            <a href="{{ route('admin.artists', ['status' => 'pending']) }}" class="btn-adm-primary">Review Artists</a>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="adm-card d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:#CFC7B7;">Pending Artwork Approvals</div>
                <div style="font-size:2rem;font-weight:700;color:#FDE68A;">{{ $stats['pending_artworks'] ?? 0 }}</div>
            </div>
            <a href="{{ route('admin.artworks', ['status' => 'pending']) }}" class="btn-adm-primary">Review Artworks</a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="adm-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 style="font-family:'Cormorant Garamond',serif;font-weight:700;font-size:22px;color:#F6CF6B;margin:0;">Recent Orders</h5>
                <a href="{{ route('admin.orders') }}" style="font-size:12px;color:#6EE7B7;text-decoration:none;font-weight:600;">See all →</a>
            </div>
            @if(isset($recentOrders) && $recentOrders->count() > 0)
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="color:#F4CE6A;font-size:11px;">Order #</th>
                                <th style="color:#F4CE6A;font-size:11px;">Customer</th>
                                <th style="color:#F4CE6A;font-size:11px;">Amount</th>
                                <th style="color:#F4CE6A;font-size:11px;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                                <tr>
                                    <td class="fw-semibold">#{{ $order->order_number }}</td>
                                    <td>{{ $order->user->name ?? 'Customer' }}</td>
                                    <td style="color:#F6CF6B;">Rs. {{ number_format($order->total_amount ?? 0) }}</td>
                                    <td><span class="badge bg-warning text-dark">{{ ucfirst($order->status) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0">No recent orders yet.</p>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="adm-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 style="font-family:'Cormorant Garamond',serif;font-weight:700;font-size:22px;color:#F6CF6B;margin:0;">Pending Artworks</h5>
                <a href="{{ route('admin.artworks', ['status' => 'pending']) }}" style="font-size:12px;color:#6EE7B7;text-decoration:none;font-weight:600;">Moderate →</a>
            </div>
            @if(isset($pendingArtworks) && $pendingArtworks->count() > 0)
                <div class="d-flex flex-column gap-3">
                    @foreach($pendingArtworks as $art)
                        <div class="d-flex align-items-center justify-content-between gap-2 pb-2" style="border-bottom:1px solid rgba(229,185,92,0.16);">
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ asset('storage/' . $art->image_url) }}" alt="{{ $art->title }}"
                                     onerror="this.src='{{ asset('images/Ayaatul Kursi.jpg') }}';"
                                     style="width:42px;height:42px;object-fit:cover;border-radius:8px;">
                                <div>
                                    <div class="fw-semibold" style="font-size:13px;">{{ Str::limit($art->title, 22) }}</div>
                                    <small class="text-muted">{{ $art->artist->user->name ?? 'Artist' }}</small>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('admin.artwork.approve', $art->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Approve</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted mb-0">All artworks are moderated.</p>
            @endif
        </div>
    </div>
</div>
@endsection
