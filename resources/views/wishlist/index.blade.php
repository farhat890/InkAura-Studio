@extends('layouts.app')

@section('title', 'My Wishlist - InkAura Studio')

@section('content')

<section style="padding: 80px 0;">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-eyebrow">✦ SAVED FOR LATER ✦</div>
            <h1 class="section-title">My <span class="gold-italic">Wishlist</span></h1>
            <p class="section-subtitle mx-auto">
                Your favorite handmade calligraphy pieces saved for later.
            </p>
        </div>

        <div class="text-center py-5">
            <i class="far fa-heart" style="font-size: 6rem; color: var(--gold); opacity: 0.2;"></i>
            <h3 style="font-family: var(--font-display); font-size: 2rem; color: var(--text-primary); margin-top: 30px;">
                Your Wishlist is <span class="gold-italic">Empty</span>
            </h3>
            <p style="color: var(--text-muted); margin: 20px 0;">
                Start saving your favorite calligraphy pieces!
            </p>
            <a href="{{ route('shop.index') }}" class="btn-gold">
                EXPLORE COLLECTION <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

@endsection