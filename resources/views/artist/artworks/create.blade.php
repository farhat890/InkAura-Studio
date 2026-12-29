
@extends('layouts.app')

@section('title', 'Upload Artwork | InkAura Studio')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            <div style="background: var(--bg-secondary); padding: 35px; border-radius: 15px;">

                <h1 style="color: var(--gold); font-size: 2rem;">
                    Upload New Artwork
                </h1>

                <p style="color: var(--text-secondary);">
                    Add your handmade calligraphy artwork to InkAura Studio.
                    Your artwork will appear in the collection after admin approval.
                </p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('artist.artwork.store') }}"
                      enctype="multipart/form-data">

                    @csrf

                    <!-- Artwork Title -->
                    <div class="mb-3">
                        <label class="form-label" style="color: var(--cream);">
                            Artwork Title *
                        </label>

                        <input type="text"
                               name="title"
                               class="form-control"
                               value="{{ old('title') }}"
                               maxlength="200"
                               required
                               placeholder="e.g., Bismillah Golden Calligraphy">
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label class="form-label" style="color: var(--cream);">
                            Artwork Category *
                        </label>

                        <select name="category_id"
                                class="form-select"
                                required>

                            <option value="">Select Category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label" style="color: var(--cream);">
                            Description
                        </label>

                        <textarea name="description"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Describe your handmade artwork...">{{ old('description') }}</textarea>
                    </div>

                    <!-- Language and Script -->
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="color: var(--cream);">
                                Language *
                            </label>

                            <select name="language" class="form-select" required>
                                <option value="arabic" {{ old('language') == 'arabic' ? 'selected' : '' }}>Arabic</option>
                                <option value="urdu" {{ old('language') == 'urdu' ? 'selected' : '' }}>Urdu</option>
                                <option value="english" {{ old('language') == 'english' ? 'selected' : '' }}>English</option>
                                <option value="mixed" {{ old('language') == 'mixed' ? 'selected' : '' }}>Mixed</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="color: var(--cream);">
                                Calligraphy Script
                            </label>

                            <input type="text"
                                   name="script"
                                   class="form-control"
                                   value="{{ old('script') }}"
                                   placeholder="e.g., Thuluth, Naskh, Nastaliq">
                        </div>

                    </div>

                    <!-- Style -->
                    <div class="mb-3">
                        <label class="form-label" style="color: var(--cream);">
                            Artwork Style
                        </label>

                        <input type="text"
                               name="style"
                               class="form-control"
                               value="{{ old('style') }}"
                               placeholder="e.g., Traditional, Modern, Minimalist">
                    </div>

                    <!-- Price and Size -->
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="color: var(--cream);">
                                Price (PKR) *
                            </label>

                            <input type="number"
                                   name="price"
                                   class="form-control"
                                   value="{{ old('price') }}"
                                   min="0"
                                   step="0.01"
                                   required
                                   placeholder="e.g., 4500">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="color: var(--cream);">
                                Artwork Size
                            </label>

                            <input type="text"
                                   name="size"
                                   class="form-control"
                                   value="{{ old('size') }}"
                                   placeholder="e.g., 16x24 inches">
                        </div>

                    </div>

                    <!-- Material -->
                    <div class="mb-3">
                        <label class="form-label" style="color: var(--cream);">
                            Material
                        </label>

                        <input type="text"
                               name="material"
                               class="form-control"
                               value="{{ old('material') }}"
                               placeholder="e.g., Canvas, Handmade Paper, Wood">
                    </div>

                    <!-- Colors -->
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="color: var(--cream);">
                                Ink Color
                            </label>

                            <input type="text"
                                   name="ink_color"
                                   class="form-control"
                                   value="{{ old('ink_color') }}"
                                   placeholder="e.g., Gold, Black">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="color: var(--cream);">
                                Background Color
                            </label>

                            <input type="text"
                                   name="background_color"
                                   class="form-control"
                                   value="{{ old('background_color') }}"
                                   placeholder="e.g., White, Cream">
                        </div>

                    </div>

                    <!-- Image Upload -->
                    <div class="mb-4">
                        <label class="form-label" style="color: var(--cream);">
                            Artwork Image *
                        </label>

                        <input type="file"
                               name="image"
                               id="artworkImage"
                               class="form-control"
                               accept="image/png,image/jpeg,image/webp"
                               required>

                        <small style="color: var(--text-secondary);">
                            JPG, PNG or WEBP. Maximum 5 MB.
                        </small>

                        <div class="mt-3">
                            <img id="imagePreview"
                                 alt="Artwork preview"
                                 style="display:none; max-width:250px; max-height:250px; border-radius:10px; border:1px solid var(--gold);">
                        </div>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn btn-gold w-100">
                        Submit Artwork for Approval
                    </button>

                    <a href="{{ route('artist.dashboard') }}"
                       class="btn btn-outline-secondary w-100 mt-3">
                        Back to Dashboard
                    </a>

                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control,
    .form-select {
        background: var(--bg-primary);
        border: 1px solid rgba(212,175,55,0.3);
        color: var(--text-primary);
        padding: 12px;
    }

    .form-control:focus,
    .form-select:focus {
        background: var(--bg-primary);
        color: var(--text-primary);
        border-color: var(--gold);
        box-shadow: 0 0 0 0.2rem rgba(212,175,55,0.15);
    }

    .form-control::placeholder {
        color: #999;
    }

    .form-select option {
        background: #FFFFFF;
        color: #18181B;
    }
</style>

<script>
    document.getElementById('artworkImage')
        .addEventListener('change', function (event) {

            const file = event.target.files[0];
            const preview = document.getElementById('imagePreview');

            if (!file) {
                preview.style.display = 'none';
                preview.removeAttribute('src');
                return;
            }

            if (!file.type.startsWith('image/')) {
                preview.style.display = 'none';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(file);
        });
</script>
@endsection
