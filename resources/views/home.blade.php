@extends('layouts.app')

@section('title', 'InkAura Studio — The Art of Calligraphy')

@section('content')

@push('styles')
<style>
.ia-maison {
    color: #141416;
    position: relative;
}
.ia-wrap { width: min(1340px, calc(100% - 48px)); margin: 0 auto; }

/* =====================================================
   1. WELCOME HERO SECTION — 3D ANIMATED HOME CALLIGRAPHY BACKDROP
===================================================== */
.ia-welcome-hero {
    position: relative;
    min-height: clamp(560px, calc(100vh - 76px), 740px);
    display: flex;
    align-items: center;
    padding: 48px 0 64px;
    overflow: hidden;
    perspective: 1400px;
    background:
        radial-gradient(62% 85% at 74% 48%, rgba(11, 56, 42, 0.42) 0%, rgba(7, 15, 13, 0.25) 55%, transparent 100%),
        linear-gradient(135deg, #050706 0%, #09130F 52%, #060808 100%);
    color: #FBF7EE;
}

/* 3D Animated Calligraphy Background Stage (Cycles Home Calligraphy Pictures in Slow 3D Motion) */
.ia-welcome-art-layer {
    position: absolute;
    inset: -3%;
    z-index: 1;
    overflow: hidden;
    pointer-events: none;
    transform-style: preserve-3d;
    transition: transform 0.35s ease-out;
    will-change: transform;
}
.ia-welcome-art-3d-rig {
    position: relative;
    width: 100%;
    height: 100%;
    transform-style: preserve-3d;
    animation: iaHero3DOrbit 24s ease-in-out infinite alternate;
}
@keyframes iaHero3DOrbit {
    0%   { transform: scale(1.03) rotateY(-2.4deg) rotateX(1.2deg) translate3d(0, 0, 0); }
    50%  { transform: scale(1.08) rotateY(1.8deg) rotateX(-1.0deg) translate3d(-1%, -0.5%, 24px); }
    100% { transform: scale(1.04) rotateY(2.6deg) rotateX(0.8deg) translate3d(0.8%, 0.5%, 10px); }
}
.ia-bg-3d-slide {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center center;
    opacity: 0;
    transform: scale(1.02);
    transition: opacity 2.2s ease-in-out, transform 18s ease-out;
    filter: contrast(1.06) saturate(1.08);
    display: block;
}
.ia-bg-3d-slide.active {
    opacity: 0.94;
    transform: scale(1.09);
}

/* Soft Obsidian-Emerald Left Readability Veil (Keeps Left Text Crisp & Right Artwork Luminous) */
.ia-marble-veil {
    position: absolute;
    inset: 0;
    z-index: 2;
    pointer-events: none;
    background:
        linear-gradient(90deg, rgba(5, 8, 7, 0.93) 0%, rgba(6, 13, 10, 0.80) 36%, rgba(6, 13, 10, 0.32) 60%, rgba(6, 13, 10, 0.08) 100%),
        linear-gradient(180deg, rgba(5, 8, 7, 0.30) 0%, rgba(5, 8, 7, 0) 28%, rgba(5, 8, 7, 0.48) 100%);
}

/* Gentle Gold Light Shimmer Sweep (never dims Arabic text) */
.ia-gold-shimmer-sweep {
    position: absolute;
    inset: 0;
    z-index: 2;
    pointer-events: none;
    background: linear-gradient(
        112deg,
        rgba(255, 232, 165, 0) 32%,
        rgba(255, 232, 165, 0.08) 48%,
        rgba(245, 200, 102, 0.14) 50%,
        rgba(255, 232, 165, 0.07) 52%,
        rgba(255, 232, 165, 0) 68%
    );
    transform: translateX(-110%);
    animation: iaGoldShimmer 9s ease-in-out infinite;
}
@keyframes iaGoldShimmer {
    0% { transform: translateX(-110%); }
    55%, 100% { transform: translateX(120%); }
}

.ia-welcome-grid {
    position: relative;
    z-index: 4;
    display: grid;
    grid-template-columns: minmax(300px, 445px) 1fr;
    gap: 16px;
    align-items: center;
}

/* Boxed "The Art of Calligraphy" Badge with Subtle Inner Border Lines */
.ia-boxed-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 8px 18px;
    margin-bottom: 18px;
    background: rgba(8, 17, 13, 0.78);
    border: 1px solid rgba(226, 186, 102, 0.58);
    box-shadow:
        inset 0 0 0 3px rgba(6, 12, 10, 0.85),
        inset 0 0 0 4px rgba(226, 186, 102, 0.24),
        0 8px 24px rgba(0, 0, 0, 0.35);
    border-radius: 4px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: #F2D794;
}

