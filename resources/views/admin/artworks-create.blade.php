@extends('layouts.admin')

@section('title', 'Add Artwork - Admin Portal')
@section('page_title', 'Add New Calligraphy Artwork')

@section('content')
<div class="adm-card" style="max-width:860px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 style="font-family:'Cormorant Garamond',serif;color:#F6CF6B;margin:0;">Publish Artwork Directly to Marketplace</h4>
        <a href="{{ route('admin.artworks') }}" class="btn btn-sm btn-outline-warning">Back to Artworks</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger py-2" style="font-size:13px;">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.artworks.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-7">
                <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Artwork Title *</label>
                <input type="text" name="title" required class="form-control" value="{{ old('title') }}" placeholder="e.g., Ayat-ul-Kursi Gold Calligraphy">
            </div>
            <div class="col-md-5">
                <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Price (PKR) *</label>
                <input type="number" step="0.01" min="0" name="price" required class="form-control" value="{{ old('price') }}" placeholder="4500">
            </div>

            <div class="col-md-4">
                <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Category *</label>
                <select name="category_id" required class="form-select">
                    <option value="">Select Category</option>
                    @foreach($categories ?? [] as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Assign Artist</label>
                <select name="artist_id" class="form-select">
                    <option value="">Default Owner Studio</option>
                    @foreach($artists ?? [] as $artist)
                        <option value="{{ $artist->id }}" {{ old('artist_id') == $artist->id ? 'selected' : '' }}>
                            {{ $artist->user->name ?? 'Artist' }} ({{ $artist->user->email ?? '' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Language *</label>
                <select name="language" required class="form-select">
                    <option value="arabic">Arabic</option>
                    <option value="urdu">Urdu</option>
                    <option value="english">English</option>
                    <option value="mixed">Mixed</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Script</label>
                <input type="text" name="script" class="form-control" value="{{ old('script', 'Khat-e-Sulus') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Material</label>
                <input type="text" name="material" class="form-control" value="{{ old('material', 'Canvas') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Size</label>
                <input type="text" name="size" class="form-control" value="{{ old('size', '16 x 24 inches') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Ink Color</label>
                <input type="text" name="ink_color" class="form-control" value="{{ old('ink_color', 'Metallic Gold') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Background Color</label>
                <input type="text" name="background_color" class="form-control" value="{{ old('background_color', 'Deep Emerald & Black') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Status</label>
                <select name="status" class="form-select">
                    <option value="approved">Approved (Live in Shop)</option>
                    <option value="pending">Pending Review</option>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Artwork Image *</label>
                <input type="file" name="image" required accept="image/*" class="form-control">
            </div>

            <div class="col-12">
                <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Description</label>
                <textarea name="description" rows="3" class="form-control" placeholder="Handmade calligraphy details...">{{ old('description') }}</textarea>
            </div>

            <div class="col-12 pt-2">
                <button type="submit" class="btn-adm-primary w-100 justify-content-center py-2">
                    <i class="fa-solid fa-check"></i> Publish Artwork to Gallery
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
