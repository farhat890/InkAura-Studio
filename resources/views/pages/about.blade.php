@extends('layouts.app')

@section('title', 'About Us - InkAura Studio')

@section('content')
<section class="ia-page-hero-band">
    <div class="container text-center">
        <div class="section-eyebrow">✦ OUR STORY ✦</div>
        <h1 class="section-title">About <span class="gold-italic">InkAura Studio</span></h1>
        <p class="section-subtitle mx-auto">Where Sacred Calligraphy Tradition Meets AI Aura &amp; Live AR</p>
    </div>
</section>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-9 mx-auto">
            <div style="background:rgba(9,17,14,0.90);backdrop-filter:blur(16px);border:1px solid var(--gold-border);padding:38px;border-radius:18px;box-shadow:var(--card-shadow);margin-bottom:28px;">
                <h3 style="color:#F4CE6A;margin-bottom:16px;font-weight:700;">Spirit of the Pen</h3>
                <p style="color:#E2DACB;line-height:1.85;">
                    InkAura Studio bridges centuries-old traditional handmade calligraphy with AI Aura customization and Live Camera AR Wall Preview. Every piece is crafted in Arabic, Urdu, and English using authentic Khat-e-Sulus, Nastaliq, and modern pointed-pen scripts.
                </p>
                <p style="color:#E2DACB;line-height:1.85;margin-bottom:0;">
                    Customers can commission bespoke pieces in our founder's signature handwriting style or explore independent calligraphers from around the world.
                </p>
            </div>

            <div class="row g-4">
                @foreach([
                    ['icon' => 'fa-hand-holding-heart', 'title' => '100% Handmade Art', 'desc' => 'Every piece is handcrafted by skilled calligraphers using archival inks, gold leaf, and fine canvas.'],
                    ['icon' => 'fa-wand-magic-sparkles', 'title' => 'AI Aura Studio', 'desc' => 'Design custom Ayat, names, or quotes in your favorite colors and preview them instantly.'],
                    ['icon' => 'fa-camera', 'title' => 'Live Camera AR Preview', 'desc' => 'Open your camera toward any room wall and see how the calligraphy fits before ordering.'],
                    ['icon' => 'fa-palette', 'title' => 'Master Calligraphers', 'desc' => 'A dedicated marketplace for both InkAura Owner Studio and independent artists.'],
                ] as $item)
                    <div class="col-md-6">
                        <div class="ia-3d-card p-4 rounded-4 h-100">
                            <div style="width:46px;height:46px;border-radius:12px;background:linear-gradient(135deg,#0D5E46,#B88322);border:1px solid var(--gold-border);display:grid;place-items:center;color:#FFFFFF;margin-bottom:14px;">
                                <i class="fas {{ $item['icon'] }}"></i>
                            </div>
                            <h4 style="color:#FFFFFF;font-weight:700;">{{ $item['title'] }}</h4>
                            <p style="color:#CFC7B7;margin:0;font-size:.92rem;">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
