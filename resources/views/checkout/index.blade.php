@extends('layouts.app')

@section('title', 'Checkout - InkAura Studio')

@section('content')
<section class="ia-page-hero-band">
    <div class="container text-center">
        <div class="section-eyebrow">✦ FINAL STEP ✦</div>
        <h1 class="section-title">Secure <span class="gold-italic">Checkout</span></h1>
        <p class="section-subtitle mx-auto">
            Select your Daraz-style payment method, view InkAura’s verified SadaPay / Wallet account details, and fill your payment info cleanly.
        </p>
    </div>
</section>

<section style="padding: 20px 0; border-bottom: 1px solid var(--gold-border); background: rgba(9, 17, 14, 0.72);">
    <div class="container">
        <div style="display:flex; justify-content:center; align-items:center; gap:15px; flex-wrap:wrap; font-size:13px;">
            <span style="color:#6EE7B7;">✓ 1. Bag</span>
            <span style="color:var(--gold);">────</span>
            <span style="color:#F6CF6B; font-weight:700;">2. Select Payment Method</span>
            <span style="color:var(--gold-border);">────</span>
            <span style="color:#CFC7B7;">3. Order Placed</span>
        </div>
    </div>
</section>

<section style="padding:50px 0 70px;">
    <div class="container">
        @if($errors->any())
            <div class="alert alert-danger mb-4" style="border-radius:12px;">
                <strong>Please complete the required details:</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('order.place') }}" id="checkoutForm">
            @csrf

            <div class="row g-4">
                <div class="col-lg-7">
                    <!-- 1. CONTACT INFORMATION -->
                    <div class="ia-checkout-card">
                        <h5 class="ia-checkout-heading">1. Contact &amp; Delivery Receiver</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="ia-field-label">Full Name *</label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="ia-field-label">Email Address *</label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="ia-field-label">Phone / WhatsApp Number *</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="0315-6246607" required class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="ia-field-label">City *</label>
                                <input type="text" name="city" value="{{ old('city', 'Dera Ghazi Khan') }}" required class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- 2. SHIPPING ADDRESS -->
                    <div class="ia-checkout-card">
                        <h5 class="ia-checkout-heading">2. Shipping Address</h5>
                        <div class="mb-3">
                            <label class="ia-field-label">Complete Delivery Address *</label>
                            <textarea name="shipping_address" rows="3" required class="form-control"
                                      placeholder="House #, Street, Sector / Colony, Landmark...">{{ old('shipping_address') }}</textarea>
                        </div>
                        <div>
                            <label class="ia-field-label">Order Notes (Optional)</label>
                            <textarea name="notes" rows="2" class="form-control"
                                      placeholder="Custom gift message or delivery instructions...">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <!-- 3. DARAZ-STYLE PAYMENT METHODS -->
                    <div class="ia-checkout-card">
                        <h5 class="ia-checkout-heading">3. Select Payment Method</h5>
                        <p style="color:#CFC7B7;font-size:13px;margin-bottom:16px;">Tap any option below to view instructions &amp; enter your payment details.</p>

                        <!-- ONLINE PAYMENT -->
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="online" {{ old('payment_method', 'online') === 'online' ? 'checked' : '' }} required onchange="showPaymentOptions()">
                            <i class="fas fa-wallet"></i>
                            <span>
                                <strong>Digital Wallets, Card &amp; Bank (Recommended)</strong>
                                <small>SadaPay (Farhat Shabeer · 03156246607), EasyPaisa, JazzCash, Debit/Credit Card, Bank / RAAST</small>
                            </span>
                        </label>

                        <div id="onlinePaymentOptions" style="display:block; margin-top:14px; margin-bottom:16px; padding:20px; background:rgba(7, 14, 11, 0.94); border:1px solid var(--gold-border); border-radius:14px;">
                            <div class="row g-2">
                                <div class="col-md-4 col-sm-6">
                                    <label class="payment-option payment-sub">
                                        <input type="radio" name="payment_provider" value="sadapay" {{ old('payment_provider', 'sadapay') === 'sadapay' ? 'checked' : '' }}>
                                        <i class="fas fa-bolt" style="color:#2dd4bf;"></i>
                                        <span><strong>SadaPay</strong><small>03156246607</small></span>
                                    </label>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label class="payment-option payment-sub">
                                        <input type="radio" name="payment_provider" value="easypaisa" {{ old('payment_provider') === 'easypaisa' ? 'checked' : '' }}>
                                        <i class="fas fa-mobile-screen-button" style="color:#4ade80;"></i>
                                        <span><strong>EasyPaisa</strong><small>Mobile Wallet</small></span>
                                    </label>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label class="payment-option payment-sub">
                                        <input type="radio" name="payment_provider" value="jazzcash" {{ old('payment_provider') === 'jazzcash' ? 'checked' : '' }}>
                                        <i class="fas fa-mobile-alt" style="color:#fbbf24;"></i>
                                        <span><strong>JazzCash</strong><small>Mobile Wallet</small></span>
                                    </label>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <label class="payment-option payment-sub">
                                        <input type="radio" name="payment_provider" value="card" {{ old('payment_provider') === 'card' ? 'checked' : '' }}>
                                        <i class="fas fa-credit-card" style="color:#60a5fa;"></i>
                                        <span><strong>Debit / Credit Card</strong><small>Visa · Mastercard</small></span>
                                    </label>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <label class="payment-option payment-sub">
                                        <input type="radio" name="payment_provider" value="bank" {{ old('payment_provider') === 'bank' ? 'checked' : '' }}>
                                        <i class="fas fa-university" style="color:#c084fc;"></i>
                                        <span><strong>Bank Transfer / RAAST</strong><small>Direct IBAN / RAAST</small></span>
                                    </label>
                                </div>
                            </div>

                            {{-- SADAPAY DARAZ-STYLE PANEL --}}
                            <div id="panel-sadapay" class="ia-provider-form" style="display:none;">
                                <div class="ia-method-banner">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div>
                                            <span class="badge bg-success mb-1">Verified Studio SadaPay</span><br>
                                            <strong>Account Title:</strong> <span style="color:#F6CF6B;">Farhat Shabeer</span> ·
                                            <strong>SadaPay No:</strong> <code id="sadapayNum" style="color:#6EE7B7;font-size:14px;">03156246607</code>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-warning" onclick="copyText('03156246607', this)">
                                            <i class="fas fa-copy me-1"></i> Copy Number
                                        </button>
                                    </div>
                                    <div class="mt-2 small" style="color:#D4CCBC;">
                                        <strong>Steps:</strong> 1) Open your SadaPay App -> Send Money -> Enter <code>03156246607</code> (Farhat Shabeer) -> Pay <strong>Rs. {{ number_format($cart->total) }}</strong> -> 2) Paste your Transaction ID below.
                                    </div>
                                </div>
                                <div class="row g-3 mt-2">
                                    <div class="col-md-6">
                                        <label class="ia-field-label">Your SadaPay Account Title *</label>
                                        <input type="text" name="sender_name" value="{{ old('sender_name') }}" class="form-control" placeholder="Sender Full Name">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="ia-field-label">Your SadaPay Mobile Number *</label>
                                        <input type="text" name="sender_account" value="{{ old('sender_account') }}" class="form-control" placeholder="03XX-XXXXXXX">
                                    </div>
                                    <div class="col-12">
                                        <label class="ia-field-label">SadaPay Transaction ID / Reference *</label>
                                        <input type="text" name="transaction_id" value="{{ old('transaction_id') }}" class="form-control" placeholder="e.g., SP-987654321">
                                    </div>
                                </div>
                            </div>

                            {{-- EASYPAISA PANEL --}}
                            <div id="panel-easypaisa" class="ia-provider-form" style="display:none;">
                                <div class="ia-method-banner">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div>
                                            <strong style="color:#4ade80;">EasyPaisa Studio Account:</strong> <code>03156246607</code> (Farhat Shabeer)
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-warning" onclick="copyText('03156246607', this)">
                                            <i class="fas fa-copy me-1"></i> Copy Number
                                        </button>
                                    </div>
                                    <div class="mt-1 small" style="color:#D4CCBC;">
                                        Transfer <strong>Rs. {{ number_format($cart->total) }}</strong> via EasyPaisa app (or RAAST to SadaPay 03156246607) and fill in your details below:
                                    </div>
                                </div>
                                <div class="row g-3 mt-2">
                                    <div class="col-md-6">
                                        <label class="ia-field-label">Your EasyPaisa Account Name *</label>
                                        <input type="text" name="sender_name" value="{{ old('sender_name') }}" class="form-control" placeholder="Sender Name">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="ia-field-label">Your EasyPaisa Mobile Number *</label>
                                        <input type="text" name="sender_account" value="{{ old('sender_account') }}" class="form-control" placeholder="03XX-XXXXXXX">
                                    </div>
                                    <div class="col-12">
                                        <label class="ia-field-label">EasyPaisa Transaction ID (TID) *</label>
                                        <input type="text" name="transaction_id" value="{{ old('transaction_id') }}" class="form-control" placeholder="e.g., EP-456789123">
                                    </div>
                                </div>
                            </div>

                            {{-- JAZZCASH PANEL --}}
                            <div id="panel-jazzcash" class="ia-provider-form" style="display:none;">
                                <div class="ia-method-banner">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div>
                                            <strong style="color:#F6CF6B;">JazzCash Studio / RAAST Transfer:</strong> <code>03156246607</code> (Farhat Shabeer)
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-warning" onclick="copyText('03156246607', this)">
                                            <i class="fas fa-copy me-1"></i> Copy Number
                                        </button>
                                    </div>
                                    <div class="mt-1 small" style="color:#D4CCBC;">
                                        Send <strong>Rs. {{ number_format($cart->total) }}</strong> via JazzCash / RAAST to <code>03156246607</code>, then enter your TID below:
                                    </div>
                                </div>
                                <div class="row g-3 mt-2">
                                    <div class="col-md-6">
                                        <label class="ia-field-label">Your JazzCash Account Name *</label>
                                        <input type="text" name="sender_name" value="{{ old('sender_name') }}" class="form-control" placeholder="Sender Name">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="ia-field-label">Your JazzCash Mobile Number *</label>
                                        <input type="text" name="sender_account" value="{{ old('sender_account') }}" class="form-control" placeholder="03XX-XXXXXXX">
                                    </div>
                                    <div class="col-12">
                                        <label class="ia-field-label">JazzCash Transaction ID (TID) *</label>
                                        <input type="text" name="transaction_id" value="{{ old('transaction_id') }}" class="form-control" placeholder="e.g., TID 012345678901">
                                    </div>
                                </div>
                            </div>

                            {{-- DEBIT / CREDIT CARD PANEL --}}
                            <div id="panel-card" class="ia-provider-form" style="display:none;">
                                <div class="ia-method-banner">
                                    <strong style="color:#93C5FD;">Visa / Mastercard Checkout (Daraz-Style Encrypted Form):</strong> Enter card details below. Full PAN &amp; CVV are masked before storage.
                                </div>
                                <div class="row g-3 mt-2">
                                    <div class="col-12">
                                        <label class="ia-field-label">Cardholder Name *</label>
                                        <input type="text" name="card_holder" value="{{ old('card_holder') }}" class="form-control" placeholder="Name printed on card">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="ia-field-label">Card Number *</label>
                                        <input type="text" name="card_number" value="{{ old('card_number') }}" maxlength="22" class="form-control" placeholder="4242 4242 4242 4242">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="ia-field-label">Expiry (MM/YY) *</label>
                                        <input type="text" name="card_expiry" value="{{ old('card_expiry') }}" maxlength="7" class="form-control" placeholder="08/28">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="ia-field-label">CVV *</label>
                                        <input type="password" name="card_cvv" maxlength="4" class="form-control" placeholder="***">
                                    </div>
                                </div>
                            </div>

                            {{-- BANK / RAAST TRANSFER PANEL --}}
                            <div id="panel-bank" class="ia-provider-form" style="display:none;">
                                <div class="ia-method-banner">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div>
                                            <strong style="color:#F6CF6B;">Studio RAAST / SadaPay Account:</strong><br>
                                            Account Title: <strong>Farhat Shabeer</strong> · RAAST ID / Mobile: <code>03156246607</code> (SadaPay)
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-warning" onclick="copyText('03156246607', this)">
                                            <i class="fas fa-copy me-1"></i> Copy RAAST
                                        </button>
                                    </div>
                                </div>
                                <div class="row g-3 mt-2">
                                    <div class="col-md-6">
                                        <label class="ia-field-label">Your Bank Name *</label>
                                        <input type="text" name="sender_bank" value="{{ old('sender_bank') }}" class="form-control" placeholder="e.g., SadaPay, Meezan, HBL, UBL">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="ia-field-label">Sender Account Title *</label>
                                        <input type="text" name="sender_name" value="{{ old('sender_name') }}" class="form-control" placeholder="Account Holder Name">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="ia-field-label">Sender IBAN / Account Number *</label>
                                        <input type="text" name="sender_account" value="{{ old('sender_account') }}" class="form-control" placeholder="PK00 XXXX XXXX XXXX">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="ia-field-label">Transfer Reference / Slip ID *</label>
                                        <input type="text" name="transaction_id" value="{{ old('transaction_id') }}" class="form-control" placeholder="STAN / Reference ID">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CASH ON DELIVERY -->
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="cod" {{ old('payment_method') === 'cod' ? 'checked' : '' }} onchange="showPaymentOptions()">
                            <i class="fas fa-money-bill-wave"></i>
                            <span>
                                <strong>Cash on Delivery (COD)</strong>
                                <small>Pay cash at doorstep anywhere in Pakistan (Free shipping).</small>
                            </span>
                        </label>

                        <div id="codDetailsPanel" class="ia-method-panel" style="display:none;">
                            <div class="ia-method-banner">
                                <i class="fas fa-truck me-2 text-warning"></i>
                                <strong>Cash on Delivery Instructions:</strong> Please keep exact cash ready (<strong>Rs. {{ number_format($cart->total) }}</strong>). Our courier calls before delivery.
                            </div>
                            <div class="mt-3">
                                <label class="ia-field-label">Receiver Alternate Phone (Optional)</label>
                                <input type="text" name="cod_phone" value="{{ old('cod_phone') }}" class="form-control" placeholder="e.g., 0315-6246607">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ORDER SUMMARY -->
                <div class="col-lg-5">
                    <div class="ia-checkout-card" style="position:sticky; top:96px;">
                        <h5 class="ia-checkout-heading"><i class="fas fa-receipt me-2"></i> Order Summary</h5>

                        <div style="max-height:330px; overflow-y:auto; margin-bottom:20px;">
                            @foreach($cart->items as $item)
                                <div style="display:flex; gap:15px; padding:14px 0; border-bottom:1px solid rgba(229,185,92,0.18);">
                                    <img src="{{ asset('storage/' . $item->artwork->image_url) }}"
                                         style="width:60px; height:75px; object-fit:cover; border-radius:8px; border:1px solid var(--gold-border);"
                                         onerror="this.src='{{ asset('images/Ayaatul Kursi.jpg') }}';">
                                    <div style="flex:1; min-width:0;">
                                        <strong style="color:#FFFFFF;">{{ Str::limit($item->artwork->title, 28) }}</strong>
                                        <div style="color:#CFC7B7; font-size:.82rem; margin-top:2px;">
                                            Rs. {{ number_format($item->artwork->price) }} × {{ $item->quantity }}
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-2 mt-2">
                                            <div style="display:inline-flex; align-items:center; border:1px solid rgba(229,185,92,0.4); border-radius:8px; overflow:hidden;">
                                                <button type="button" onclick="changeCheckoutQty({{ $item->id }}, {{ max(1, $item->quantity - 1) }})"
                                                        style="width:26px;height:26px;background:rgba(255,255,255,0.06);border:0;color:#F8F4EA;cursor:pointer;">−</button>
                                                <span style="padding:0 10px;font-size:12px;font-weight:700;color:#FFFFFF;">{{ $item->quantity }}</span>
                                                <button type="button" onclick="changeCheckoutQty({{ $item->id }}, {{ $item->quantity + 1 }})"
                                                        style="width:26px;height:26px;background:rgba(255,255,255,0.06);border:0;color:#F8F4EA;cursor:pointer;">+</button>
                                            </div>
                                            <strong style="color:#F6CF6B; font-size:.92rem;">
                                                Rs. {{ number_format($item->artwork->price * $item->quantity) }}
                                            </strong>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div style="display:flex; justify-content:space-between; margin-bottom:10px; color:#E2DACB;">
                            <span>Subtotal</span>
                            <span>Rs. {{ number_format($cart->total) }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; margin-bottom:10px; color:#E2DACB;">
                            <span>Delivery Fee</span>
                            <span style="color:#4ade80; font-weight:600;">Free</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; margin-bottom:10px; color:#E2DACB;">
                            <span>Tax</span>
                            <span>Included</span>
                        </div>

                        <hr style="border-color:rgba(229,185,92,0.28);">

                        <div style="display:flex; justify-content:space-between; align-items:center; margin:18px 0;">
                            <strong style="color:#FFFFFF;">TOTAL PAYABLE</strong>
                            <strong style="font-size:1.75rem; color:#F6CF6B; font-family:var(--font-display);">
                                Rs. {{ number_format($cart->total) }}
                            </strong>
                        </div>

                        <button type="submit" class="btn-gold w-100 py-3">
                            <i class="fas fa-lock"></i> PLACE ORDER NOW
                        </button>

                        <div style="margin-top:20px; color:#CFC7B7; font-size:.82rem;">
                            <p class="mb-1"><i class="fas fa-shield-alt me-1" style="color:var(--gold);"></i> Verified Studio Payout (SadaPay: 03156246607)</p>
                            <p class="mb-1"><i class="fas fa-undo me-1" style="color:var(--gold);"></i> 7-Day Quality Guarantee</p>
                            <p class="mb-0"><i class="fas fa-headset me-1" style="color:var(--gold);"></i> WhatsApp Helpdesk: 0315-6246607</p>
                        </div>

                        <div style="margin-top:18px; padding:14px; background:rgba(13,94,70,0.18); border-left:3px solid var(--gold); border-radius:6px;">
                            <small style="color:#E2DACB;">
                                Handmade Notice: Custom &amp; framed pieces ship in 5–15 days from Dera Ghazi Khan Studio.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <form id="checkoutQtyForm" method="POST" style="display:none;">
            @csrf
            @method('PUT')
            <input type="hidden" name="quantity" id="checkoutQtyValue" value="1">
        </form>
    </div>
</section>

<style>
.ia-checkout-card {
    background: rgba(9, 17, 14, 0.90);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(229, 185, 92, 0.34);
    border-radius: 18px;
    padding: 30px;
    margin-bottom: 24px;
    box-shadow: 0 22px 52px rgba(0, 0, 0, 0.50);
    color: #F8F4EA;
}
.ia-checkout-heading {
    color: #F6CF6B;
    font-family: var(--font-display);
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 18px;
}
.ia-field-label {
    color: #FCE9B2;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.9px;
    text-transform: uppercase;
    margin-bottom: 6px;
    display: block;
}
.payment-option {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px;
    border: 1px solid rgba(229, 185, 92, 0.34);
    border-radius: 12px;
    background: rgba(13, 25, 20, 0.88);
    margin-bottom: 10px;
    cursor: pointer;
    color: #F8F4EA;
    width: 100%;
    transition: border-color 0.2s ease, background 0.2s ease;
}
.payment-option:hover, .payment-option:has(input:checked) {
    border-color: #F6CF6B;
    background: rgba(13, 94, 70, 0.30);
}
.payment-sub { padding: 11px 12px; margin-bottom: 0; }
.payment-option i { color: #F6CF6B; font-size: 1.3rem; }
.payment-option small { display: block; color: #CFC7B7; margin-top: 2px; font-size: 11.5px; }
.payment-option input { accent-color: #E5B95C; }
.ia-method-panel, .ia-provider-form {
    margin-top: 14px;
    padding: 18px;
    background: rgba(12, 24, 19, 0.96);
    border: 1px solid rgba(229, 185, 92, 0.36);
    border-radius: 12px;
}
.ia-method-banner {
    padding: 12px 14px;
    border-radius: 10px;
    background: rgba(13, 94, 70, 0.25);
    border-left: 3px solid #F6CF6B;
    color: #F8F4EA;
    font-size: 13px;
    line-height: 1.6;
}
</style>

<script>
function changeCheckoutQty(itemId, newQty) {
    const form = document.getElementById('checkoutQtyForm');
    const qtyInput = document.getElementById('checkoutQtyValue');
    if (!form || !qtyInput) return;
    form.action = '/cart/update/' + itemId;
    qtyInput.value = Math.max(1, newQty);
    form.submit();
}

function copyText(text, btn) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text);
    }
    const oldHtml = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-check me-1"></i> Copied!';
    setTimeout(() => { btn.innerHTML = oldHtml; }, 1600);
}

function showPaymentOptions() {
    const selected = document.querySelector('input[name="payment_method"]:checked');
    const online = !selected || selected.value === 'online';

    const onlinePanel = document.getElementById('onlinePaymentOptions');
    const codPanel = document.getElementById('codDetailsPanel');

    onlinePanel.style.display = online ? 'block' : 'none';
    codPanel.style.display = online ? 'none' : 'block';

    codPanel.querySelectorAll('input').forEach(el => {
        el.disabled = online;
    });

    const providers = document.querySelectorAll('input[name="payment_provider"]');
    let hasChecked = false;
    providers.forEach(input => {
        input.required = online;
        if (!online) {
            input.checked = false;
        } else if (input.checked) {
            hasChecked = true;
        }
    });
    if (online && !hasChecked && providers[0]) {
        providers[0].checked = true;
    }

    toggleProviderPanel();
}

function toggleProviderPanel() {
    const selectedProvider = document.querySelector('input[name="payment_provider"]:checked');
    const activeName = selectedProvider ? selectedProvider.value : null;

    document.querySelectorAll('.ia-provider-form').forEach(panel => {
        const isMatch = activeName && panel.id === ('panel-' + activeName);
        panel.style.display = isMatch ? 'block' : 'none';
        panel.querySelectorAll('input, select, textarea').forEach(field => {
            field.disabled = !isMatch;
            field.required = isMatch;
        });
    });
}

document.querySelectorAll('input[name="payment_provider"]').forEach(input => {
    input.addEventListener('change', toggleProviderPanel);
});

document.addEventListener('DOMContentLoaded', function() {
    showPaymentOptions();
});
</script>
@endsection
