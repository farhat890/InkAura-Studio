@extends('layouts.app')

@section('title', 'Live AR Wall Preview | InkAura Studio')

@section('content')
@php
    $selectedArtworkUrl = $artworkImageUrl ?? asset('images/Ayaatul Kursi.jpg');
@endphp

<style>
    .ia-wall-page {
        padding: 34px 16px 65px;
        min-height: 88vh;
    }
    .ia-wall-wrap { max-width: 1220px; margin: 0 auto; }
    .ia-wall-heading { text-align: center; margin-bottom: 24px; }
    .ia-wall-heading .eyebrow { color: #F4CE6A; letter-spacing: 3px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
    .ia-wall-heading h1 { font-family: 'Cormorant Garamond', serif; font-size: clamp(32px, 4.5vw, 48px); font-weight: 600; color: #FFFFFF; margin: 8px 0; text-shadow: 0 4px 18px rgba(0,0,0,0.5); }
    .ia-wall-heading p { color: #D4CCBC; font-size: 14px; max-width: 650px; margin: 0 auto; }

    .ia-card-white {
        background: rgba(9, 18, 14, 0.90);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(229, 185, 92, 0.34);
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 22px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.48);
        color: #F8F4EA;
    }
    .ia-card-white h2 { font-family: 'Cormorant Garamond', serif; font-size: 26px; font-weight: 600; color: #FFFFFF; margin-bottom: 6px; }

    .ia-art-strip { display: flex; gap: 12px; overflow-x: auto; padding-bottom: 8px; margin-top: 12px; }
    .ia-art-chip {
        flex: 0 0 auto; display: flex; align-items: center; gap: 10px;
        padding: 8px 12px; border: 1px solid rgba(229, 185, 92, 0.32); border-radius: 10px;
        background: rgba(14, 26, 21, 0.92); cursor: pointer; transition: all .2s ease; color: #F8F4EA;
    }
    .ia-art-chip.active, .ia-art-chip:hover { border-color: #F6CF6B; background: rgba(15, 76, 56, 0.65); }
    .ia-art-chip img { width: 46px; height: 46px; object-fit: cover; border-radius: 6px; }

    .ia-btn-row { display: flex; flex-wrap: wrap; gap: 10px; margin: 14px 0; }
    .ia-ar-btn {
        border: 1px solid rgba(229, 185, 92, 0.55); background: rgba(14, 26, 21, 0.92); color: #F7E8C3;
        padding: 11px 20px; border-radius: 999px; font-size: 12px; font-weight: 700;
        letter-spacing: 0.08em; text-transform: uppercase; cursor: pointer; transition: all .25s ease;
    }
    .ia-ar-btn:hover, .ia-ar-btn.active { background: linear-gradient(135deg, #0D5E46, #D4962A); color: #FFFFFF; border-color: #F6CF6B; }
    .ia-ar-btn--gold { background: linear-gradient(135deg, #0D5E46 0%, #B88322 52%, #F6CF6B 100%); color: #FFFFFF; border-color: rgba(255,232,168,0.65); }
    .ia-ar-btn--gold:hover { background: linear-gradient(135deg, #F8D46B 0%, #DF9B26 52%, #0F6B4E 100%); border-color: #FFFFFF; color: #FFFFFF; }
    .ia-ar-btn:disabled { opacity: 0.45; cursor: not-allowed; }

    #liveARViewport {
        width: 100%; height: min(70vh, 650px); min-height: 360px;
        position: relative; overflow: hidden; border-radius: 14px;
        background: radial-gradient(circle at 50% 45%, rgba(16, 48, 36, 0.45), rgba(6, 10, 8, 0.96));
        border: 1px solid rgba(229, 185, 92, 0.38);
    }
    .ia-live-placeholder {
        position: absolute; inset: 0; display: grid; place-items: center; text-align: center; padding: 24px; color: #D4CCBC;
    }
    #liveARStatus {
        background: rgba(12, 24, 19, 0.92); border-left: 3px solid #E5B95C; padding: 10px 14px;
        border-radius: 6px; font-size: 13px; color: #F7F1E3; margin: 12px 0;
    }

    @media (max-width: 640px) {
        #liveARViewport { height: 58vh; min-height: 320px; }
    }
</style>

<div class="ia-wall-page">
    <div class="ia-wall-wrap">
        <header class="ia-wall-heading">
            <div class="eyebrow">InkAura Studio · Fully Automatic Live AR</div>
            <h1>Live AR Wall Preview</h1>
            <p>Just select a calligraphy piece and open your camera — AI automatically detects your wall, perspective angle, and ideal size for every wall.</p>
        </header>

        {{-- ARTWORK PICKER --}}
        <section class="ia-card-white">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-3">
                    <img id="activeArtworkPreview" src="{{ $selectedArtworkUrl }}" alt="Selected Artwork"
                         style="width:54px;height:54px;object-fit:cover;border-radius:6px;border:1px solid rgba(166,132,62,0.45);">
                    <div>
                        <div style="font-size:10px;color:#F4CE6A;font-weight:700;letter-spacing:1.5px;">SELECTED CALLIGRAPHY</div>
                        <strong id="selectedArtworkTitle" style="font-size:16px;color:#FFFFFF;">{{ $artwork->title ?? 'Ayat-ul-Kursi Gold Calligraphy' }}</strong>
                    </div>
                </div>
                <label class="ia-ar-btn mb-0">
                    <i class="fa-solid fa-upload me-1"></i> Upload Custom Art
                    <input type="file" id="customArtInput" accept="image/*" hidden>
                </label>
            </div>

            <div class="ia-art-strip">
                @forelse($artworks ?? [] as $item)
                    <button type="button"
                            class="ia-art-chip {{ ($artwork && $artwork->id === $item->id) ? 'active' : '' }}"
                            data-select-art="{{ $item->resolved_image_url }}"
                            data-art-title="{{ $item->title }}">
                        <img src="{{ $item->resolved_image_url }}" alt="{{ $item->title }}">
                        <span style="font-size:12px;font-weight:600;text-align:left;">
                            {{ Str::limit($item->title, 22) }}<br>
                            <small style="color:#E5B95C;">Rs. {{ number_format($item->price) }}</small>
                        </span>
                    </button>
                @empty
                    <button type="button" class="ia-art-chip active" data-select-art="{{ asset('images/Ayaatul Kursi.jpg') }}" data-art-title="Ayat-ul-Kursi">
                        <img src="{{ asset('images/Ayaatul Kursi.jpg') }}" alt="Ayat-ul-Kursi">
                        <span style="font-size:12px;font-weight:600;">Ayat-ul-Kursi</span>
                    </button>
                    <button type="button" class="ia-art-chip" data-select-art="{{ asset('images/Bismillah calligraphy.jpeg') }}" data-art-title="Bismillah">
                        <img src="{{ asset('images/Bismillah calligraphy.jpeg') }}" alt="Bismillah">
                        <span style="font-size:12px;font-weight:600;">Bismillah</span>
                    </button>
                    <button type="button" class="ia-art-chip" data-select-art="{{ asset('images/ali name calligraphy.jpeg') }}" data-art-title="Ali Name">
                        <img src="{{ asset('images/ali name calligraphy.jpeg') }}" alt="Ali Name">
                        <span style="font-size:12px;font-weight:600;">Ali Name</span>
                    </button>
                @endforelse
            </div>
        </section>

        {{-- FULLY AUTOMATIC LIVE CAMERA AR --}}
        <section class="ia-card-white" id="liveARSection">
            <h2><i class="fa-solid fa-camera me-2"></i>Live Camera Wall Preview</h2>
            <p style="color:#D4CCBC;font-size:13px;">No manual sizing or dragging required — AI automatically measures your wall distance and fits the calligraphy with natural perspective.</p>

            <div class="ia-btn-row">
                <button type="button" id="startLiveAR" class="ia-ar-btn ia-ar-btn--gold">
                    <i class="fa-solid fa-video me-1"></i> Open Live AR Camera
                </button>
                <button type="button" id="removeLiveAR" class="ia-ar-btn" disabled>Hide Art</button>
                <button type="button" id="stopLiveAR" class="ia-ar-btn" disabled>Stop Camera</button>
            </div>

            <div id="liveARStatus" role="status" aria-live="polite">
                Tap Open Live AR Camera — AI will auto-detect your wall and fit the artwork automatically.
            </div>

            <div id="liveARViewport" data-analyze-url="{{ route('ar.analyze') }}">
                <div class="ia-live-placeholder">
                    <div>
                        <i class="fa-solid fa-camera" style="font-size:44px;color:#F6CF6B;margin-bottom:12px;"></i>
                        <h3 style="font-family:'Cormorant Garamond',serif;font-size:26px;color:#FFFFFF;margin-bottom:6px;">Automatic Live AR Camera</h3>
                        <p style="font-size:13px;color:#D4CCBC;max-width:430px;margin:0 auto;">Open your camera and point at any wall. AI automatically adjusts zoom, placement, and perspective for you.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<script>
(function () {
    'use strict';
    const selectedTitle = document.getElementById('selectedArtworkTitle');

    document.querySelectorAll('[data-select-art]').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('[data-select-art]').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const url = btn.dataset.selectArt;
            if (selectedTitle) selectedTitle.textContent = btn.dataset.artTitle || 'Selected Artwork';
            if (typeof window.InkAuraSetLiveArtwork === 'function') window.InkAuraSetLiveArtwork(url);
        });
    });

    document.getElementById('customArtInput')?.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            const url = URL.createObjectURL(this.files[0]);
            if (selectedTitle) selectedTitle.textContent = this.files[0].name;
            if (typeof window.InkAuraSetLiveArtwork === 'function') window.InkAuraSetLiveArtwork(url);
        }
    });
})();
</script>
<script src="{{ asset('js/inkaura-live-ar.js') }}?v=20261205_2"></script>
@endsection
