@extends('layouts.app')

@section('title', $artist->user->name . ' - Artist Store | InkAura Studio')

@section('content')

<!-- Artist Header -->
<section style="padding: 80px 0 60px; border-bottom: 1px solid var(--gold-border);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-3 text-center mb-4">
                <div style="width: 200px; height: 200px; border-radius: 50%; overflow: hidden; border: 3px solid var(--gold); margin: 0 auto; padding: 5px; background: var(--bg-card);">
                    <img src="{{ $artist->user->profile_photo ?? 'https://i.pravatar.cc/300?u=' . $artist->id }}" 
                         alt="{{ $artist->user->name }}"
                         style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                </div>
            </div>
            
            <div class="col-lg-9">
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px; flex-wrap: wrap;">
                    <h1 style="font-family: var(--font-display); font-size: 3rem; color: var(--text-primary); margin: 0;">
                        {{ $artist->user->name }}
                    </h1>
                    @if($artist->approval_status == 'approved')
                        <span style="color: var(--gold); font-size: 1.5rem;">
                            <i class="fas fa-check-circle"></i>
                        </span>
                        <span style="padding: 6px 15px; background: rgba(201, 169, 97, 0.1); border: 1px solid var(--gold); color: var(--gold); font-size: 0.7rem; letter-spacing: 0.15em; text-transform: uppercase;">
                            VERIFIED ARTIST
                        </span>
                    @endif
                </div>
                
                <p style="color: var(--text-secondary); line-height: 1.8; margin-bottom: 25px; max-width: 700px;">
                    {{ $artist->bio ?? 'Handmade calligraphy artist specializing in traditional Khat-e-Sulus script.' }}
                </p>
                
                <div style="display: flex; gap: 40px; flex-wrap: wrap; margin-bottom: 25px;">
                    <div>
                        <div style="font-family: var(--font-display); font-size: 2rem; color: var(--gold); font-weight: 500;">
                            {{ $artist->artworks->count() ?? 0 }}
                        </div>
                        <div style="font-size: 0.7rem; color: var(--text-muted); letter-spacing: 0.15em; text-transform: uppercase;">
                            ARTWORKS
                        </div>
                    </div>
                    <div>
                        <div style="font-family: var(--font-display); font-size: 2rem; color: var(--gold); font-weight: 500;">
                            {{ number_format($artist->rating ?? 4.8, 1) }}
                        </div>
                        <div style="font-size: 0.7rem; color: var(--text-muted); letter-spacing: 0.15em; text-transform: uppercase;">
                            RATING
                        </div>
                    </div>
                    <div>
                        <div style="font-family: var(--font-display); font-size: 2rem; color: var(--gold); font-weight: 500;">
                            {{ $artist->total_sales ?? 0 }}
                        </div>
                        <div style="font-size: 0.7rem; color: var(--text-muted); letter-spacing: 0.15em; text-transform: uppercase;">
                            SALES
                        </div>
                    </div>
                    <div>
                        <div style="font-family: var(--font-display); font-size: 2rem; color: var(--gold); font-weight: 500;">
                            {{ rand(50, 500) }}
                        </div>
                        <div style="font-size: 0.7rem; color: var(--text-muted); letter-spacing: 0.15em; text-transform: uppercase;">
                            FOLLOWERS
                        </div>
                    </div>
                </div>
                
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <button class="btn-gold" style="padding: 12px 30px; font-size: 0.75rem;">
                        <i class="fas fa-user-plus"></i> FOLLOW
                    </button>
                    @if($artist->portfolio_url)
                    <a href="{{ $artist->portfolio_url }}" target="_blank" class="btn-outline-gold" style="padding: 12px 30px; font-size: 0.75rem;">
                        <i class="fas fa-external-link-alt"></i> PORTFOLIO
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Artworks Grid -->
<section style="padding: 60px 0;">
    <div class="container">
        <div class="section-header center">
            <div class="section-eyebrow">✦ COLLECTION ✦</div>
            <h2 class="section-title">Artworks by <span class="gold-italic">{{ $artist->user->name }}</span></h2>
        </div>
        
        <div class="row">
            @forelse($artworks as $artwork)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="{{ asset('storage/' . $artwork->image_url) }}" 
                             alt="{{ $artwork->title }}"
                             onerror="this.src='https://placehold.co/400x500/16161A/C9A961?text=Artwork';">
                        <span class="product-badge">HANDMADE</span>
                        <div class="product-actions">
                            <button class="product-action-btn"><i class="far fa-heart"></i></button>
                            <a href="{{ route('product.show', $artwork->id) }}" class="product-action-btn"><i class="fas fa-expand"></i></a>
                        </div>
                        <a href="{{ route('product.show', $artwork->id) }}" class="product-quick-view">QUICK VIEW</a>
                    </div>
                    <div class="product-info">
                        <h5 class="product-title">{{ Str::limit($artwork->title, 25) }}</h5>
                        <div class="product-meta">{{ ucfirst($artwork->language) }}</div>
                        <div class="product-price-row">
                            <span class="product-price">Rs. {{ number_format($artwork->price) }}</span>
                            <form method="POST" action="{{ route('cart.add') }}">
                                @csrf
                                <input type="hidden" name="artwork_id" value="{{ $artwork->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="product-add-cart">
                                    <i class="fas fa-shopping-bag"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-palette" style="font-size: 4rem; color: var(--gold); opacity: 0.3;"></i>
                <p style="color: var(--text-muted); margin-top: 20px;">No artworks available yet.</p>
            </div>
            @endforelse
        </div>
        
        @if($artworks->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $artworks->links() }}
        </div>
        @endif
    </div>
</section>

@endsection