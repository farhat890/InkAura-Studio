@extends('layouts.app')

@section('title', 'Dashboard - InkAura Studio')

@section('content')
<section style="padding: 64px 20px; min-height: 75vh;">
    <div class="container" style="max-width: 980px;">
        <div style="background: rgba(9, 17, 14, 0.90); backdrop-filter: blur(18px); border: 1px solid rgba(229, 185, 92, 0.36); border-radius: 20px; padding: 38px; box-shadow: 0 24px 60px rgba(0, 0, 0, 0.56);">
            <div class="section-eyebrow mb-2">✦ INKAURA MEMBER STUDIO ✦</div>
            <h1 style="font-family: var(--font-display); font-size: clamp(28px, 4vw, 42px); color: #FFFFFF; font-weight: 700; margin-bottom: 10px;">
                Welcome back, <span class="gold-italic">{{ auth()->user()->name ?? 'Collector' }}</span>
            </h1>
            <p style="color: #D4CCBC; margin-bottom: 28px;">
                Explore curated calligraphy, create bespoke designs with AI Aura, or preview artworks live on your wall.
            </p>
            <div class="d-flex gap-3 flex-wrap">
                <a href="{{ route('shop.index') }}" class="btn-gold">Explore Collection</a>
                <a href="{{ route('ai.studio') }}" class="btn-outline-gold">AI Calligraphy Studio</a>
                <a href="{{ route('orders.history') }}" class="btn-outline-gold">My Orders</a>
                <a href="{{ route('profile.edit') }}" class="btn-outline-gold">Profile Settings</a>
            </div>
        </div>
    </div>
</section>
@endsection
