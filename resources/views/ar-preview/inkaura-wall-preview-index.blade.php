@extends('layouts.app')

@section('title', 'Wall Preview | InkAura Studio')

@section('content')
<link rel="stylesheet" href="{{ asset('css/inkaura-wall-preview.css') }}">

<style>
    .ia-wall-page {
        --gold: #d7b568;
        --gold-light: #f3dda0;
        --panel: #171719;
        --border: #39352c;
        background: #0a0a0c;
        color: #f8f5ed;
        padding: 36px 20px 60px;
        min-height: 85vh;
    }
    .ia-wall-page * { box-sizing: border-box; }
    .ia-wall-wrap { width: min(1450px, 100%); margin: auto; }
    .ia-wall-heading { text-align: center; margin-bottom: 28px; }
    .ia-wall-heading .eyebrow { color: var(--gold); letter-spacing: 4px; font-size: 11px; text-transform: uppercase; }
    .ia-wall-heading h1 { font-family: Georgia, serif; font-size: clamp(30px, 4vw, 46px); font-weight: 400; margin: 10px 0; }
    .ia-wall-heading p { color: #aaa6a0; font-size: 14px; line-height: 1.7; }
    .ia-wall-grid { display: grid; grid-template-columns: minmax(0, 1.65fr) minmax(270px, .75fr); gap: 24px; align-items: start; }
    .ia-wall-panel { background: var(--panel); border: 1px solid var(--border); padding: 18px; min-width: 0; }
    .ia-wall-panel h2 { color: var(--gold); font: 400 24px Georgia, serif; margin: 0 0 18px; }
    .ia-wall-room-picker { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 8px; margin: 0 0 18px; }
    .ia-wall-room-picker button, .ia-wall-page .ia-wall-secondary {
        border: 1px solid #4a4334; background: #101012; color: #f2eadb; padding: 12px 8px;
        font-size: 10px; font-weight: 600; letter-spacing: 1px; cursor: pointer; text-align: center;
        transition: background .2s, border-color .2s;
    }
    .ia-wall-room-picker button:hover, .ia-wall-room-picker button.active, .ia-wall-page .ia-wall-secondary:hover {
        background: #332918; border-color: var(--gold); color: var(--gold-light);
    }
    .ia-wall-mini-note { margin: 14px 0 0; color: #a9a49b; font-size: 12px; line-height: 1.7; }
    .ia-wall-module-heading { color: #c7c2b9; font-size: 11px; letter-spacing: 1.7px; text-transform: uppercase; margin: 2px 0 12px; }
    .ia-wall-room-picker button:focus-visible, .ia-wall-page button:focus-visible { outline: 2px solid #f3dda0; outline-offset: 2px; }
    @media (max-width: 900px) { .ia-wall-grid { grid-template-columns: 1fr; } }
    @media (max-width: 560px) {
        .ia-wall-page { padding: 25px 12px 40px; }
        .ia-wall-panel { padding: 12px; }
        .ia-wall-room-picker { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .ia-wall-room-picker button:last-child { grid-column: 1 / -1; }
    }
</style>

@php
    $previewArtworkUrl = null;
    if (isset($artwork) && $artwork) {
        $candidateImage = $artwork->image_path ?? $artwork->image_url ?? $artwork->image ?? null;
        if (is_string($candidateImage) && trim($candidateImage) !== '') {
            $candidateImage = trim($candidateImage);
            if (filter_var($candidateImage, FILTER_VALIDATE_URL)) {
                $previewArtworkUrl = $candidateImage;
            } else {
                $candidateImage = ltrim($candidateImage, '/');
                $previewArtworkUrl = asset(str_starts_with($candidateImage, 'storage/') ? $candidateImage : 'storage/' . $candidateImage);
            }
        }
    }
    $defaultRoomImageUrl = asset('images/templates/living-room.jpg');
    $defaultArtworkImageUrl = $previewArtworkUrl ?: 'https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?auto=format&fit=crop&w=900&q=85';
@endphp

<div class="ia-wall-page">
    <div class="ia-wall-wrap">
        <header class="ia-wall-heading">
            <div class="eyebrow">InkAura Studio · Visualise Your Art</div>
            <h1>See Your Art on Your Wall</h1>
            <p>Choose a room or upload your own wall photo. Auto-Fit estimates the wall plane and maps your artwork with perspective.</p>
        </header>

        <div class="ia-wall-grid">
            <section class="ia-wall-panel">
                <div class="ia-wall-module-heading">Choose a room scene</div>
                <div class="ia-wall-room-picker" aria-label="Choose a room background">
                    <button type="button" class="active" data-room-preset="living-room" data-room-url="{{ asset('images/templates/living-room.jpg') }}">LIVING ROOM</button>
                    <button type="button" data-room-preset="bedroom" data-room-url="{{ asset('images/templates/bedroom.jpg') }}">BEDROOM</button>
                    <button type="button" data-room-preset="office" data-room-url="{{ asset('images/templates/office.jpg') }}">OFFICE</button>
                    <button type="button" data-room-preset="gallery" data-room-url="{{ asset('images/templates/gallery.jpg') }}">GALLERY</button>
                    <button type="button" data-room-preset="mosque" data-room-url="{{ asset('images/templates/mosque.jpg') }}">MOSQUE</button>
                </div>

                @include('partials.ar-wall-preview-module', [
                    'roomImageUrl' => $defaultRoomImageUrl,
                    'artworkImageUrl' => $defaultArtworkImageUrl,
                ])

                <p class="ia-wall-mini-note">For the best result, use a clear photo where most of the wall is visible. Automatic detection is an estimate, so inspect the corners before using the preview.</p>
            </section>

            <aside class="ia-wall-panel">
                <h2>✧ Auto-Fit Wall Preview</h2>
                <p class="ia-wall-mini-note" style="margin-top:0">1. Select a room or upload your own wall photo.</p>
                <p class="ia-wall-mini-note">2. Upload your calligraphy artwork.</p>
                <p class="ia-wall-mini-note">3. Press <strong style="color:#f3dda0">AI Auto-Fit on Wall</strong> to estimate the wall and place the art.</p>
                <p class="ia-wall-mini-note">4. Use <strong style="color:#f3dda0">Adjust frame corners</strong> if the room is angled or the detected wall needs correction.</p>
                <hr style="border:0;border-top:1px solid #39352c;margin:22px 0">
                <h2 style="font-size:20px">What Auto-Fit Does</h2>
                <p class="ia-wall-mini-note" style="margin-top:0">• Analyses large room edges and quadrilateral shapes.</p>
                <p class="ia-wall-mini-note">• Applies perspective mapping instead of only rotating or resizing the artwork.</p>
                <p class="ia-wall-mini-note">• Adds a frame, subtle shadow and lighting adjustment.</p>
                <p class="ia-wall-mini-note">• Keeps uploads in your browser; this preview module does not upload your selected wall photo to the server.</p>
                <p class="ia-wall-mini-note">Note: it is a 2D visual mockup, not a guaranteed 3D measurement of your real wall.</p>
            </aside>
        </div>
    </div>
</div>

<script src="{{ asset('js/inkaura-wall-preview.js') }}" defer></script>
<script>
(function () {
    'use strict';
    function initRoomPresets() {
        const root = document.querySelector('[data-inkaura-wall-preview]');
        if (!root) return;
        const roomImage = root.querySelector('[data-wall-room-image]');
        const stage = root.querySelector('[data-wall-stage]');
        const status = root.querySelector('[data-wall-status]');
        const buttons = document.querySelectorAll('[data-room-preset]');
        buttons.forEach(function (button) {
            button.addEventListener('click', function () {
                const url = button.getAttribute('data-room-url');
                if (!url || !roomImage) return;
                buttons.forEach(function (item) { item.classList.toggle('active', item === button); });
                roomImage.crossOrigin = 'anonymous';
                roomImage.onload = function () {
                    if (stage) stage.classList.add('has-room');
                    if (status) {
                        status.dataset.state = 'success';
                        status.textContent = 'Room scene selected. Now choose artwork and press AI Auto-Fit on Wall.';
                    }
                };
                roomImage.onerror = function () {
                    if (status) {
                        status.dataset.state = 'error';
                        status.textContent = 'This room template could not be loaded. Check that public/images/templates contains the selected JPG, or upload a wall photo.';
                    }
                };
                roomImage.src = url;
            });
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initRoomPresets);
    else initRoomPresets();
})();
</script>
@endsection
