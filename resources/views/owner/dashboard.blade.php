@extends('layouts.app')

@section('title', 'Owner Artist Studio - InkAura Studio')

@section('content')
<section style="padding: 50px 0 70px; background: transparent; min-height: 85vh;">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center flex-wrap mb-5 gap-3">
            <div>
                <div class="section-eyebrow">✦ OWNER CALLIGRAPHY STUDIO ✦</div>
                <h1 style="font-family: var(--font-display); font-size: 2.6rem; color: #FFFFFF; font-weight: 700;">
                    Assalam-o-Alaikum, <span class="gold-italic">{{ auth()->user()?->name ?? 'Studio Owner' }}</span>
                </h1>
                <p style="color: #D4CCBC; margin-top: 6px;">
                    Your dedicated Owner Artist portal — sell your handmade calligraphy &amp; craft custom AI Aura orders.
                </p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('owner.studio.create') }}" class="btn-gold">
                    <i class="fas fa-plus"></i> Add My Calligraphy
                </a>
                <a href="{{ route('owner.studio.index') }}" class="btn-outline-gold">
                    <i class="fas fa-images"></i> My Collection ({{ $artworksCount }})
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div style="background:rgba(9,17,14,0.90);backdrop-filter:blur(16px);border:1px solid var(--gold-border);border-radius:16px;padding:24px;box-shadow:var(--card-shadow);">
                    <div style="font-size:11px;letter-spacing:2px;color:#CFC7B7;font-weight:700;">MY CALLIGRAPHY PIECES</div>
                    <div style="font-family:var(--font-display);font-size:2.4rem;font-weight:700;color:#F6CF6B;">{{ $artworksCount }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div style="background:rgba(9,17,14,0.90);backdrop-filter:blur(16px);border:1px solid var(--gold-border);border-radius:16px;padding:24px;box-shadow:var(--card-shadow);">
                    <div style="font-size:11px;letter-spacing:2px;color:#CFC7B7;font-weight:700;">LIVE IN GALLERY</div>
                    <div style="font-family:var(--font-display);font-size:2.4rem;font-weight:700;color:#34D399;">{{ $approvedCount }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div style="background:rgba(9,17,14,0.90);backdrop-filter:blur(16px);border:1px solid var(--gold-border);border-radius:16px;padding:24px;box-shadow:var(--card-shadow);">
                    <div style="font-size:11px;letter-spacing:2px;color:#CFC7B7;font-weight:700;">AI AURA CUSTOM ORDERS</div>
                    <div style="font-family:var(--font-display);font-size:2.4rem;font-weight:700;color:#F6CF6B;">{{ $customOrders->count() }}</div>
                </div>
            </div>
        </div>

        {{-- CUSTOM AI AURA HANDMADE ORDERS --}}
        <div style="background:rgba(9,17,14,0.92);backdrop-filter:blur(18px);border:1px solid var(--gold-border);border-radius:18px;padding:28px;box-shadow:var(--card-shadow);">
            <h2 style="font-family:var(--font-display);font-size:1.85rem;color:#F6CF6B;font-weight:700;margin-bottom:18px;">
                <i class="fas fa-wand-magic-sparkles me-2"></i> Customer AI Aura Handmade Requests
            </h2>

            @if($customOrders->isEmpty())
                <p style="color:#D4CCBC;margin:0;">No custom AI Aura handmade requests yet. When customers generate designs with AI Aura and click "Order as Handmade Art", they appear here.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-dark align-middle" style="--bs-table-bg:transparent;--bs-table-border-color:rgba(229,185,92,0.18);">
                        <thead>
                            <tr>
                                <th style="color:#F4CE6A;">#</th>
                                <th style="color:#F4CE6A;">Preview</th>
                                <th style="color:#F4CE6A;">Customer</th>
                                <th style="color:#F4CE6A;">Requested Text &amp; Specs</th>
                                <th style="color:#F4CE6A;">Status</th>
                                <th style="color:#F4CE6A;">Update</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customOrders as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>
                                        @if($order->generated_image_url)
                                            <img src="{{ $order->generated_image_url }}" alt="Preview" style="width:64px;height:64px;object-fit:cover;border-radius:8px;border:1px solid var(--gold-border);">
                                        @endif
                                    </td>
                                    <td>
                                        <strong style="color:#FFFFFF;">{{ $order->user->name ?? 'Customer' }}</strong><br>
                                        <small style="color:#B8B0A0;">{{ $order->user->email ?? '' }}</small>
                                    </td>
                                    <td>
                                        <strong style="color:#F6CF6B;">{{ Str::limit($order->design_text, 45) }}</strong><br>
                                        <small style="color:#D4CCBC;">{{ $order->language }} • {{ $order->script }} • {{ $order->ink_color }} • {{ $order->material }}</small>
                                        @if($order->customer_notes)
                                            <div style="font-size:12px;color:#CFC7B7;margin-top:4px;"><em>Note: {{ $order->customer_notes }}</em></div>
                                        @endif
                                    </td>
                                    <td><span class="badge" style="background:rgba(245,158,11,0.2);border:1px solid #FBBF24;color:#FDE68A;">{{ ucfirst($order->status) }}</span></td>
                                    <td>
                                        <form method="POST" action="{{ route('owner.custom-orders.status', $order->id) }}" class="d-flex gap-2">
                                            @csrf
                                            <select name="status" class="form-select form-select-sm" style="width:auto;">
                                                @foreach(['pending', 'in_progress', 'completed', 'cancelled'] as $st)
                                                    <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn-gold" style="padding:6px 14px;font-size:11px;">Save</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
