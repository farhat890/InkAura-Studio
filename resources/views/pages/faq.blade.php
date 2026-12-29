@extends('layouts.app')

@section('title', 'FAQ - InkAura Studio')

@section('content')
<section class="ia-page-hero-band">
    <div class="container text-center">
        <div class="section-eyebrow">✦ HELP CENTER ✦</div>
        <h1 class="section-title">Frequently Asked <span class="gold-italic">Questions</span></h1>
        <p class="section-subtitle mx-auto">Everything you need to know about handmade calligraphy, AI Aura, and Live AR Wall Preview.</p>
    </div>
</section>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="accordion" id="faqAccordion">
                @foreach([
                    ['q' => 'How do I place a custom calligraphy order?', 'a' => 'Browse our Collection or open AI Aura Studio to generate your custom Arabic, Urdu, or English design. Click Order as Handmade Art to submit it directly to our Owner Artist.'],
                    ['q' => 'How does the Live AR Wall Preview work?', 'a' => 'Open Live AR Wall, choose an artwork, and tap Open Live AR Camera. Point your camera at any wall — InkAura automatically fits the calligraphy with wall perspective and natural lighting.'],
                    ['q' => 'How long does handmade delivery take?', 'a' => 'Production takes 5–15 days depending on artwork size and detailing. Delivery within Pakistan takes 3–5 business days.'],
                    ['q' => 'Can I register as an artist and sell my calligraphy?', 'a' => 'Yes! Visit Become an Artist, submit your details and bio, and once verified by Admin you can list and sell your calligraphy pieces in your Artist Dashboard.'],
                ] as $i => $faq)
                    <div class="accordion-item mb-3" style="background:rgba(9,17,14,0.90);backdrop-filter:blur(14px);border:1px solid var(--gold-border);border-radius:14px;overflow:hidden;box-shadow:var(--card-shadow);">
                        <h2 class="accordion-header">
                            <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}"
                                    style="background:rgba(13,26,21,0.94);color:#F4CE6A;font-weight:700;">
                                {{ $faq['q'] }}
                            </button>
                        </h2>
                        <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="color:#E2DACB;background:rgba(7,12,10,0.86);">{{ $faq['a'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
