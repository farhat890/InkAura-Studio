@extends('layouts.app')

@section('title', 'Contact Us - InkAura Studio')

@section('content')
<section class="ia-page-hero-band">
    <div class="container text-center">
        <div class="section-eyebrow">✦ GET IN TOUCH ✦</div>
        <h1 class="section-title">Contact <span class="gold-italic">InkAura Studio</span></h1>
        <p class="section-subtitle mx-auto">Questions about custom commissions, Live AR preview, or artist onboarding? We're here to help.</p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-6">
            <div style="background:rgba(9,17,14,0.90);backdrop-filter:blur(16px);border:1px solid var(--gold-border);padding:36px;border-radius:18px;box-shadow:var(--card-shadow);color:#F8F4EA;">
                <h3 style="color:#F4CE6A;margin-bottom:22px;font-weight:700;">Send us a Message</h3>
                <form onsubmit="event.preventDefault(); alert('Thank you! Your message has been received by InkAura Studio.'); this.reset();">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color:#E8DFCC;">Your Name</label>
                        <input type="text" class="form-control" required placeholder="Full name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color:#E8DFCC;">Email</label>
                        <input type="email" class="form-control" required placeholder="you@example.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color:#E8DFCC;">Subject</label>
                        <input type="text" class="form-control" required placeholder="Custom calligraphy / Order inquiry">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color:#E8DFCC;">Message</label>
                        <textarea class="form-control" rows="4" required placeholder="Write your message..."></textarea>
                    </div>
                    <button type="submit" class="btn-gold w-100">Send Message</button>
                </form>
            </div>
        </div>

        <div class="col-lg-6 d-flex flex-column gap-4">
            <div style="background:rgba(9,17,14,0.90);backdrop-filter:blur(16px);border:1px solid var(--gold-border);padding:36px;border-radius:18px;box-shadow:var(--card-shadow);color:#F8F4EA;">
                <h3 style="color:#F4CE6A;margin-bottom:20px;font-weight:700;">Studio Details</h3>
                <p style="color:#E2DACB;"><strong style="color:#FFFFFF;"><i class="fas fa-envelope me-2 text-warning"></i>Email:</strong> romfarcalliart@gmail.com</p>
                <p style="color:#E2DACB;"><strong style="color:#FFFFFF;"><i class="fas fa-phone me-2 text-warning"></i>Phone:</strong> 0315-6246607</p>
                <p style="color:#E2DACB;"><strong style="color:#FFFFFF;"><i class="fas fa-map-marker-alt me-2 text-warning"></i>Studio:</strong> Dera Ghazi Khan, Punjab, Pakistan</p>
                <p style="color:#E2DACB;margin:0;"><strong style="color:#FFFFFF;"><i class="fas fa-clock me-2 text-warning"></i>Hours:</strong> Mon-Sat, 10 AM - 7 PM</p>
            </div>

            <div style="background:rgba(9,17,14,0.90);backdrop-filter:blur(16px);border:1px solid var(--gold-border);padding:36px;border-radius:18px;box-shadow:var(--card-shadow);color:#F8F4EA;">
                <h3 style="color:#F4CE6A;margin-bottom:18px;font-weight:700;">Connect With Us</h3>
                <div class="d-flex align-items-center gap-3">
                    <a href="https://wa.me/923156246607" target="_blank" class="btn-gold" style="padding:12px 24px;">
                        <i class="fab fa-whatsapp fs-5"></i> Chat on WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
