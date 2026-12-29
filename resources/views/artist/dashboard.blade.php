@extends('layouts.app')

@section('title', 'Artist Dashboard - InkAura Studio')

@section('content')
<section style="padding: 50px 0 70px; background: transparent; min-height: 85vh;">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center flex-wrap mb-5 gap-3">
            <div>
                <div class="section-eyebrow">✦ GENERAL ARTIST PORTAL ✦</div>
                <h1 style="font-family: var(--font-display); font-size: 2.5rem; color: var(--text-primary); font-weight: 700;">
                    Welcome, <span class="gold-italic">{{ auth()->user()?->name ?? 'Artist' }}</span>
                </h1>
            </div>
            <div class="d-flex align-items-center gap-3 flex-wrap">
                @if(isset($artist) && $artist->approval_status === 'approved')
                    <span style="padding: 8px 18px; background: rgba(16, 185, 129, 0.16); border: 1px solid #34D399; border-radius: 999px; color: #6EE7B7; font-size: 0.75rem; font-weight: 700;">
                        <i class="fas fa-check-circle me-1"></i> APPROVED ARTIST
                    </span>
                    <a href="{{ route('artist.artwork.create') }}" class="btn-gold">
                        <i class="fas fa-plus"></i> Upload Artwork
                    </a>
                @else
                    <span style="padding: 8px 18px; background: rgba(245, 158, 11, 0.18); border: 1px solid #FBBF24; border-radius: 999px; color: #FDE68A; font-size: 0.75rem; font-weight: 700;">
                        <i class="fas fa-clock me-1"></i> PENDING APPROVAL
                    </span>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger mb-4">{{ session('error') }}</div>
        @endif

        @if(isset($artist) && $artist->approval_status === 'pending')
            <div style="background: rgba(10, 20, 16, 0.90); backdrop-filter: blur(16px); border: 1px solid rgba(245, 158, 11, 0.55); border-radius: 16px; padding: 26px; margin-bottom: 30px; box-shadow: var(--card-shadow);">
                <h4 style="color: #FDE68A; font-family: var(--font-display); font-weight: 700; margin-bottom: 8px;">
                    <i class="fas fa-hourglass-half me-1"></i> Your Artist Application is Under Review
                </h4>
                <p style="color: var(--text-secondary); margin: 0;">Once approved by the Platform Admin, you can upload and sell your handmade calligraphy here.</p>
            </div>
        @endif

        <div class="row g-4">
            @forelse($artworks ?? [] as $artwork)
                <div class="col-lg-4 col-md-6">
                    <div class="product-card">
                        <div class="product-image-wrapper">
                            <img src="{{ asset('storage/' . $artwork->image_url) }}" alt="{{ $artwork->title }}"
                                 onerror="this.src='{{ asset('images/Ayaatul Kursi.jpg') }}';">
                            <span class="product-badge">{{ strtoupper($artwork->status) }}</span>
                        </div>
                        <div class="product-info">
                            <h5 class="product-title">{{ $artwork->title }}</h5>
                            <div class="product-meta">{{ ucfirst($artwork->language) }} • {{ $artwork->category->name ?? 'Calligraphy' }}</div>
                            <div class="product-price-row">
                                <span class="product-price">Rs. {{ number_format($artwork->price) }}</span>
                                <form action="{{ route('artist.artwork.delete', $artwork->id) }}" method="POST" onsubmit="return confirm('Delete this artwork?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div style="background:rgba(10,20,16,0.90);backdrop-filter:blur(16px);border:1px solid var(--gold-border);border-radius:16px;padding:44px;text-align:center;box-shadow:var(--card-shadow);">
                        <p style="color:var(--text-secondary);margin:0;">No artworks uploaded yet. Click Upload Artwork above to add your calligraphy masterpiece.</p>
                    </div>
                </div>
            @endforelse
        </div>

        @if(isset($artworks) && method_exists($artworks, 'links'))
            <div class="mt-4">{{ $artworks->links() }}</div>
        @endif
    </div>
</section>
@endsection
