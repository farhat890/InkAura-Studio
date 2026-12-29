@extends('layouts.admin')

@section('title', 'Categories - Admin Portal')
@section('page_title', 'Manage Calligraphy Categories')

@section('content')
<div class="adm-card mb-4">
    <h5 style="font-family:'Cormorant Garamond',serif;font-weight:700;font-size:22px;color:#F6CF6B;margin-bottom:14px;">
        <i class="fa-solid fa-layer-group me-2"></i>Add New Category
    </h5>
    <form method="POST" action="{{ route('admin.categories.store') }}" class="row g-3 align-items-end">
        @csrf
        <div class="col-md-4">
            <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Category Name *</label>
            <input type="text" name="name" required class="form-control form-control-sm" placeholder="e.g., Quranic Ayat">
        </div>
        <div class="col-md-3">
            <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Language</label>
            <select name="language" class="form-select form-select-sm">
                <option value="Arabic">Arabic</option>
                <option value="Urdu">Urdu</option>
                <option value="English">English</option>
                <option value="Mixed">Mixed</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Description</label>
            <input type="text" name="description" class="form-control form-control-sm" placeholder="Optional note">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn-adm-primary w-100 justify-content-center">
                <i class="fa-solid fa-plus"></i> Add
            </button>
        </div>
    </form>
</div>

<div class="adm-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead style="background:rgba(13, 28, 22, 0.94);">
                <tr>
                    <th class="p-3" style="color:#F4CE6A;">ID</th>
                    <th class="p-3" style="color:#F4CE6A;">Name</th>
                    <th class="p-3" style="color:#F4CE6A;">Language</th>
                    <th class="p-3" style="color:#F4CE6A;">Artworks</th>
                    <th class="p-3 text-end" style="color:#F4CE6A;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories ?? [] as $cat)
                    <tr>
                        <td class="p-3">#{{ $cat->id }}</td>
                        <td class="p-3 fw-semibold">{{ $cat->name }}</td>
                        <td class="p-3">{{ $cat->language ?? 'Arabic' }}</td>
                        <td class="p-3"><span class="badge bg-info text-dark">{{ $cat->artworks_count ?? 0 }}</span></td>
                        <td class="p-3 text-end">
                            <form method="POST" action="{{ route('admin.categories.delete', $cat->id) }}" onsubmit="return confirm('Delete this category?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-4 text-center text-muted">No categories created yet. Add one above.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
