
@extends('layouts.app')

@section('title', 'Edit Product - InkAura Studio')

@section('content')

<section class="studio-edit-section">
    <div class="container">

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="section-eyebrow">
                    ✦ OFFICIAL INKAURA COLLECTION ✦
                </div>

                <h1 class="studio-edit-title">
                    Edit <span class="gold-italic">Product</span>
                </h1>

                <p class="studio-muted">
                    Update your handmade calligraphy artwork details.
                </p>
            </div>

            <a href="{{ route('owner.studio.index') }}"
               class="studio-back-btn">
                <i class="fas fa-arrow-left me-2"></i>
                Back to Products
            </a>
        </div>

        <!-- Validation Errors -->
        @if($errors->any())
            <div class="alert alert-danger mb-4">
                <strong>Please correct the following errors:</strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Edit Product Form -->
        <form action="{{ route('owner.studio.update', $artwork->id) }}"
              method="POST"
              enctype="multipart/form-data"
              id="studioEditForm">

            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="studio-form-card">
                <div class="studio-form-heading">
                    <i class="fas fa-info-circle"></i>
                    <h3>Basic Information</h3>
                </div>

                <div class="row">

                    <!-- Product Title -->
                    <div class="col-md-8 mb-4">
                        <label for="title" class="studio-label">
                            Product Title <span>*</span>
                        </label>

                        <input type="text"
                               name="title"
                               id="title"
                               class="studio-input"
                               value="{{ old('title', $artwork->title) }}"
                               maxlength="200"
                               required>

                        @error('title')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="col-md-4 mb-4">
                        <label for="category_id" class="studio-label">
                            Category <span>*</span>
                        </label>

                        <select name="category_id"
                                id="category_id"
                                class="studio-input"
                                required>

                            <option value="">Select Category</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('category_id', $artwork->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="col-12 mb-4">
                        <label for="description" class="studio-label">
                            Product Description
                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="5"
                                  class="studio-input studio-textarea"
                                  placeholder="Describe your artwork...">{{ old('description', $artwork->description) }}</textarea>

                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- Calligraphy Details -->
            <div class="studio-form-card">
                <div class="studio-form-heading">
                    <i class="fas fa-paint-brush"></i>
                    <h3>Calligraphy Details</h3>
                </div>

                <div class="row">

                    <!-- Language -->
                    <div class="col-md-6 mb-4">
                        <label for="language" class="studio-label">
                            Language <span>*</span>
                        </label>

                        <select name="language"
                                id="language"
                                class="studio-input"
                                required>

                            <option value="">Select Language</option>

                            @foreach([
                                'arabic' => 'Arabic',
                                'urdu' => 'Urdu',
                                'english' => 'English',
                                'mixed' => 'Mixed'
                            ] as $value => $label)

                                <option value="{{ $value }}"
                                    @selected(old('language', $artwork->language) === $value)>
                                    {{ $label }}
                                </option>

                            @endforeach

                        </select>

                        @error('language')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Script -->
                    <div class="col-md-6 mb-4">
                        <label for="script" class="studio-label">
                            Calligraphy Script
                        </label>

                        <input type="text"
                               name="script"
                               id="script"
                               class="studio-input"
                               maxlength="100"
                               value="{{ old('script', $artwork->script) }}"
                               placeholder="Thuluth, Naskh, Nastaliq">

                        @error('script')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Style -->
                    <div class="col-md-6 mb-4">
                        <label for="style" class="studio-label">
                            Artwork Style
                        </label>

                        <input type="text"
                               name="style"
                               id="style"
                               class="studio-input"
                               maxlength="100"
                               value="{{ old('style', $artwork->style) }}"
                               placeholder="Traditional, Modern, Minimalist">

                        @error('style')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Material -->
                    <div class="col-md-6 mb-4">
                        <label for="material" class="studio-label">
                            Material
                        </label>

                        <input type="text"
                               name="material"
                               id="material"
                               class="studio-input"
                               maxlength="100"
                               value="{{ old('material', $artwork->material) }}"
                               placeholder="Canvas, Paper, Wood">

                        @error('material')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Size -->
                    <div class="col-md-6 mb-4">
                        <label for="size" class="studio-label">
                            Artwork Size
                        </label>

                        <input type="text"
                               name="size"
                               id="size"
                               class="studio-input"
                               maxlength="100"
                               value="{{ old('size', $artwork->size) }}"
                               placeholder="18 x 24 inches">

                        @error('size')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Price -->
                    <div class="col-md-6 mb-4">
                        <label for="price" class="studio-label">
                            Price (PKR) <span>*</span>
                        </label>

                        <input type="number"
                               name="price"
                               id="price"
                               class="studio-input"
                               value="{{ old('price', $artwork->price) }}"
                               min="0"
                               step="0.01"
                               required>

                        @error('price')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Ink Color -->
                    <div class="col-md-6 mb-4">
                        <label for="ink_color" class="studio-label">
                            Ink Color
                        </label>

                        <input type="text"
                               name="ink_color"
                               id="ink_color"
                               class="studio-input"
                               maxlength="50"
                               value="{{ old('ink_color', $artwork->ink_color) }}"
                               placeholder="Gold, Black, Blue">

                        @error('ink_color')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Background Color -->
                    <div class="col-md-6 mb-4">
                        <label for="background_color" class="studio-label">
                            Background Color
                        </label>

                        <input type="text"
                               name="background_color"
                               id="background_color"
                               class="studio-input"
                               maxlength="50"
                               value="{{ old('background_color', $artwork->background_color) }}"
                               placeholder="White, Ivory, Black">

                        @error('background_color')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- Artwork Image -->
            <div class="studio-form-card">
                <div class="studio-form-heading">
                    <i class="fas fa-image"></i>
                    <h3>Artwork Image</h3>
                </div>

                <div class="row align-items-start">

                    <div class="col-lg-6 mb-4">
                        <label class="studio-label">
                            Current Artwork Image
                        </label>

                        <div class="studio-image-preview">
                            @if($artwork->image_url)
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($artwork->image_url) }}"
                                    alt="{{ $artwork->title }}"
                                    id="previewImage">
                            @else
                                <img
                                    id="previewImage"
                                    alt="Artwork preview"
                                    style="display:none;">

                                <div id="previewPlaceholder" class="studio-placeholder">
                                    <i class="fas fa-image"></i>
                                    <p>No image available</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <label for="image" class="studio-label">
                            Replace Artwork Image
                        </label>

                        <input type="file"
                               name="image"
                               id="image"
                               class="studio-input"
                               accept="image/jpeg,image/png,image/webp,image/gif">

                        <p class="studio-help-text">
                            Leave this field empty to keep the current image.
                            Maximum file size: 5 MB.
                        </p>

                        @error('image')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- Product Information -->
            <div class="studio-info-card">
                <div>
                    <i class="fas fa-check-circle"></i>
                    Official Studio Product
                </div>

                <p>
                    This artwork belongs to the InkAura Studio official
                    collection. After saving, its details will be updated
                    and its status will remain approved.
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="studio-form-actions">

                <a href="{{ route('owner.studio.index') }}"
                   class="studio-cancel-btn">
                    Cancel
                </a>

                <button type="submit"
                        class="studio-save-btn"
                        id="saveButton">

                    <i class="fas fa-save"></i>
                    Save Changes

                </button>

            </div>

        </form>

    </div>
