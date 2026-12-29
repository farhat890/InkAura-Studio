@extends('layouts.app')

@section('title', 'Add My Calligraphy - Owner Studio')

@section('content')
<section style="padding: 50px 0 70px; background: transparent; min-height: 85vh;">
    <div class="container" style="max-width: 820px;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="section-eyebrow">✦ OWNER ARTIST STUDIO ✦</div>
                <h1 style="font-family:var(--font-display);font-size:2.3rem;font-weight:700;color:#FFFFFF;">Add My <span class="gold-italic">Calligraphy</span></h1>
            </div>
            <a href="{{ route('owner.studio.index') }}" class="btn-outline-gold">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>

        @if($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('owner.studio.store') }}" method="POST" enctype="multipart/form-data"
              style="background:rgba(9,17,14,0.92);backdrop-filter:blur(18px);border:1px solid var(--gold-border);border-radius:18px;padding:30px;box-shadow:var(--card-shadow);color:#F8F4EA;">
            @csrf

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Artwork Title *</label>
                    <input type="text" name="title" class="form-control" required value="{{ old('title') }}" placeholder="e.g., Ayat-ul-Kursi Gold Leaf">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Price (PKR) *</label>
                    <input type="number" step="0.01" min="0" name="price" class="form-control" required value="{{ old('price') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Category *</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Language *</label>
                    <select name="language" class="form-select" required>
                        @foreach(['arabic' => 'Arabic', 'urdu' => 'Urdu', 'english' => 'English', 'mixed' => 'Mixed'] as $k => $v)
                            <option value="{{ $k }}" {{ old('language') == $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Script</label>
                    <input type="text" name="script" class="form-control" value="{{ old('script', 'Khat-e-Sulus') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Material</label>
                    <input type="text" name="material" class="form-control" value="{{ old('material', 'Canvas') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Size</label>
                    <input type="text" name="size" class="form-control" value="{{ old('size', '16 x 24 inches') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Ink Color</label>
                    <input type="text" name="ink_color" class="form-control" value="{{ old('ink_color', 'Metallic Gold') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Background Color</label>
                    <input type="text" name="background_color" class="form-control" value="{{ old('background_color', 'White / Emerald') }}">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Artwork Photo *</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" rows="4" class="form-control" placeholder="Describe the handwriting style, ink, and inspiration...">{{ old('description') }}</textarea>
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn-gold w-100">
                        <i class="fas fa-check me-1"></i> Publish to InkAura Gallery
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
