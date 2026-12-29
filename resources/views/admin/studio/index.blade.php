
@extends('layouts.app')

@section('title', 'My Studio Products - InkAura Studio')

@section('content')

<section class="studio-products-section">
    <div class="container">

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="section-eyebrow">
                    ✦ OFFICIAL COLLECTION ✦
                </div>

                <h1 class="studio-page-title">
                    My Studio <span class="gold-italic">Products</span>
                </h1>

                <p class="studio-muted">
                    Manage your official InkAura Studio handmade calligraphy collection.
                </p>
            </div>

            <a href="{{ route('owner.studio.create') }}"
               class="btn btn-gold">
                <i class="fas fa-plus me-2"></i>
                Add New Product
            </a>
        </div>

        <!-- Success and Error Messages -->
        @if(session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- Collection Summary -->
        <div class="studio-summary mb-4">
            <div>
                <span class="studio-summary-label">STUDIO ARTWORKS</span>
                <h3>{{ $artworks->total() }}</h3>
            </div>

            <div class="studio-summary-badge">
                <i class="fas fa-crown me-2"></i>
                Official InkAura Studio Collection
            </div>
        </div>

        <!-- Artwork Listing -->
        @if($artworks->count() > 0)

            <div class="row g-4">

                @foreach($artworks as $artwork)

                    <div class="col-lg-4 col-md-6">
                        <div class="studio-product-card">

                            <!-- Artwork Image -->
                            <div class="studio-product-image">

                                @if($artwork->image_url)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($artwork->image_url) }}"
                                        alt="{{ $artwork->title }}"
                                        loading="lazy">
                                @else
                                    <div class="studio-image-placeholder">
                                        <i class="fas fa-image"></i>
                                        <span>No Image Available</span>
                                    </div>
                                @endif

                                <!-- Status -->
                                <span class="studio-status
                                    {{ $artwork->status === 'approved' ? 'status-approved' : ($artwork->status === 'pending' ? 'status-pending' : 'status-rejected') }}">
                                    {{ ucfirst($artwork->status) }}
                                </span>
                            </div>

                            <!-- Product Details -->
                            <div class="studio-product-content">

                                <div class="studio-category">
                                    {{ $artwork->category?->name ?? 'Uncategorized' }}
                                </div>

                                <h3 class="studio-product-title">
                                    {{ $artwork->title }}
                                </h3>

                                <p class="studio-product-description">
                                    {{ \Illuminate\Support\Str::limit($artwork->description ?? 'Handmade calligraphy artwork.', 100) }}
                                </p>

                                <div class="studio-product-meta">
                                    <span>
                                        <i class="fas fa-language"></i>
                                        {{ ucfirst($artwork->language ?? 'N/A') }}
                                    </span>

                                    <span>
                                        <i class="fas fa-ruler-combined"></i>
                                        {{ $artwork->size ?: 'N/A' }}
                                    </span>
                                </div>

                                <div class="studio-product-price">
                                    Rs. {{ number_format($artwork->price, 2) }}
                                </div>

                                <!-- Product Actions -->
                                <div class="studio-product-actions">

                                    <a href="{{ route('product.show', $artwork->id) }}"
                                       class="studio-btn studio-btn-view">
                                        <i class="fas fa-eye"></i>
                                        View
                                    </a>

                                    <a href="{{ route('owner.studio.edit', $artwork->id) }}"
                                       class="studio-btn studio-btn-edit">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('owner.studio.delete', $artwork->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this artwork?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="studio-btn studio-btn-delete">
                                            <i class="fas fa-trash"></i>
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </div>
                        </div>
                    </div>

                @endforeach

            </div>

            <!-- Pagination -->
            <div class="mt-5">
                {{ $artworks->links() }}
            </div>

        @else

            <!-- Empty State -->
            <div class="studio-empty-state">
                <div class="studio-empty-icon">
                    <i class="fas fa-palette"></i>
                </div>

                <h3>No Studio Products Yet</h3>

                <p>
                    Your official InkAura Studio collection is empty.
                    Start by uploading your first handmade calligraphy artwork.
                </p>

                <a href="{{ route('owner.studio.create') }}"
                   class="btn btn-gold">
                    <i class="fas fa-plus me-2"></i>
                    Add First Product
                </a>
            </div>

        @endif

        <!-- Back Button -->
        <div class="mt-5">
            <a href="{{ route('owner.dashboard') }}"
               class="studio-back-link">
                <i class="fas fa-arrow-left me-2"></i>
                Back to Owner Studio
            </a>
        </div>

    </div>
</section>

<style>
    .studio-products-section {
        padding: 60px 0;
    }

    .studio-page-title {
        font-family: var(--font-display);
        font-size: clamp(2rem, 4vw, 2.7rem);
        color: var(--text-primary);
        margin-top: 10px;
    }

    .studio-muted {
        color: var(--text-muted);
        font-size: 0.95rem;
    }

    .studio-summary {
        background: var(--bg-card);
        border: 1px solid var(--gold-border);
        padding: 25px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .studio-summary-label {
        color: var(--text-muted);
        font-size: 0.75rem;
        letter-spacing: 0.12em;
    }

    .studio-summary h3 {
        color: var(--gold);
        font-family: var(--font-display);
        font-size: 2rem;
        margin: 5px 0 0;
    }

    .studio-summary-badge {
        color: var(--gold);
        border: 1px solid var(--gold-border);
        padding: 10px 15px;
        font-size: 0.8rem;
    }

    .studio-product-card {
        background: var(--bg-card);
        border: 1px solid var(--gold-border);
        height: 100%;
        overflow: hidden;
        transition: 0.3s ease;
    }

    .studio-product-card:hover {
        border-color: var(--gold);
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    }

    .studio-product-image {
        height: 240px;
        position: relative;
        overflow: hidden;
        background: var(--bg-secondary);
    }

    .studio-product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .studio-product-card:hover img {
        transform: scale(1.04);
    }

    .studio-image-placeholder {
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        color: var(--text-muted);
    }

    .studio-image-placeholder i {
        font-size: 2.5rem;
        color: var(--gold);
    }

    .studio-status {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 7px 12px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        border-radius: 4px;
    }

    .status-approved {
        background: #14532d;
        color: #bbf7d0;
    }

    .status-pending {
        background: #78350f;
        color: #fde68a;
    }

    .status-rejected {
        background: #7f1d1d;
        color: #fecaca;
    }

    .studio-product-content {
        padding: 25px;
    }

    .studio-category {
        color: var(--gold);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        margin-bottom: 10px;
    }

    .studio-product-title {
        color: var(--text-primary);
        font-family: var(--font-display);
        font-size: 1.45rem;
        margin-bottom: 12px;
        overflow-wrap: anywhere;
    }

    .studio-product-description {
        color: var(--text-muted);
        font-size: 0.9rem;
        line-height: 1.6;
        min-height: 45px;
    }

    .studio-product-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin: 15px 0;
        color: var(--text-secondary);
        font-size: 0.8rem;
    }

    .studio-product-meta i {
        color: var(--gold);
        margin-right: 5px;
    }

    .studio-product-price {
        color: var(--gold);
        font-family: var(--font-display);
        font-size: 1.7rem;
        margin-bottom: 20px;
    }

    .studio-product-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .studio-product-actions form {
        margin: 0;
    }

    .studio-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 13px;
        font-size: 0.8rem;
        border: 1px solid var(--gold-border);
        text-decoration: none;
        cursor: pointer;
        background: transparent;
        color: var(--text-primary);
        border-radius: 4px;
        transition: 0.2s;
    }

    .studio-btn:hover {
        border-color: var(--gold);
        color: var(--gold);
    }

    .studio-btn-edit {
        color: var(--gold);
    }

    .studio-btn-delete {
        border-color: rgba(239,68,68,0.4);
        color: #f87171;
    }

    .studio-btn-delete:hover {
        background: rgba(239,68,68,0.1);
        border-color: #f87171;
        color: #f87171;
    }

    .studio-empty-state {
        background: var(--bg-card);
        border: 1px solid var(--gold-border);
        padding: 65px 25px;
        text-align: center;
    }

    .studio-empty-icon {
        color: var(--gold);
        font-size: 3.5rem;
        margin-bottom: 20px;
    }

    .studio-empty-state h3 {
        color: var(--text-primary);
        font-family: var(--font-display);
        font-size: 1.8rem;
    }

    .studio-empty-state p {
        color: var(--text-muted);
        max-width: 450px;
        margin: 15px auto 25px;
    }

    .studio-back-link {
        color: var(--gold);
        text-decoration: none;
        font-size: 0.9rem;
    }

    .studio-back-link:hover {
        text-decoration: underline;
        color: var(--gold);
    }

    @media (max-width: 576px) {
        .studio-products-section {
            padding: 35px 0;
        }

        .studio-product-image {
            height: 210px;
        }

        .studio-product-content {
            padding: 20px;
        }
    }
</style>

@endsection
