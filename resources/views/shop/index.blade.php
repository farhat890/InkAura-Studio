@extends('layouts.app')

@section('title', 'Collection - Handmade Calligraphy')

@section('content')
<style>
    .ia-shop-hero {
        position: relative;
        padding: 44px 20px 36px;
        background: linear-gradient(135deg, rgba(8, 22, 17, 0.88), rgba(14, 18, 26, 0.86));
        backdrop-filter: blur(14px);
        border-bottom: 1px solid rgba(229, 185, 92, 0.30);
        overflow: hidden;
    }
    .ia-shop-hero-inner {
        max-width: 1340px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }
    .ia-shop-art-collage {
        display: flex;
        gap: 12px;
        align-items: center;
    }
    .ia-collage-tile {
        width: 78px;
        height: 98px;
        border-radius: 10px;
        overflow: hidden;
        border: 2px solid rgba(229, 185, 92, 0.65);
        box-shadow: 0 12px 26px rgba(0, 0, 0, 0.45);
        transform: rotate(-4deg);
        animation: iaTileFloat 4s ease-in-out infinite;
    }
    .ia-collage-tile:nth-child(2) { transform: rotate(4deg); animation-delay: .6s; }
    .ia-collage-tile:nth-child(3) { transform: rotate(-3deg); animation-delay: 1.2s; }
    .ia-collage-tile img { width: 100%; height: 100%; object-fit: cover; }
    @keyframes iaTileFloat {
        0%, 100% { translate: 0 0; }
        50% { translate: 0 -6px; }
    }

    .ia-shop-shell {
        max-width: 1340px;
        margin: 0 auto;
        padding: 34px 20px 70px;
        display: grid;
        grid-template-columns: 275px minmax(0, 1fr);
        gap: 28px;
        align-items: start;
    }
    .ia-filters-sidebar {
        background: rgba(9, 17, 14, 0.90);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(229, 185, 92, 0.34);
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.45);
        position: sticky;
        top: 96px;
        color: #F8F4EA;
    }
    .ia-filter-group {
        margin-bottom: 18px;
        padding-bottom: 16px;
        border-bottom: 1px solid rgba(229, 185, 92, 0.18);
    }
    .ia-filter-group h6 {
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.6px;
        text-transform: uppercase;
        color: #F4CE6A;
        margin-bottom: 10px;
    }
    .ia-filter-option {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 13.5px;
        color: #E2DACB;
        padding: 4px 0;
        cursor: pointer;
    }
    .ia-filter-option input { accent-color: #E5B95C; width: 15px; height: 15px; }

    .ia-shop-main { min-width: 0; }
    .ia-shop-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 14px 20px;
        background: rgba(9, 17, 14, 0.90);
        backdrop-filter: blur(14px);
        border: 1px solid rgba(229, 185, 92, 0.32);
        border-radius: 14px;
        margin-bottom: 24px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.38);
        color: #F8F4EA;
    }
    .ia-products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(255px, 1fr));
        gap: 22px;
        align-items: stretch;
    }
    .ia-shop-card {
        background: rgba(10, 19, 16, 0.90);
        backdrop-filter: blur(14px);
        border: 1px solid rgba(229, 185, 92, 0.30);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 18px 44px rgba(0, 0, 0, 0.50);
        display: flex;
        flex-direction: column;
        transition: transform .32s ease, box-shadow .32s ease, border-color .32s ease;
        transform-style: preserve-3d;
        color: #F8F4EA;
    }
    .ia-shop-card:hover {
        transform: perspective(900px) translateY(-6px) rotateX(2deg);
        border-color: #F6CF6B;
        box-shadow: 0 24px 52px rgba(217, 155, 38, 0.24);
    }
    .ia-shop-thumb {
        position: relative;
        aspect-ratio: 4 / 4.6;
        background: #070B09;
        overflow: hidden;
    }
    .ia-shop-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .6s ease;
    }
    .ia-shop-card:hover .ia-shop-thumb img { transform: scale(1.06); }
    .ia-shop-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 5px 11px;
        border-radius: 999px;
        background: rgba(9, 24, 19, 0.92);
        border: 1px solid rgba(229, 185, 92, 0.58);
        color: #F6DF9F;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    .ia-shop-body {
        padding: 18px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .ia-shop-actions {
        margin-top: auto;
        padding-top: 12px;
        border-top: 1px solid rgba(176, 141, 59, 0.16);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    @media (max-width: 960px) {
        .ia-shop-shell {
            grid-template-columns: 1fr;
        }
        .ia-filters-sidebar {
            position: static;
        }
    }
</style>

{{-- COLORFUL WHITE HERO HEADER --}}
<section class="ia-shop-hero">
    <div class="ia-shop-hero-inner">
        <div>
            <div class="section-eyebrow mb-2">✦ HANDMADE CALLIGRAPHY GALLERY ✦</div>
            <h1 class="section-title mb-2" style="font-size:clamp(32px,4vw,48px);color:#FFFFFF;">Explore Our <span class="gold-italic">Collection</span></h1>
            <p style="color:#D4CCBC;max-width:560px;margin:0;font-size:15px;">
                Authentic Arabic, Urdu, and English handmade calligraphy — preview any artwork live on your wall before ordering.
            </p>
        </div>

        <div class="ia-shop-art-collage d-none d-md-flex">
            <div class="ia-collage-tile"><img src="{{ asset('images/Ayaatul Kursi.jpg') }}" alt="Ayat-ul-Kursi"></div>
            <div class="ia-collage-tile"><img src="{{ asset('images/Bismillah calligraphy.jpeg') }}" alt="Bismillah"></div>
            <div class="ia-collage-tile"><img src="{{ asset('images/ali name calligraphy.jpeg') }}" alt="Ali Name"></div>
        </div>
    </div>
</section>

{{-- LEFT FILTERS + TOP RIGHT CALLIGRAPHY GRID --}}
<section class="ia-shop-shell">
    {{-- LEFT FILTERS SIDEBAR --}}
    <aside class="ia-filters-sidebar">
        <h5 style="font-family:var(--font-display);color:#F4CE6A;font-size:1.35rem;font-weight:700;margin-bottom:18px;">
            <i class="fas fa-sliders-h me-2"></i>Filters
        </h5>

        <form method="GET" action="{{ route('shop.index') }}" id="filterForm">
            <div class="ia-filter-group">
                <h6>Language</h6>
                @foreach(['arabic' => 'Arabic', 'urdu' => 'Urdu', 'english' => 'English'] as $key => $label)
                    <label class="ia-filter-option">
                        <input type="checkbox" name="language[]" value="{{ $key }}"
                               {{ in_array($key, (array) request('language', [])) ? 'checked' : '' }}>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>

            <div class="ia-filter-group">
                <h6>Category</h6>
                @foreach(['quranic' => 'Quranic Ayat', 'names' => 'Names', 'quotes' => 'Quotes', 'poetry' => 'Poetry', 'custom' => 'Custom'] as $key => $label)
                    <label class="ia-filter-option">
                        <input type="checkbox" name="category[]" value="{{ $key }}"
                               {{ in_array($key, (array) request('category', [])) ? 'checked' : '' }}>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>

            <div class="ia-filter-group">
                <h6>Size</h6>
                @foreach(['small' => 'Small', 'medium' => 'Medium', 'large' => 'Large', 'custom' => 'Custom'] as $key => $label)
                    <label class="ia-filter-option">
                        <input type="checkbox" name="size[]" value="{{ $key }}"
                               {{ in_array($key, (array) request('size', [])) ? 'checked' : '' }}>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>

            <div class="ia-filter-group">
                <h6>Material</h6>
                @foreach(['canvas' => 'Canvas', 'paper' => 'Paper'] as $key => $label)
                    <label class="ia-filter-option">
                        <input type="checkbox" name="material[]" value="{{ $key }}"
                               {{ in_array($key, (array) request('material', [])) ? 'checked' : '' }}>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>

            <div class="ia-filter-group" style="border-bottom:0;margin-bottom:12px;">
                <h6>Artist</h6>
                @foreach(['all' => 'All Artists', 'official' => 'InkAura Owner Studio ⭐', 'others' => 'Other Artists'] as $key => $label)
                    <label class="ia-filter-option">
                        <input type="radio" name="artist" value="{{ $key }}"
                               {{ request('artist', 'all') == $key ? 'checked' : '' }}>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>

            <button type="submit" class="btn-gold w-100" style="padding:12px;">APPLY FILTERS</button>
            <a href="{{ route('shop.index') }}" class="btn-outline-gold w-100 mt-2" style="padding:10px;">CLEAR ALL</a>
        </form>
    </aside>

    {{-- RIGHT CALLIGRAPHY ARTWORKS GRID (STARTS AT TOP) --}}
    <div class="ia-shop-main">
        <div class="ia-shop-topbar">
            <div style="color:#D4CCBC;font-size:14px;">
                Showing <strong style="color:#F6CF6B;">{{ $artworks->total() ?? 0 }}</strong> calligraphy artworks
            </div>

            <form method="GET" action="{{ route('shop.index') }}" id="sortForm" style="display:flex;align-items:center;gap:10px;">
                @foreach(request()->except('sort') as $key => $value)
                    @if(is_array($value))
                        @foreach($value as $v)
                            <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                        @endforeach
                    @else
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach
                <label style="color:#F4CE6A;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;">Sort By:</label>
                <select name="sort" onchange="document.getElementById('sortForm').submit()"
                        style="background:rgba(6, 12, 10, 0.92);border:1px solid rgba(229,185,92,0.45);border-radius:8px;color:#F8F4EA;padding:7px 14px;font-size:13px;outline:none;">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                </select>
            </form>
        </div>

        <div class="ia-products-grid">
            @forelse($artworks as $artwork)
                <article class="ia-shop-card">
                    <div class="ia-shop-thumb">
                        <a href="{{ route('product.show', $artwork->id) }}">
                            <img src="{{ asset('storage/' . $artwork->image_url) }}"
                                 alt="{{ $artwork->title }}"
                                 onerror="this.src='{{ asset('images/Ayaatul Kursi.jpg') }}';">
                        </a>
                        @if($artwork->artist && $artwork->artist->user && in_array($artwork->artist->user->role, ['owner_artist', 'admin']))
                            <span class="ia-shop-badge"><i class="fas fa-crown me-1"></i>InkAura Original</span>
                        @else
                            <span class="ia-shop-badge">Handmade</span>
                        @endif
                    </div>

                    <div class="ia-shop-body">
                        <div style="font-size:11px;color:#F4CE6A;font-weight:700;letter-spacing:1px;text-transform:uppercase;margin-bottom:4px;">
                            <i class="fas fa-palette me-1"></i>{{ $artwork->artist->user->name ?? 'InkAura Studio' }}
                        </div>

                        <h5 style="font-family:var(--font-display);font-size:1.3rem;font-weight:700;color:#FFFFFF;margin-bottom:6px;">
                            <a href="{{ route('product.show', $artwork->id) }}" style="color:#FFFFFF;">{{ Str::limit($artwork->title, 34) }}</a>
                        </h5>

                        <div style="font-size:12px;color:#CFC7B7;margin-bottom:10px;">
                            {{ ucfirst($artwork->language) }} • {{ $artwork->material ?? 'Canvas' }}
                        </div>

                        <div class="ia-shop-actions">
                            <span style="font-family:var(--font-display);font-size:1.35rem;font-weight:700;color:#F6CF6B;">
                                Rs. {{ number_format($artwork->price) }}
                            </span>

                            <div class="d-flex gap-2">
                                <a href="{{ route('ar.preview', ['artwork_id' => $artwork->id]) }}"
                                   class="btn-outline-gold"
                                   style="padding:7px 10px;font-size:11px;"
                                   title="Preview Live on Wall">
                                    <i class="fas fa-camera"></i> Live AR
                                </a>

                                <form method="POST" action="{{ route('cart.add') }}">
                                    @csrf
                                    <input type="hidden" name="artwork_id" value="{{ $artwork->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn-gold" style="padding:7px 11px;font-size:11px;" title="Add to Bag">
                                        <i class="fas fa-shopping-bag"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div style="grid-column:1 / -1;background:rgba(9,17,14,0.90);backdrop-filter:blur(16px);border:1px solid rgba(229,185,92,0.34);border-radius:16px;padding:48px;text-align:center;color:#F8F4EA;">
                    <i class="fas fa-palette" style="font-size:3rem;color:#E5B95C;opacity:0.6;"></i>
                    <h3 style="margin-top:16px;color:#FFFFFF;">No artworks match these filters</h3>
                    <p style="color:#D4CCBC;">Try clearing your filters to view the full calligraphy collection.</p>
                    <a href="{{ route('shop.index') }}" class="btn-gold mt-2">Show All Artworks</a>
                </div>
            @endforelse
        </div>

        @if($artworks->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $artworks->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