.ia-luxe-title {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: clamp(44px, 5.2vw, 72px);
    font-weight: 600;
    line-height: 0.98;
    color: #FFFFFF;
    margin-bottom: 16px;
    letter-spacing: -0.015em;
    text-shadow: 0 6px 26px rgba(0, 0, 0, 0.55);
}
.ia-luxe-title span {
    display: block;
    background: linear-gradient(125deg, #FFF5D6 0%, #E7BE67 52%, #C9963B 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}
.ia-luxe-desc {
    font-size: 15px;
    line-height: 1.78;
    color: rgba(240, 236, 228, 0.88);
    max-width: 455px;
    margin-bottom: 26px;
}
.ia-luxe-cta-row {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    align-items: center;
    margin-bottom: 28px;
}
.ia-btn-gold-pill {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 13px 26px;
    border-radius: 999px;
    background: linear-gradient(135deg, #F8E2A5 0%, #D9A74A 52%, #B9832B 100%);
    color: #14110B;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 10px 26px rgba(217, 167, 74, 0.34);
    transition: transform .25s ease, box-shadow .25s ease;
}
.ia-btn-gold-pill:hover { transform: translateY(-2px); box-shadow: 0 14px 34px rgba(217, 167, 74, 0.52); color: #14110B; }
.ia-btn-emerald-pill {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 13px 24px;
    border-radius: 999px;
    background: rgba(9, 28, 21, 0.85);
    border: 1px solid rgba(226, 186, 102, 0.52);
    color: #F7EFDD;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    backdrop-filter: blur(8px);
    transition: all .25s ease;
}
.ia-btn-emerald-pill:hover { background: rgba(226, 186, 102, 0.16); border-color: #F4D890; color: #FFFFFF; }

.ia-hero-trust-inline {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 18px;
    padding-top: 6px;
}
.ia-hti-item {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #EAE4D7;
    font-size: 12px;
    line-height: 1.25;
}
.ia-hti-item + .ia-hti-item {
    padding-left: 18px;
    border-left: 1px solid rgba(226, 186, 102, 0.28);
}
.ia-hti-item i { font-size: 16px; color: #E7BE67; }
.ia-hti-item strong { display: block; font-weight: 600; color: #FFFFFF; }
.ia-hti-item span { display: block; font-size: 11px; color: rgba(235, 228, 214, 0.72); }

/* RIGHT HERO UNIFIED BLENDED SACRED ARTWORK (SPREAD ACROSS ENTIRE RIGHT HALF, NO CAPTIONS) */
.ia-hero-orb-stage {
    position: relative;
    min-height: 460px;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    perspective: 1200px;
    pointer-events: none;
}
.ia-unified-artwork-wrap {
    width: 100%;
    max-width: 790px;
    margin-right: -24px;
    aspect-ratio: 1300 / 800;
    position: relative;
    will-change: transform, opacity;
    animation: iaUnifiedOrbFloat 12s ease-in-out infinite alternate;
    filter: drop-shadow(0 20px 44px rgba(0, 0, 0, 0.45));
}
.ia-unified-artwork-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
@keyframes iaUnifiedOrbFloat {
    0%   { transform: translate3d(0, 0, 12px) scale(0.99); }
    50%  { transform: translate3d(-6px, -10px, 32px) scale(1.02); }
    100% { transform: translate3d(6px, 6px, 18px) scale(1); }
}

/* BOTTOM STUDIO CONTACT SECTION (DARK LUXURY + ZERO DEAD SPACE) */
.ia-contact-band {
    padding: 48px 0 44px;
    background: linear-gradient(180deg, rgba(8, 17, 13, 0.86) 0%, rgba(6, 10, 8, 0.94) 100%);
    backdrop-filter: blur(12px);
    border-top: 1px solid rgba(229, 185, 92, 0.22);
    margin-bottom: 0;
}
.ia-contact-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-top: 26px;
}
.ia-contact-card {
    background: rgba(11, 22, 18, 0.90);
    border: 1px solid rgba(229, 185, 92, 0.34);
    border-radius: 14px;
    padding: 22px 20px;
    box-shadow: 0 14px 32px rgba(0, 0, 0, 0.42);
    transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
    text-decoration: none;
    color: #F7F1E3;
    display: block;
}
.ia-contact-card:hover {
    transform: translateY(-4px);
    border-color: #F6CF6B;
    box-shadow: 0 20px 40px rgba(217, 155, 38, 0.22);
}
.ia-contact-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0D5E46 0%, #B88322 100%);
    border: 1px solid rgba(244, 206, 106, 0.48);
    color: #FFFFFF;
    display: grid;
    place-items: center;
    font-size: 16px;
    margin-bottom: 12px;
}
.ia-contact-lbl {
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: #E5B95C;
    margin-bottom: 4px;
}
.ia-contact-val {
    font-size: 14.5px;
    font-weight: 600;
    color: #FFFFFF;
    word-break: break-word;
}

/* Smooth Scroll-Reveal Utility */
.ia-reveal {
    opacity: 0;
    transform: translateY(28px);
    transition: opacity 0.85s cubic-bezier(0.22, 1, 0.36, 1), transform 0.85s cubic-bezier(0.22, 1, 0.36, 1);
}
.ia-reveal.is-visible {
    opacity: 1;
    transform: translateY(0);
}

/* =====================================================
   3. PRESERVED MODULES STRIP (DARK LUXURY + SLIDE ANIMATION)
===================================================== */
.ia-modules-band {
    padding: 54px 0 38px;
    background: linear-gradient(180deg, rgba(7, 13, 10, 0.88) 0%, rgba(9, 18, 14, 0.84) 100%);
    backdrop-filter: blur(12px);
    border-top: 1px solid rgba(229, 185, 92, 0.22);
    overflow: hidden;
}
.ia-modules-heading {
    text-align: center;
    margin-bottom: 24px;
}
.ia-modules-heading h2 {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: clamp(30px, 3.6vw, 42px);
    font-weight: 600;
    color: #FFFFFF;
    margin-bottom: 4px;
}
.ia-modules-heading h2 em { font-style: italic; color: #E5B95C; }
.ia-modules-heading p { font-size: 13.5px; color: #C9C1B0; margin: 0; }

.ia-modules-marquee {
    width: 100%;
    overflow: hidden;
    padding: 8px 0 14px;
}
.ia-modules-track {
    display: flex;
    gap: 20px;
    width: max-content;
    animation: iaSlideModules 42s linear infinite;
}
.ia-modules-marquee:hover .ia-modules-track { animation-play-state: paused; }
@keyframes iaSlideModules {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
.ia-hmodule-card {
    flex: 0 0 368px;
    display: grid;
    grid-template-columns: 150px 1fr;
    gap: 14px;
    align-items: center;
    background: rgba(12, 22, 18, 0.92);
    border: 1px solid rgba(229, 185, 92, 0.34);
    border-radius: 16px;
    padding: 10px 14px 10px 10px;
    box-shadow: 0 16px 36px rgba(0, 0, 0, 0.48);
    text-decoration: none;
    color: #F8F4EA;
    transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
}
.ia-hmodule-card:hover {
    transform: translateY(-5px);
    border-color: #F6CF6B;
    box-shadow: 0 22px 48px rgba(217, 155, 38, 0.24);
}
.ia-hmodule-thumb {
    width: 150px;
    height: 136px;
    border-radius: 11px;
    overflow: hidden;
    background: #070B09;
    border: 1px solid rgba(229, 185, 92, 0.22);
}
.ia-hmodule-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .5s ease; }
.ia-hmodule-card:hover .ia-hmodule-thumb img { transform: scale(1.06); }
.ia-hmodule-body h4 {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: 20px;
    font-weight: 700;
    line-height: 1.1;
    color: #FFFFFF;
    margin: 0 0 6px;
}
.ia-hmodule-desc { font-size: 11.5px; line-height: 1.45; color: #CFC7B7; margin-bottom: 10px; }
.ia-hmodule-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 6px;
    border-top: 1px solid rgba(229, 185, 92, 0.18);
}
.ia-hmodule-cta { font-size: 12px; font-weight: 700; color: #F4CE6A; }
.ia-hmodule-arrow-circle {
    width: 26px; height: 26px; border-radius: 50%; background: linear-gradient(135deg, #0D5E46, #D4962A); color: #FFFFFF;
    display: grid; place-items: center; font-size: 11px; transition: transform .25s ease;
}
.ia-hmodule-card:hover .ia-hmodule-arrow-circle { transform: translateX(3px); }

/* =====================================================
   4. OUR EXCLUSIVE COLLECTIONS + TESTIMONIAL + LIVE AR (DARK LUXURY)
===================================================== */
.ia-ivory-showcase-band {
    padding: 40px 0 54px;
    background: rgba(8, 14, 11, 0.82);
    backdrop-filter: blur(10px);
}
.ia-collections-split {
    display: grid;
    grid-template-columns: 270px 1fr;
    gap: 28px;
    align-items: center;
}
.ia-col-heading h2 {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: clamp(32px, 3.2vw, 42px);
    font-weight: 600;
    line-height: 1.05;
    color: #FFFFFF;
    margin-bottom: 10px;
}
.ia-col-heading h2 em { display: block; font-style: italic; color: #E5B95C; }
.ia-col-heading p { font-size: 13.5px; color: #CFC7B7; margin-bottom: 20px; }
.ia-col-carousel-stage { position: relative; padding: 0 22px; }
.ia-col-cards-row { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 14px; }
.ia-col-square-card {
    display: block; border-radius: 12px; overflow: hidden; background: #14120F;
    border: 2px solid #D4AE5E; box-shadow: 0 14px 30px rgba(20, 18, 14, 0.14);
    aspect-ratio: 1 / 1; position: relative; transition: transform .3s ease, box-shadow .3s ease;
}
.ia-col-square-card:hover { transform: translateY(-5px) scale(1.02); box-shadow: 0 20px 38px rgba(180, 132, 46, 0.25); }
.ia-col-square-card img { width: 100%; height: 100%; object-fit: cover; display: block; }
.ia-col-card-cap {
    position: absolute; inset-inline: 0; bottom: 0; padding: 20px 10px 8px;
    background: linear-gradient(180deg, transparent, rgba(12, 10, 8, 0.88));
    color: #F6E6C2; font-size: 11px; font-weight: 600; text-align: center; opacity: 0; transition: opacity .25s ease;
}
.ia-col-square-card:hover .ia-col-card-cap { opacity: 1; }
.ia-col-arrow {
    position: absolute; top: 50%; transform: translateY(-50%); z-index: 4;
    width: 32px; height: 32px; border-radius: 50%; background: #1B1814; color: #F5DFAC;
    border: 1px solid rgba(212, 174, 94, 0.45); display: grid; place-items: center; cursor: pointer; font-size: 12px;
}
.ia-col-arrow:hover { background: #B4842E; color: #FFFFFF; }
.ia-col-arrow.prev { left: 4px; }
.ia-col-arrow.next { right: 4px; }
.ia-col-dots { display: flex; justify-content: center; gap: 6px; margin-top: 14px; }
.ia-col-dot { width: 8px; height: 8px; border-radius: 999px; border: 0; padding: 0; background: rgba(20, 20, 22, 0.18); cursor: pointer; transition: all .25s ease; }
.ia-col-dot.active { width: 22px; background: #B4842E; }

.ia-testimonial-strip-wrap { margin-top: 32px; display: flex; justify-content: flex-end; }
.ia-obsidian-testimonial-card {
    width: min(760px, 100%);
    background:
        radial-gradient(60% 100% at 15% 0%, rgba(212, 174, 94, 0.16) 0%, transparent 65%),
        linear-gradient(135deg, #121318 0%, #1C1812 100%);
    border: 1px solid rgba(212, 174, 94, 0.35);
    border-radius: 24px 12px 12px 24px;
    padding: 20px 28px;
    color: #F6F0E4;
    box-shadow: 0 22px 46px rgba(12, 11, 10, 0.22);
    display: grid;
    grid-template-columns: 1.25fr 1fr;
    gap: 22px;
    align-items: center;
}
.ia-quote-box { display: flex; align-items: center; gap: 14px; }
.ia-quote-avatar { width: 52px; height: 52px; border-radius: 50%; border: 2px solid #D4AE5E; overflow: hidden; flex-shrink: 0; }
.ia-quote-avatar img { width: 100%; height: 100%; object-fit: cover; }
.ia-quote-text-sm { font-family: 'Cormorant Garamond', Georgia, serif; font-style: italic; font-size: 17px; line-height: 1.3; color: #FAF3E3; margin-bottom: 3px; }
.ia-quote-author { font-size: 11px; color: #D4AE5E; }
.ia-kpi-row {
    display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px;
    border-left: 1px solid rgba(212, 174, 94, 0.28); padding-left: 18px; text-align: center;
}
.ia-kpi-num { font-family: 'Cormorant Garamond', Georgia, serif; font-size: 23px; font-weight: 700; color: #F5DC9B; line-height: 1.05; }
.ia-kpi-lbl { font-size: 10px; color: rgba(246, 240, 228, 0.72); line-height: 1.2; }

.ia-band { padding: 58px 0; background: rgba(7, 12, 10, 0.78); }
.ia-split-box {
    display: grid; grid-template-columns: 1fr 1fr; gap: 44px; align-items: center;
    background: rgba(11, 22, 18, 0.90); border: 1px solid rgba(229, 185, 92, 0.34);
    padding: 34px; border-radius: 16px; box-shadow: 0 24px 56px rgba(0, 0, 0, 0.52);
    color: #F8F4EA;
}
.ia-split-media { border-radius: 10px; overflow: hidden; aspect-ratio: 16/10; background: #070B09; }
.ia-split-media img { width: 100%; height: 100%; object-fit: cover; transition: transform .8s ease; }
.ia-split-box:hover .ia-split-media img { transform: scale(1.04); }

/* =====================================================
   RESPONSIVE & REDUCED MOTION ACCESSIBILITY
===================================================== */
@media (max-width: 1100px) {
    .ia-welcome-art-layer { width: 56%; }
    .ia-collections-split { grid-template-columns: 1fr; }
    .ia-col-heading { text-align: center; }
    .ia-col-cards-row { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}
@media (max-width: 991.98px) {
    .ia-welcome-hero { min-height: 520px; padding: 38px 0 46px; }
    .ia-welcome-grid { grid-template-columns: 1fr; text-align: center; gap: 20px; }
    .ia-luxe-desc { margin-left: auto; margin-right: auto; }
    .ia-luxe-cta-row, .ia-hero-trust-inline { justify-content: center; }
    .ia-marble-veil {
        background: linear-gradient(180deg, rgba(5, 8, 7, 0.82) 0%, rgba(6, 13, 10, 0.72) 100%);
    }
    .ia-hero-orb-stage {
        min-height: 290px;
        max-width: 500px;
        margin: 8px auto 0;
    }
    .ia-contact-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .ia-obsidian-testimonial-card { grid-template-columns: 1fr; text-align: center; border-radius: 18px; }
    .ia-quote-box { justify-content: center; }
    .ia-kpi-row { border-left: 0; border-top: 1px solid rgba(212, 174, 94, 0.25); padding-left: 0; padding-top: 14px; }
    .ia-split-box { grid-template-columns: 1fr; padding: 24px; }
}
@media (max-width: 576px) {
    .ia-hti-item + .ia-hti-item { border-left: 0; padding-left: 0; }
    .ia-hmodule-card { flex: 0 0 315px; grid-template-columns: 126px 1fr; }
    .ia-hmodule-thumb { width: 126px; height: 124px; }
    .ia-col-cards-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .ia-contact-grid { grid-template-columns: 1fr; }
}
@media (prefers-reduced-motion: reduce) {
    .ia-welcome-art-3d-rig,
    .ia-gold-shimmer-sweep,
    .ia-unified-artwork-wrap,
    .ia-modules-track {
        animation: none !important;
    }
    .ia-reveal {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
    }
}
</style>
@endpush

<div class="ia-maison">
    {{-- =====================================================
         SECTION 1: WELCOME HERO (3D ANIMATED HOME CALLIGRAPHY BACKDROP)
    ====================================================== --}}
    <section class="ia-welcome-hero" id="iaWelcomeHero">
        {{-- 3D Animated Slow-Motion Calligraphy Backgrounds from public/images/home/ --}}
        <div class="ia-welcome-art-layer" id="iaParallaxArt" aria-hidden="true">
            <div class="ia-welcome-art-3d-rig" id="iaHero3DRig">
                <img class="ia-bg-3d-slide active" src="/images/home/inkaura-bismillah-hero.png.jpeg" alt="Bismillah 3D Gold Calligraphy">
                <img class="ia-bg-3d-slide" src="/images/home/homepage.png" alt="Luminous Emerald Gold Calligraphy">
                <img class="ia-bg-3d-slide" src="/images/home/hero-scene-ai.jpg" alt="Sculpted Gold Calligraphy">
            </div>
        </div>

        <div class="ia-marble-veil" aria-hidden="true"></div>
        <div class="ia-gold-shimmer-sweep" aria-hidden="true"></div>

        <div class="ia-wrap">
            <div class="ia-welcome-grid">
                <div>
                    <div class="ia-boxed-eyebrow">The Art of Calligraphy</div>

                    <h1 class="ia-luxe-title">
                        Art Has No
                        <span>Boundaries.</span>
                    </h1>

                    <p class="ia-luxe-desc">
                        Discover the beauty of Arabic, Urdu and English calligraphy. Shop unique artwork, create your own design, and bring art to life.
                    </p>

                    <div class="ia-luxe-cta-row">
                        <a href="{{ route('shop.index') }}" class="ia-btn-gold-pill">
                            <i class="fa-solid fa-bag-shopping"></i> Explore Collection →
                        </a>
                        <a href="{{ route('ai.studio') }}" class="ia-btn-emerald-pill">
                            <i class="fa-solid fa-wand-magic-sparkles" style="color:#E7BE67;"></i> Try AI Studio
                        </a>
                    </div>

                    <div class="ia-hero-trust-inline">
                        <div class="ia-hti-item">
                            <i class="fa-regular fa-gem"></i>
                            <div><strong>Premium</strong><span>Quality</span></div>
                        </div>
                        <div class="ia-hti-item">
                            <i class="fa-solid fa-shield-halved"></i>
                            <div><strong>Secure</strong><span>Checkout</span></div>
                        </div>
                        <div class="ia-hti-item">
                            <i class="fa-solid fa-headset"></i>
                            <div><strong>24/7</strong><span>Support</span></div>
                        </div>
                    </div>
                </div>

                <div class="ia-hero-orb-stage" aria-hidden="true">
                    <div class="ia-unified-artwork-wrap">
                        <img src="/images/home/unified-calligraphy-orb.png?v=2" alt="Sacred Islamic Calligraphy Unified Artwork">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================
         SECTION 3: PRESERVED HOMEPAGE MODULES (ORIGINAL NAMES)
    ====================================================== --}}
    <section class="ia-modules-band ia-reveal">
        <div class="ia-wrap">
            <div class="ia-modules-heading">
                <h2>Our Exclusive <em>Modules</em></h2>
                <p>Explore. Experience. Create.</p>
            </div>
        </div>

        @php
            $modules = [
                [
                    'name' => 'Calligraphy Collection',
                    'desc' => 'Handcrafted masterpieces with unmatched elegance.',
                    'cta'  => 'Shop Now',
                    'img'  => '/images/home/module-collection.jpg',
                    'url'  => route('shop.index'),
                ],
                [
                    'name' => 'AI Aura Studio',
                    'desc' => 'Turn your words into stunning calligraphy designs.',
                    'cta'  => 'Create Now',
                    'img'  => '/images/home/module-ai-studio.jpg',
                    'url'  => route('ai.studio'),
                ],
                [
                    'name' => 'Live AR Wall Camera',
                    'desc' => 'See your art come to life in your own space.',
                    'cta'  => 'Try AR',
                    'img'  => '/images/home/module-ar-wall.jpg',
                    'url'  => route('ar.preview'),
                ],
                [
                    'name' => 'Owner Calligraphy Studio',
                    'desc' => 'Publish your handmade art & fulfill AI Aura orders.',
                    'cta'  => 'Open Studio',
                    'img'  => '/images/home/module-owner-studio.jpg',
                    'url'  => auth()->check() && auth()->user()->role === 'owner_artist' ? route('owner.dashboard') : route('login'),
                ],
            ];
        @endphp

        <div class="ia-modules-marquee">
            <div class="ia-modules-track">
                @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                    @foreach($modules as $mod)
                        <a href="{{ $mod['url'] }}" class="ia-hmodule-card">
                            <div class="ia-hmodule-thumb">
                                <img src="{{ $mod['img'] }}" alt="{{ $mod['name'] }}" loading="lazy">
                            </div>
                            <div class="ia-hmodule-body">
                                <h4>{{ $mod['name'] }}</h4>
                                <div class="ia-hmodule-desc">{{ $mod['desc'] }}</div>
                                <div class="ia-hmodule-foot">
                                    <span class="ia-hmodule-cta">{{ $mod['cta'] }} →</span>
                                    <span class="ia-hmodule-arrow-circle"><i class="fa-solid fa-arrow-right"></i></span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                @endfor
            </div>
        </div>
    </section>

    {{-- =====================================================
         SECTION 4: OUR EXCLUSIVE COLLECTIONS + TESTIMONIAL STRIP
    ====================================================== --}}
    <section class="ia-ivory-showcase-band ia-reveal">
        <div class="ia-wrap">
            @php
                $dbItems = ($featuredArtworks->count() ? $featuredArtworks : $recentArtworks)->take(8);
                $fallbackCards = [
                    ['title' => 'Ayat-ul-Kursi Masterpiece', 'img' => '/images/home/gallery-art-1.jpg', 'url' => route('shop.index')],
                    ['title' => 'Bismillah Gold Filigree', 'img' => '/images/home/inkaura-bismillah-hero.png.jpeg', 'url' => route('shop.index')],
                    ['title' => 'Carved Arabesque Canvas', 'img' => '/images/home/gallery-art-3.jpg', 'url' => route('shop.index')],
                    ['title' => 'Gold Sculpted Calligraphy', 'img' => '/images/home/gallery-art-4.jpg', 'url' => route('shop.index')],
                    ['title' => 'Illuminated Emerald Gold', 'img' => '/images/home/homepage.png', 'url' => route('shop.index')],
                ];
                $carouselPool = [];
                foreach ($dbItems as $a) {
                    $carouselPool[] = [
                        'title' => Str::limit($a->title, 26),
                        'img'   => asset('storage/' . $a->image_url),
                        'url'   => route('product.show', $a->id),
                    ];
                }
                while (count($carouselPool) < 5) {
                    $carouselPool[] = $fallbackCards[count($carouselPool) % count($fallbackCards)];
                }
            @endphp

            <div class="ia-collections-split">
                <div class="ia-col-heading">
                    <h2>Our Exclusive <em>Collections</em></h2>
                    <p>A perfect blend of tradition and modern art.</p>
                    <a href="{{ route('shop.index') }}" class="ia-btn-gold-pill">
                        View All Collections →
                    </a>
                </div>

                <div class="ia-col-carousel-stage">
                    <button type="button" class="ia-col-arrow prev" id="iaColPrevBtn" aria-label="Previous Collection"><i class="fa-solid fa-chevron-left"></i></button>
                    <button type="button" class="ia-col-arrow next" id="iaColNextBtn" aria-label="Next Collection"><i class="fa-solid fa-chevron-right"></i></button>

                    <div class="ia-col-cards-row" id="iaColGrid">
                        @foreach(array_slice($carouselPool, 0, 5) as $card)
                            <a href="{{ $card['url'] }}" class="ia-col-square-card">
                                <img src="{{ $card['img'] }}" alt="{{ $card['title'] }}" onerror="this.src='{{ asset('images/home/gallery-art-1.jpg') }}';">
                                <div class="ia-col-card-cap">{{ $card['title'] }}</div>
                            </a>
                        @endforeach
                    </div>

                    <div class="ia-col-dots" id="iaColDots"></div>
                </div>
            </div>

            <div class="ia-testimonial-strip-wrap">
                <div class="ia-obsidian-testimonial-card">
                    <div class="ia-quote-box">
                        <div class="ia-quote-avatar">
                            <img src="{{ asset('images/logo.jpeg') }}" alt="InkAura Patron">
                        </div>
                        <div>
                            <div class="ia-quote-text-sm">“InkAura Studio turned my words into a masterpiece!”</div>
                            <div class="ia-quote-author">— A Happy Customer</div>
                        </div>
                    </div>
                    <div class="ia-kpi-row">
                        <div>
                            <div class="ia-kpi-num">50K+</div>
                            <div class="ia-kpi-lbl">Happy Customers</div>
                        </div>
                        <div>
                            <div class="ia-kpi-num">2K+</div>
                            <div class="ia-kpi-lbl">Artworks</div>
                        </div>
                        <div>
                            <div class="ia-kpi-num">100+</div>
                            <div class="ia-kpi-lbl">Artists</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================
         SECTION 5: LIVE AR WALL SPLIT FEATURE
    ====================================================== --}}
    <section class="ia-band ia-reveal">
        <div class="ia-wrap">
            <div class="ia-split-box">
                <div class="ia-split-media">
                    <img src="{{ asset('images/live-ar-wall-showcase.jpg') }}" alt="Calligraphy in Living Room">
                </div>
                <div>
                    <div class="section-eyebrow">Augmented Reality</div>
                    <h2 class="section-title" style="font-size:clamp(30px,3.5vw,44px);color:#FFFFFF;">Preview Art on Your <span class="gold-italic">Actual Wall</span></h2>
                    <p style="color:#D4CCBC;font-size:15px;line-height:1.8;margin-bottom:26px;">
                        Open your camera anywhere in your home or office. InkAura automatically detects wall lighting, angle, and distance so your calligraphy fits naturally before ordering.
                    </p>
                    <a href="{{ route('ar.preview') }}" class="btn-gold"><i class="fa-solid fa-camera"></i> Open Live AR Camera</a>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================
         SECTION 6: STUDIO CONTACT DETAILS (AS ORIGINALLY PROVIDED)
    ====================================================== --}}
    <section class="ia-contact-band ia-reveal">
        <div class="ia-wrap">
            <div class="d-flex justify-content-between align-items-end flex-wrap gap-3">
                <div>
                    <div class="section-eyebrow">Get In Touch</div>
                    <h2 class="section-title mb-0" style="font-size:clamp(30px,3.4vw,42px);">Studio <span class="gold-italic">Contact Details</span></h2>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="https://wa.me/923156246607" target="_blank" class="ia-btn-gold-pill">
                        <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                    </a>
                    <a href="{{ route('pages.contact') }}" class="btn-outline-gold">
                        Contact Form →
                    </a>
                </div>
            </div>

            <div class="ia-contact-grid">
                <div class="ia-contact-card">
                    <div class="ia-contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="ia-contact-lbl">Studio Address</div>
                    <div class="ia-contact-val">Dera Ghazi Khan, Punjab, Pakistan</div>
                </div>

                <a href="tel:03156246607" class="ia-contact-card">
                    <div class="ia-contact-icon"><i class="fas fa-phone"></i></div>
                    <div class="ia-contact-lbl">Phone &amp; WhatsApp</div>
                    <div class="ia-contact-val">0315-6246607</div>
                </a>

                <a href="mailto:romfarcalliart@gmail.com" class="ia-contact-card">
                    <div class="ia-contact-icon"><i class="fas fa-envelope"></i></div>
                    <div class="ia-contact-lbl">Email Address</div>
                    <div class="ia-contact-val">romfarcalliart@gmail.com</div>
                </a>

                <div class="ia-contact-card">
                    <div class="ia-contact-icon"><i class="fas fa-clock"></i></div>
                    <div class="ia-contact-lbl">Studio Hours</div>
                    <div class="ia-contact-val">Mon-Sat, 10 AM - 7 PM</div>
                </div>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Slow-Motion 3D Crossfade Across Home Calligraphy Pictures
    const bgSlides = document.querySelectorAll('.ia-bg-3d-slide');
    let bgIndex = 0;
    if (bgSlides.length > 1) {
        setInterval(() => {
            bgSlides[bgIndex].classList.remove('active');
            bgIndex = (bgIndex + 1) % bgSlides.length;
            bgSlides[bgIndex].classList.add('active');
        }, 6200);
    }

    // 2. Subtle 3D Mouse Tilt + Scroll Parallax on Welcome Calligraphy Stage
    const parallaxLayer = document.getElementById('iaParallaxArt');
    const welcomeHero = document.getElementById('iaWelcomeHero');
    if (parallaxLayer && welcomeHero && !prefersReduced) {
        let ticking = false;
        let tiltX = 0, tiltY = 0, scrollY = 0;
        function updateHero3D() {
            parallaxLayer.style.transform = `translate3d(0, ${scrollY}px, 0) rotateY(${tiltX}deg) rotateX(${tiltY}deg)`;
        }
        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(() => {
                    const rect = welcomeHero.getBoundingClientRect();
                    if (rect.bottom > 0 && rect.top < window.innerHeight) {
                        scrollY = Math.max(-22, Math.min(22, window.scrollY * 0.05));
                        updateHero3D();
                    }
                    ticking = false;
                });
                ticking = true;
            }
        }, { passive: true });
        welcomeHero.addEventListener('mousemove', (e) => {
            if (window.innerWidth < 992) return;
            const rect = welcomeHero.getBoundingClientRect();
            const nx = (e.clientX - rect.left) / rect.width - 0.5;
            const ny = (e.clientY - rect.top) / rect.height - 0.5;
            tiltX = nx * 4.5;
            tiltY = -ny * 3.5;
            updateHero3D();
        });
        welcomeHero.addEventListener('mouseleave', () => {
            tiltX = 0; tiltY = 0;
            updateHero3D();
        });
    }

    // 3. Smooth Scroll-Reveal Animations Across Sections
    const revealEls = document.querySelectorAll('.ia-reveal');
    if ('IntersectionObserver' in window && !prefersReduced) {
        const io = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        revealEls.forEach((el) => io.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // 4. Preserved Exclusive Collections Carousel
    const pool = @json($carouselPool);
    const gridEl = document.getElementById('iaColGrid');
    const dotsEl = document.getElementById('iaColDots');
    const prevBtn = document.getElementById('iaColPrevBtn');
    const nextBtn = document.getElementById('iaColNextBtn');
    let offset = 0;

    function renderCollectionWindow(newOffset) {
        if (!gridEl || !pool.length) return;
        offset = ((newOffset % pool.length) + pool.length) % pool.length;
        const visibleCount = 5;
        let html = '';
        for (let i = 0; i < visibleCount; i++) {
            const item = pool[(offset + i) % pool.length];
            html += `<a href="${item.url}" class="ia-col-square-card">
                        <img src="${item.img}" alt="${item.title.replace(/"/g, '&quot;')}" onerror="this.src='{{ asset('images/home/gallery-art-1.jpg') }}';">
                        <div class="ia-col-card-cap">${item.title}</div>
                     </a>`;
        }
        gridEl.innerHTML = html;
        if (dotsEl) {
            dotsEl.querySelectorAll('.ia-col-dot').forEach((d, i) => d.classList.toggle('active', i === (offset % Math.min(pool.length, 4))));
        }
    }

    if (dotsEl) {
        for (let i = 0; i < Math.min(pool.length, 4); i++) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'ia-col-dot' + (i === 0 ? ' active' : '');
            btn.addEventListener('click', () => renderCollectionWindow(i));
            dotsEl.appendChild(btn);
        }
    }
    if (prevBtn) prevBtn.addEventListener('click', () => renderCollectionWindow(offset - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => renderCollectionWindow(offset + 1));
});
</script>
@endpush

@endsection
