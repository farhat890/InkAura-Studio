@extends('layouts.app')

@section('title', 'Shopping Cart - InkAura Studio')

@section('content')

<!-- Page Header -->
<section style="padding: 80px 0 40px; border-bottom: 1px solid var(--gold-border);">
    <div class="container">
        <div class="text-center">
            <div class="section-eyebrow">✦ YOUR SELECTION ✦</div>
            <h1 class="section-title">Shopping <span class="gold-italic">Cart</span></h1>
            <p class="section-subtitle mx-auto">
                Review your selected handmade calligraphy pieces before checkout.
            </p>
        </div>
    </div>
</section>

<!-- Cart Content -->
<section style="padding: 60px 0;">
    <div class="container">
        
        @if($cart->items->count() > 0)
        
        <div class="row">
            
            <!-- CART ITEMS -->
            <div class="col-lg-8 mb-4">
                <div style="background: var(--bg-card); border: 1px solid var(--gold-border); padding: 30px;">
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 20px; border-bottom: 1px solid var(--gold-border); margin-bottom: 25px;">
                        <h5 style="font-family: var(--font-display); color: var(--gold); font-size: 1.3rem; margin: 0; letter-spacing: 0.1em;">
                            <i class="fas fa-shopping-bag"></i> YOUR ITEMS ({{ $cart->items->count() }})
                        </h5>
                        <span style="color: var(--text-muted); font-size: 0.85rem;">
                            <i class="fas fa-check-circle" style="color: #4ade80;"></i> All handmade
                        </span>
                    </div>
                    
                    @foreach($cart->items as $item)
                    <div style="display: flex; gap: 20px; padding: 25px 0; border-bottom: 1px solid var(--gold-border); flex-wrap: wrap;">
                        
                        <!-- Product Image -->
                        <div style="width: 120px; height: 150px; flex-shrink: 0; background: var(--bg-secondary); border: 1px solid var(--gold-border); overflow: hidden;">
                            <img src="{{ asset('storage/' . $item->artwork->image_url) }}" 
                                 alt="{{ $item->artwork->title }}"
                                 style="width: 100%; height: 100%; object-fit: cover;"
                                 onerror="this.src='{{ asset('images/Ayaatul Kursi.jpg') }}';">
                        </div>
                        
                        <!-- Product Info -->
                        <div style="flex: 1; min-width: 200px;">
                            <div style="font-size: 0.7rem; color: var(--gold); letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 5px;">
                                <i class="fas fa-palette"></i> {{ $item->artwork->artist->user->name ?? 'InkAura Studio' }}
                            </div>
                            
                            <h5 style="font-family: var(--font-display); font-size: 1.4rem; color: var(--text-primary); margin-bottom: 8px;">
                                {{ $item->artwork->title }}
                            </h5>
                            
                            <div style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 12px;">
                                {{ ucfirst($item->artwork->language) }} • {{ $item->artwork->material ?? 'Canvas' }}
                            </div>
                            
                            <div style="font-family: var(--font-display); font-size: 1.4rem; color: var(--gold); font-style: italic;">
                                Rs. {{ number_format($item->artwork->price) }}
                            </div>
                        </div>
                        
                        <!-- Quantity + Remove -->
                        <div style="display: flex; flex-direction: column; justify-content: space-between; align-items: flex-end; min-width: 150px;">
                            
                            <form method="POST" action="{{ route('cart.remove', $item->id) }}" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: transparent; border: none; color: var(--text-muted); font-size: 1.1rem; cursor: pointer; padding: 5px 10px; transition: color 0.3s;"
                                        onmouseover="this.style.color='#f87171'" 
                                        onmouseout="this.style.color='var(--text-muted)'"
                                        title="Remove">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                            
                            <form method="POST" action="{{ route('cart.update', $item->id) }}" style="margin: 0;">
                                @csrf
                                @method('PUT')
                                <div style="display: flex; border: 1px solid var(--gold-border); margin-bottom: 10px;">
                                    <button type="button" onclick="let i = this.nextElementSibling; i.value = Math.max(1, parseInt(i.value) - 1); i.form.submit();" 
                                            style="width: 35px; height: 38px; background: transparent; border: none; color: var(--text-primary); cursor: pointer;">−</button>
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" 
                                           style="width: 50px; background: transparent; border: none; color: var(--text-primary); text-align: center; outline: none; font-weight: 600;">
                                    <button type="button" onclick="let i = this.previousElementSibling; i.value = parseInt(i.value) + 1; i.form.submit();" 
                                            style="width: 35px; height: 38px; background: transparent; border: none; color: var(--text-primary); cursor: pointer;">+</button>
                                </div>
                            </form>
                            
                            <div style="color: var(--text-muted); font-size: 0.78rem;">
                                Rs. {{ number_format($item->artwork->price) }} × {{ $item->quantity }} =
                                <span style="color: var(--gold); font-weight: 700;">Rs. {{ number_format($item->artwork->price * $item->quantity) }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    
                    <!-- Continue Shopping -->
                    <div style="margin-top: 25px;">
                        <a href="{{ route('shop.index') }}" style="color: var(--gold); font-size: 0.85rem; text-decoration: none;">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- ORDER SUMMARY -->
            <div class="col-lg-4">
                <div style="background: var(--bg-card); border: 1px solid var(--gold-border); padding: 30px; position: sticky; top: 100px;">
                    
                    <h5 style="font-family: var(--font-display); color: var(--gold); font-size: 1.3rem; margin-bottom: 25px; letter-spacing: 0.1em;">
                        <i class="fas fa-receipt"></i> ORDER SUMMARY
                    </h5>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; color: var(--text-secondary);">
                        <span>Subtotal</span>
                        <span>Rs. {{ number_format($cart->total) }}</span>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; color: var(--text-secondary);">
                        <span>Shipping</span>
                        <span style="color: #4ade80;">Free</span>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px; color: var(--text-secondary);">
                        <span>Tax</span>
                        <span>Included</span>
                    </div>
                    
                    <hr style="border-color: var(--gold-border); margin: 20px 0;">
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 30px; align-items: center;">
                        <span style="color: var(--text-primary); font-weight: 600; font-size: 1.1rem;">TOTAL</span>
                        <span style="font-family: var(--font-display); font-size: 1.8rem; color: var(--gold); font-style: italic; font-weight: 500;">
                            Rs. {{ number_format($cart->total) }}
                        </span>
                    </div>
                    
                    <a href="{{ route('checkout.index') }}" class="btn-gold" style="width: 100%; padding: 18px; display: flex; justify-content: center; align-items: center; gap: 10px; text-decoration: none;">
                        PROCEED TO CHECKOUT <i class="fas fa-arrow-right"></i>
                    </a>
                    
                    <div style="margin-top: 25px; padding-top: 25px; border-top: 1px solid var(--gold-border);">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px; color: var(--text-muted); font-size: 0.8rem;">
                            <i class="fas fa-shield-alt" style="color: var(--gold);"></i>
                            Secure Checkout
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px; color: var(--text-muted); font-size: 0.8rem;">
                            <i class="fas fa-truck" style="color: var(--gold);"></i>
                            Fast Delivery
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px; color: var(--text-muted); font-size: 0.8rem;">
                            <i class="fas fa-hand-holding-heart" style="color: var(--gold);"></i>
                            100% Handmade
                        </div>
                    </div>
                    
                    <div style="margin-top: 25px; padding: 15px; background: var(--bg-secondary); border-left: 3px solid var(--gold);">
                        <p style="color: var(--text-muted); font-size: 0.75rem; margin: 0; line-height: 1.6;">
                            <i class="fas fa-info-circle" style="color: var(--gold);"></i>
                            Since all pieces are handmade, production takes 5-15 days. We'll notify you once shipped.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        @else
        
        <!-- Empty Cart -->
        <div class="text-center py-5">
            <div style="font-size: 6rem; color: var(--gold); opacity: 0.2; margin-bottom: 30px;">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <h2 style="font-family: var(--font-display); font-size: 2.5rem; color: var(--text-primary); margin-bottom: 15px;">
                Your Cart is <span class="gold-italic">Empty</span>
            </h2>
            <p style="color: var(--text-muted); margin-bottom: 40px; font-size: 1.05rem;">
                Looks like you haven't added any handmade calligraphy yet.
            </p>
            <a href="{{ route('shop.index') }}" class="btn-gold">
                EXPLORE COLLECTION <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
        @endif
    </div>
</section>

@endsection