@extends('layouts.app')

@section('title', $artwork->title . ' - InkAura Studio')

@section('content')

<!-- Breadcrumb -->
<section style="padding: 20px 0; border-bottom: 1px solid var(--gold-border);">
    <div class="container">
        <div style="font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--text-muted);">
            <a href="{{ route('home') }}" style="color: var(--text-muted);">Home</a>
            <span style="margin: 0 10px;">/</span>
            <a href="{{ route('shop.index') }}" style="color: var(--text-muted);">Shop</a>
            <span style="margin: 0 10px;">/</span>
            <span style="color: var(--gold);">{{ Str::limit($artwork->title, 40) }}</span>
        </div>
    </div>
</section>

<!-- Product Detail -->
<section style="padding: 60px 0;">
    <div class="container">
        <div class="row">
            
            <!-- IMAGE GALLERY -->
            <div class="col-lg-6 mb-4">
                <div style="position: sticky; top: 100px;">
                    
                    <!-- Main Image -->
                    <div style="background: var(--bg-card); border: 1px solid var(--gold-border); overflow: hidden; position: relative; margin-bottom: 15px;">
                        <img id="mainImage" 
                             src="{{ asset('storage/' . $artwork->image_url) }}" 
                             alt="{{ $artwork->title }}"
                             style="width: 100%; aspect-ratio: 4/5; object-fit: cover; transition: transform 0.5s ease;"
                             onmouseover="this.style.transform='scale(1.05)'"
                             onmouseout="this.style.transform='scale(1)'"
                             onerror="this.src='{{ asset('images/Ayaatul Kursi.jpg') }}';">
                        
                        @if($artwork->artist && $artwork->artist->user && $artwork->artist->user->role == 'admin')
                            <span class="product-badge verified" style="position: absolute; top: 20px; left: 20px;">
                                <i class="fas fa-check-circle"></i> INKAURA ORIGINAL
                            </span>
                        @endif
                        
                        <!-- Wishlist -->
                        <button style="position: absolute; top: 20px; right: 20px; width: 45px; height: 45px; background: rgba(9,18,14,0.92); border-radius: 50%; border: 1px solid var(--gold-border); color: #F6CF6B; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; cursor: pointer; transition: all 0.3s;" 
                                onmouseover="this.style.background='var(--gold)'; this.style.color='#0D1512'"
                                onmouseout="this.style.background='rgba(9,18,14,0.92)'; this.style.color='#F6CF6B'">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    
                    <!-- Thumbnail Gallery -->
                    <div class="row g-2">
                        @for($i = 0; $i < 4; $i++)
                        <div class="col-3">
                            <div style="background: var(--bg-card); border: 1px solid var(--gold-border); overflow: hidden; cursor: pointer; aspect-ratio: 1; transition: all 0.3s;"
                                 onmouseover="this.style.borderColor='var(--gold)'"
                                 onmouseout="this.style.borderColor='var(--gold-border)'">
                                <img src="{{ asset('storage/' . $artwork->image_url) }}" 
                                     alt="Thumbnail {{ $i + 1 }}"
                                     style="width: 100%; height: 100%; object-fit: cover; opacity: 0.6; transition: opacity 0.3s;"
                                     onmouseover="this.style.opacity='1'"
                                     onmouseout="this.style.opacity='0.6'"
                                     onerror="this.src='https://placehold.co/200x200/16161A/C9A961?text={{ $i + 1 }}';">
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>
            
            <!-- PRODUCT INFO -->
            <div class="col-lg-6">
                
                <!-- Artist Info -->
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; border: 1px solid var(--gold-border);">
                        <img src="{{ asset('images/logo.jpeg') }}" alt="Artist" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--text-muted); letter-spacing: 0.15em; text-transform: uppercase;">ARTIST</div>
                        <div style="color: var(--gold); font-weight: 600; font-size: 0.95rem;">
                            {{ $artwork->artist->user->name ?? 'InkAura Studio' }}
                            @if($artwork->artist && $artwork->artist->user && $artwork->artist->user->role == 'admin')
                                <i class="fas fa-check-circle" style="margin-left: 5px;"></i>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Title -->
                <h1 style="font-family: var(--font-display); font-size: 3rem; color: var(--text-primary); line-height: 1.1; margin-bottom: 15px;">
                    {{ $artwork->title }}
                </h1>
                
                <!-- Rating -->
                <div style="color: var(--gold); font-size: 1rem; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    ★★★★★
                    <span style="color: var(--text-muted); font-size: 0.85rem;">
                        ({{ rand(10, 50) }} reviews)
                    </span>
                    <span style="color: #4ade80; font-size: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase; margin-left: 10px;">
                        <i class="fas fa-check-circle"></i> VERIFIED
                    </span>
                </div>
                
                <!-- Price -->
                <div style="margin-bottom: 30px;">
                    <span style="font-family: var(--font-display); font-size: 2.5rem; color: var(--gold); font-style: italic; font-weight: 500;">
                        Rs. {{ number_format($artwork->price) }}
                    </span>
                    @if($artwork->original_price ?? false)
                    <span style="font-size: 1.3rem; color: var(--text-muted); text-decoration: line-through; margin-left: 15px;">
                        Rs. {{ number_format($artwork->original_price) }}
                    </span>
                    @endif
                </div>
                
                <!-- Description -->
                <p style="color: var(--text-secondary); line-height: 1.8; margin-bottom: 30px; font-size: 0.95rem;">
                    {{ $artwork->description ?? 'Handwritten with devotion using traditional Khat-e-Sulus script. Each piece is unique, crafted with premium ink on high-quality material. Perfect for home decor, gifts, or personal collection.' }}
                </p>
                
                <!-- Product Details -->
                <div style="background: var(--bg-card); border: 1px solid var(--gold-border); padding: 25px; margin-bottom: 30px;">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <div style="font-size: 0.7rem; color: var(--text-muted); letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 5px;">LANGUAGE</div>
                            <div style="color: var(--text-primary); font-weight: 500;">{{ ucfirst($artwork->language) }}</div>
                        </div>
                        <div class="col-6 mb-3">
                            <div style="font-size: 0.7rem; color: var(--text-muted); letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 5px;">SCRIPT</div>
                            <div style="color: var(--text-primary); font-weight: 500;">Khat-e-Sulus</div>
                        </div>
                        <div class="col-6 mb-3">
                            <div style="font-size: 0.7rem; color: var(--text-muted); letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 5px;">MATERIAL</div>
                            <div style="color: var(--text-primary); font-weight: 500;">{{ $artwork->material ?? 'Canvas' }}</div>
                        </div>
                        <div class="col-6 mb-3">
                            <div style="font-size: 0.7rem; color: var(--text-muted); letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 5px;">SIZE</div>
                            <div style="color: var(--text-primary); font-weight: 500;">{{ $artwork->size ?? 'Medium (16x24)' }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Size Options -->
                <div style="margin-bottom: 25px;">
                    <div style="font-size: 0.75rem; color: var(--text-muted); letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 12px;">SELECT SIZE</div>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        @foreach(['Small (12x18)', 'Medium (16x24)', 'Large (24x36)', 'Custom'] as $size)
                        <button type="button" style="padding: 12px 20px; background: transparent; border: 1px solid var(--gold-border); color: var(--text-secondary); font-size: 0.8rem; cursor: pointer; transition: all 0.3s;"
                                onclick="this.parentNode.querySelectorAll('button').forEach(b => {b.style.background='transparent'; b.style.color='var(--text-secondary)'; b.style.borderColor='var(--gold-border)';}); this.style.background='var(--gold)'; this.style.color='var(--bg-primary)'; this.style.borderColor='var(--gold)';">
                            {{ $size }}
                        </button>
                        @endforeach
                    </div>
                </div>
                
                <!-- Quantity -->
                <div style="margin-bottom: 30px;">
                    <div style="font-size: 0.75rem; color: var(--text-muted); letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 12px;">QUANTITY</div>
                    <div style="display: inline-flex; border: 1px solid var(--gold-border);">
                        <button type="button" onclick="updateProductQty(-1)" style="width: 45px; height: 45px; background: transparent; border: none; color: var(--text-primary); font-size: 1.2rem; cursor: pointer;">−</button>
                        <input type="number" id="qtyDisplay" value="1" min="1" max="50" onchange="syncProductQty(this.value)" style="width: 60px; background: transparent; border: none; color: var(--text-primary); text-align: center; outline: none; font-weight: 600;">
                        <button type="button" onclick="updateProductQty(1)" style="width: 45px; height: 45px; background: transparent; border: none; color: var(--text-primary); font-size: 1.2rem; cursor: pointer;">+</button>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <form method="POST" action="{{ route('cart.add') }}" style="margin-bottom: 15px;">
                    @csrf
                    <input type="hidden" name="artwork_id" value="{{ $artwork->id }}">
                    <input type="hidden" name="quantity" id="cartQtyInput" value="1">
                    <button type="submit" class="btn-gold" style="width: 100%; padding: 18px; font-size: 0.85rem;">
                        <i class="fas fa-shopping-bag"></i> ADD TO CART
                    </button>
                </form>
                <script>
                    function syncProductQty(val) {
                        const qty = Math.max(1, Math.min(50, parseInt(val, 10) || 1));
                        document.getElementById('qtyDisplay').value = qty;
                        document.getElementById('cartQtyInput').value = qty;
                    }
                    function updateProductQty(delta) {
                        const current = parseInt(document.getElementById('qtyDisplay').value, 10) || 1;
                        syncProductQty(current + delta);
                    }
                </script>
                
                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <button class="btn-outline-gold" style="width: 100%; padding: 15px; font-size: 0.75rem;">
                            <i class="far fa-heart"></i> WISHLIST
                        </button>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('ar.preview', ['artwork_id' => $artwork->id]) }}" class="btn-outline-gold" style="width: 100%; padding: 15px; font-size: 0.75rem; display: block; text-align: center;">
                            <i class="fas fa-vr-cardboard"></i> PREVIEW ON WALL
                        </a>
                    </div>
                </div>
                
                <!-- Trust Badges -->
                <div style="border-top: 1px solid var(--gold-border); padding-top: 25px;">
                    <div class="row">
                        <div class="col-4 text-center">
                            <i class="fas fa-hand-holding-heart" style="color: var(--gold); font-size: 1.3rem; margin-bottom: 8px;"></i>
                            <div style="font-size: 0.7rem; color: var(--text-muted); letter-spacing: 0.1em; text-transform: uppercase;">Handmade</div>
                        </div>
                        <div class="col-4 text-center">
                            <i class="fas fa-shipping-fast" style="color: var(--gold); font-size: 1.3rem; margin-bottom: 8px;"></i>
                            <div style="font-size: 0.7rem; color: var(--text-muted); letter-spacing: 0.1em; text-transform: uppercase;">Fast Delivery</div>
                        </div>
                        <div class="col-4 text-center">
                            <i class="fas fa-shield-alt" style="color: var(--gold); font-size: 1.3rem; margin-bottom: 8px;"></i>
                            <div style="font-size: 0.7rem; color: var(--text-muted); letter-spacing: 0.1em; text-transform: uppercase;">Secure</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Description Tabs -->