</section>

<style>
    .studio-edit-section {
        padding: 60px 0;
    }

    .studio-edit-title {
        font-family: var(--font-display);
        font-size: clamp(2rem, 4vw, 2.7rem);
        color: var(--text-primary);
        margin-top: 10px;
    }

    .studio-muted {
        color: var(--text-muted);
        margin-top: 10px;
    }

    .studio-back-btn {
        display: inline-flex;
        align-items: center;
        padding: 12px 18px;
        color: var(--gold);
        border: 1px solid var(--gold-border);
        text-decoration: none;
        font-size: 0.85rem;
    }

    .studio-back-btn:hover {
        color: var(--gold);
        border-color: var(--gold);
    }

    .studio-form-card {
        background: var(--bg-card);
        border: 1px solid var(--gold-border);
        padding: 35px;
        margin-bottom: 25px;
    }

    .studio-form-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 18px;
        margin-bottom: 28px;
        border-bottom: 1px solid var(--gold-border);
    }

    .studio-form-heading i {
        color: var(--gold);
        font-size: 1.3rem;
    }

    .studio-form-heading h3 {
        color: var(--text-primary);
        font-family: var(--font-display);
        font-size: 1.5rem;
        margin: 0;
    }

    .studio-label {
        display: block;
        color: var(--text-primary);
        font-size: 0.85rem;
        font-weight: 500;
        margin-bottom: 10px;
    }

    .studio-label span {
        color: #f87171;
    }

    .studio-input {
        width: 100%;
        background: var(--bg-primary);
        border: 1px solid var(--gold-border);
        color: var(--text-primary);
        padding: 13px 15px;
        border-radius: 4px;
        outline: none;
        font-size: 0.9rem;
        transition: 0.2s;
    }

    .studio-input:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(201,169,97,0.1);
    }

    .studio-input::placeholder {
        color: var(--text-muted);
        opacity: 0.7;
    }

    .studio-input option {
        background: var(--bg-card);
        color: var(--text-primary);
    }

    .studio-textarea {
        resize: vertical;
        min-height: 130px;
    }

    .studio-image-preview {
        background: var(--bg-primary);
        border: 2px dashed var(--gold-border);
        min-height: 250px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 15px;
        overflow: hidden;
    }

    .studio-image-preview img {
        max-width: 100%;
        max-height: 350px;
        object-fit: contain;
    }

    .studio-placeholder {
        text-align: center;
        color: var(--text-muted);
    }

    .studio-placeholder i {
        font-size: 2.5rem;
        color: var(--gold);
        margin-bottom: 12px;
    }

    .studio-help-text {
        color: var(--text-muted);
        font-size: 0.8rem;
        margin-top: 10px;
        line-height: 1.6;
    }

    .studio-info-card {
        background: rgba(201,169,97,0.06);
        border: 1px solid var(--gold-border);
        padding: 22px;
        margin-bottom: 25px;
    }

    .studio-info-card div {
        color: var(--gold);
        font-weight: 600;
        margin-bottom: 10px;
    }

    .studio-info-card p {
        color: var(--text-secondary);
        font-size: 0.9rem;
        margin: 0;
    }

    .studio-form-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 15px;
    }

    .studio-cancel-btn {
        padding: 14px 25px;
        color: var(--text-primary);
        border: 1px solid var(--gold-border);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .studio-cancel-btn:hover {
        color: var(--gold);
        border-color: var(--gold);
    }

    .studio-save-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: var(--gold);
        color: #111;
        padding: 14px 28px;
        border: 1px solid var(--gold);
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
    }

    .studio-save-btn:hover {
        filter: brightness(1.1);
    }

    .studio-save-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    @media(max-width: 576px) {
        .studio-edit-section {
            padding: 35px 0;
        }

        .studio-form-card {
            padding: 22px;
        }

        .studio-form-actions {
            flex-direction: column;
        }

        .studio-cancel-btn,
        .studio-save-btn {
            width: 100%;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const imageInput = document.getElementById('image');
    const previewImage = document.getElementById('previewImage');
    const placeholder = document.getElementById('previewPlaceholder');
    const form = document.getElementById('studioEditForm');
    const saveButton = document.getElementById('saveButton');

    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            return;
        }

        if (!file.type.startsWith('image/')) {
            alert('Please select a valid image file.');
            this.value = '';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Image size must not exceed 5 MB.');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            previewImage.src = event.target.result;
            previewImage.style.display = 'block';

            if (placeholder) {
                placeholder.style.display = 'none';
            }
        };

        reader.readAsDataURL(file);
    });

    form.addEventListener('submit', function () {

        if (form.checkValidity()) {
            saveButton.disabled = true;
            saveButton.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> Saving...';
        }

    });

});
</script>

@endsection
