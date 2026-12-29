@extends('layouts.app')

@section('title', 'Our Artists - InkAura Studio')

@section('content')

<!-- Hero Header -->
<section style="padding: 100px 0 50px; border-bottom: 1px solid var(--gold-border);">
    <div class="container">
        <div class="text-center">
            <div class="section-eyebrow">✦ MEET OUR ARTISTS ✦</div>
            <h1 class="section-title">Master <span class="gold-italic">Calligraphers</span></h1>
            <p class="section-subtitle mx-auto">
                Discover talented artists from around the world who create authentic handmade calligraphy.
            </p>
        </div>
    </div>
</section>

<!-- Search + CTA -->
<section style="padding: 40px 0; background: var(--bg-secondary); border-bottom: 1px solid var(--gold-border);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-3">
                <form method="GET" action="{{ route('artists.index') }}" style="position: relative;">
                    <input type="text" name="search" placeholder="Search artists..." value="{{ request('search') }}"
                           style="width: 100%; padding: 14px 50px 14px 20px; background: var(--bg-primary); border: 1px solid var(--gold-border); color: var(--text-primary); outline: none; font-size: 0.9rem;">
                    <button type="submit" style="position: absolute; right: 0; top: 0; height: 100%; width: 50px; background: transparent; border: none; color: var(--gold); font-size: 1rem; cursor: pointer;">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
            <div class="col-lg-6 mb-3 text-lg-end">
                <div class="d-inline-flex gap-2 flex-wrap justify-content-lg-end">
                    <a href="{{ route('artist.register') }}" class="btn-gold" style="padding: 12px 26px; font-size: 0.75rem;">
                        <i class="fas fa-palette"></i> BECOME AN ARTIST
                    </a>
                    @if(auth()->check() && auth()->user()->role === 'artist')
                        <a href="{{ route('artist.dashboard') }}" class="btn-outline-gold" style="padding: 12px 26px; font-size: 0.75rem;">
                            <i class="fas fa-sign-in-alt"></i> ARTIST PORTAL
                        </a>
                    @elseif(auth()->check() && in_array(auth()->user()->role, ['owner_artist', 'admin'], true))
                        <a href="{{ route('owner.dashboard') }}" class="btn-outline-gold" style="padding: 12px 26px; font-size: 0.75rem;">
                            <i class="fas fa-sign-in-alt"></i> OWNER STUDIO
                        </a>
                    @else
                        <a href="{{ auth()->check() ? route('account.switch') : route('login') }}" class="btn-outline-gold" style="padding: 12px 26px; font-size: 0.75rem;">
                            <i class="fas fa-sign-in-alt"></i> ARTIST LOGIN
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Artists Grid -->
<section style="padding: 60px 0;">
    <div class="container">
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; padding: 20px 25px; background: var(--bg-card); border: 1px solid var(--gold-border); flex-wrap: wrap; gap: 15px;">
            <div style="color: var(--text-secondary); font-size: 0.9rem;">
                Showing <strong style="color: var(--gold);">{{ $artists->total() ?? 0 }}</strong> artists
            </div>
            <div style="color: var(--text-muted); font-size: 0.85rem;">
                <i class="fas fa-check-circle" style="color: #4ade80;"></i> All verified by InkAura Studio
            </div>
        </div>
        
        <div class="row">
            @forelse($artists ?? [] as $artist)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="artist-card">
                    
                    <div class="artist-avatar">
                        <img src="{{ $artist->user->profile_photo ?? 'https://i.pravatar.cc/150?u=' . $artist->id }}" 
                             alt="{{ $artist->user->name }}"
                             onerror="this.src='https://i.pravatar.cc/150?u={{ $artist->id }}';">
                    </div>
                    
                    <h4 class="artist-name">
                        {{ $artist->user->name ?? 'Artist' }}
                        <span class="artist-verified"><i class="fas fa-check-circle"></i></span>
                    </h4>
                    
                    <div class="artist-styles">
                        Arabic • Urdu • English
                    </div>
                    
                    <p style="color: var(--text-secondary); font-size: 0.85rem; line-height: 1.6; margin-bottom: 20px; min-height: 60px;">
                        {{ Str::limit($artist->bio ?? 'Handmade calligraphy artist creating beautiful pieces.', 80) }}
                    </p>
                    
                    <div class="artist-stats">
                        <div class="artist-stat">
                            <div class="artist-stat-number">{{ $artist->artworks->count() ?? 0 }}</div>
                            <div class="artist-stat-label">Artworks</div>
                        </div>
                        <div class="artist-stat">
                            <div class="artist-stat-number">{{ number_format($artist->rating ?? 4.8, 1) }}</div>
                            <div class="artist-stat-label">Rating</div>
                        </div>
                    </div>
                    
                    <a href="{{ route('artists.show', $artist->id) }}" 
                       class="btn-outline-gold" 
                       style="width: 100%; padding: 12px; display: block; text-align: center; font-size: 0.7rem;">
                        VIEW STORE
                    </a>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-palette" style="font-size: 5rem; color: var(--gold); opacity: 0.2;"></i>
                <h3 style="font-family: var(--font-display); font-size: 2rem; color: var(--text-primary); margin-top: 30px;">
                    No Artists Yet
                </h3>
                <p style="color: var(--text-muted); margin: 20px 0;">
                    Be the first artist to join InkAura Studio!
                </p>
                <a href="{{ route('artist.register') }}" class="btn-gold">
                    BECOME AN ARTIST <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            @endforelse
        </div>
        
        @if(isset($artists) && $artists->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $artists->links() }}
        </div>
        @endif
    </div>
</section>

<!-- CTA -->
<section style="padding: 80px 0; background: var(--bg-secondary); border-top: 1px solid var(--gold-border);">
    <div class="container">
        <div class="text-center">
            <div class="section-eyebrow">✦ JOIN OUR COMMUNITY ✦</div>
            <h2 class="section-title">Are You a <span class="gold-italic">Calligrapher?</span></h2>
            <p class="section-subtitle mx-auto mb-5">
                Share your handmade calligraphy with the world. Create your artist store and sell through InkAura Studio.
            </p>
            <a href="{{ route('artist.register') }}" class="btn-gold">
                BECOME AN ARTIST <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

@endsection