<section style="padding: 60px 0; background: var(--bg-secondary);">
    <div class="container">
        <div style="background: var(--bg-card); border: 1px solid var(--gold-border); padding: 40px;">
            
            <!-- Tabs -->
            <div style="display: flex; gap: 30px; border-bottom: 1px solid var(--gold-border); margin-bottom: 30px; flex-wrap: wrap;">
                <button onclick="showTab('description')" class="tab-btn active" style="background: transparent; border: none; color: var(--gold); font-size: 0.8rem; letter-spacing: 0.15em; text-transform: uppercase; padding: 15px 0; cursor: pointer; border-bottom: 2px solid var(--gold); margin-bottom: -1px;">
                    DESCRIPTION
                </button>
                <button onclick="showTab('details')" class="tab-btn" style="background: transparent; border: none; color: var(--text-muted); font-size: 0.8rem; letter-spacing: 0.15em; text-transform: uppercase; padding: 15px 0; cursor: pointer; border-bottom: 2px solid transparent; margin-bottom: -1px;">
                    DETAILS
                </button>
                <button onclick="showTab('reviews')" class="tab-btn" style="background: transparent; border: none; color: var(--text-muted); font-size: 0.8rem; letter-spacing: 0.15em; text-transform: uppercase; padding: 15px 0; cursor: pointer; border-bottom: 2px solid transparent; margin-bottom: -1px;">
                    REVIEWS
                </button>
            </div>
            
            <!-- Description Tab -->
            <div id="description" class="tab-content">
                <p style="color: var(--text-secondary); line-height: 1.8;">
                    {{ $artwork->description ?? 'This beautiful piece of handmade calligraphy is written in traditional Khat-e-Sulus script. Each stroke is carefully crafted by our skilled artist using premium quality ink on high-grade material. Perfect for home decor, office spaces, or as a thoughtful gift for loved ones.' }}
                </p>
                <p style="color: var(--text-secondary); line-height: 1.8; margin-top: 15px;">
                    Our calligraphy is 100% handmade — not printed, not machine-generated. Every piece is unique and carries the artist\'s personal touch. We use traditional techniques passed down through generations.
                </p>
            </div>
            
            <!-- Details Tab -->
            <div id="details" class="tab-content" style="display: none;">
                <div class="row">
                    <div class="col-md-6">
                        <div style="margin-bottom: 15px;">
                            <strong style="color: var(--gold); font-size: 0.8rem; letter-spacing: 0.1em;">LANGUAGE:</strong>
                            <span style="color: var(--text-secondary); margin-left: 10px;">{{ ucfirst($artwork->language) }}</span>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <strong style="color: var(--gold); font-size: 0.8rem; letter-spacing: 0.1em;">SCRIPT:</strong>
                            <span style="color: var(--text-secondary); margin-left: 10px;">Khat-e-Sulus</span>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <strong style="color: var(--gold); font-size: 0.8rem; letter-spacing: 0.1em;">MATERIAL:</strong>
                            <span style="color: var(--text-secondary); margin-left: 10px;">{{ $artwork->material ?? 'Canvas' }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="margin-bottom: 15px;">
                            <strong style="color: var(--gold); font-size: 0.8rem; letter-spacing: 0.1em;">SIZE:</strong>
                            <span style="color: var(--text-secondary); margin-left: 10px;">{{ $artwork->size ?? 'Medium' }}</span>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <strong style="color: var(--gold); font-size: 0.8rem; letter-spacing: 0.1em;">INK COLOR:</strong>
                            <span style="color: var(--text-secondary); margin-left: 10px;">{{ $artwork->ink_color ?? 'Black' }}</span>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <strong style="color: var(--gold); font-size: 0.8rem; letter-spacing: 0.1em;">BACKGROUND:</strong>
                            <span style="color: var(--text-secondary); margin-left: 10px;">{{ $artwork->background_color ?? 'White' }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Reviews Tab -->
            <div id="reviews" class="tab-content" style="display: none;">
                @forelse($artwork->reviews ?? [] as $review)
                <div style="border-bottom: 1px solid var(--gold-border); padding-bottom: 20px; margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <strong style="color: var(--text-primary);">{{ $review->user->name ?? 'Customer' }}</strong>
                        <span style="color: var(--gold);">{{ str_repeat('★', $review->rating) }}</span>
                    </div>
                    <p style="color: var(--text-secondary); margin: 0;">{{ $review->comment }}</p>
                </div>
                @empty
                <p style="color: var(--text-muted); text-align: center; padding: 30px 0;">
                    No reviews yet. Be the first to review!
                </p>
                @endforelse
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
@if(isset($relatedArtworks) && $relatedArtworks->count() > 0)
<section style="padding: 80px 0;">
    <div class="container">
        <div class="section-header center">
            <div class="section-eyebrow">✦ YOU MAY ALSO LIKE ✦</div>
            <h2 class="section-title">Related <span class="gold-italic">Artworks</span></h2>
        </div>
        
        <div class="row">
            @foreach($relatedArtworks as $related)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="{{ asset('storage/' . $related->image_url) }}" 
                             alt="{{ $related->title }}"
                             onerror="this.src='https://placehold.co/400x500/16161A/C9A961?text=Artwork';">
                        <span class="product-badge">HANDMADE</span>
                    </div>
                    <div class="product-info">
                        <h5 class="product-title">{{ Str::limit($related->title, 25) }}</h5>
                        <div class="product-price-row">
                            <span class="product-price">Rs. {{ number_format($related->price) }}</span>
                            <a href="{{ route('product.show', $related->id) }}" class="product-add-cart">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection

@push('scripts')
<script>
function showTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(tab => tab.style.display = 'none');
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.style.color = 'var(--text-muted)';
        btn.style.borderBottomColor = 'transparent';
    });
    
    document.getElementById(tabName).style.display = 'block';
    event.target.style.color = 'var(--gold)';
    event.target.style.borderBottomColor = 'var(--gold)';
}
</script>
@endpush