@extends('layouts.admin')

@section('title', 'Moderate Artworks - Admin Portal')
@section('page_title', 'Marketplace Artworks')

@section('content')
<div class="d-flex justify-content-between align-items-center gap-2 mb-4 flex-wrap">
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.artworks') }}" class="btn btn-sm {{ !request('status') ? 'btn-adm-primary' : 'btn-outline-warning' }}">All</a>
        <a href="{{ route('admin.artworks', ['status' => 'pending']) }}" class="btn btn-sm {{ request('status') == 'pending' ? 'btn-adm-primary' : 'btn-outline-warning' }}">Pending</a>
        <a href="{{ route('admin.artworks', ['status' => 'approved']) }}" class="btn btn-sm {{ request('status') == 'approved' ? 'btn-adm-primary' : 'btn-outline-warning' }}">Approved</a>
        <a href="{{ route('admin.artworks', ['status' => 'rejected']) }}" class="btn btn-sm {{ request('status') == 'rejected' ? 'btn-adm-primary' : 'btn-outline-warning' }}">Rejected</a>
    </div>
    <a href="{{ route('admin.artworks.create') }}" class="btn-adm-primary">
        <i class="fa-solid fa-plus"></i> Add New Artwork
    </a>
</div>

<div class="row g-4">
    @forelse($artworks ?? [] as $artwork)
        <div class="col-lg-4 col-md-6">
            <div class="adm-card p-0 overflow-hidden h-100 d-flex flex-column">
                <div style="position:relative;aspect-ratio:4/4.5;background:#070B09;overflow:hidden;">
                    <img src="{{ asset('storage/' . $artwork->image_url) }}" alt="{{ $artwork->title }}" style="width:100%;height:100%;object-fit:cover;"
                         onerror="this.src='{{ asset('images/Ayaatul Kursi.jpg') }}';">
                    <span class="badge {{ $artwork->status === 'approved' ? 'bg-success' : ($artwork->status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}"
                          style="position:absolute;top:12px;left:12px;">
                        {{ strtoupper($artwork->status) }}
                    </span>
                </div>
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <small style="color:#F4CE6A;">{{ $artwork->artist->user->name ?? 'Studio' }} • {{ $artwork->category->name ?? 'Calligraphy' }}</small>
                    <h5 class="fw-bold my-1" style="color:#FFFFFF;">{{ $artwork->title }}</h5>
                    <div class="text-muted small mb-3">{{ ucfirst($artwork->language) }} • Rs. {{ number_format($artwork->price) }}</div>
                    <div class="d-flex gap-2 mt-auto flex-wrap">
                        @if($artwork->status !== 'approved')
                            <form method="POST" action="{{ route('admin.artwork.approve', $artwork->id) }}" class="flex-fill">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success w-100">Approve</button>
                            </form>
                        @endif
                        @if($artwork->status !== 'rejected')
                            <form method="POST" action="{{ route('admin.artwork.reject', $artwork->id) }}" class="flex-fill">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-warning w-100">Reject</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('admin.artwork.delete', $artwork->id) }}" onsubmit="return confirm('Delete this artwork permanently?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="adm-card text-center text-muted py-5">No artworks found. Click "Add New Artwork" to upload one.</div></div>
    @endforelse
</div>
@if(isset($artworks) && method_exists($artworks, 'links'))<div class="mt-4">{{ $artworks->links() }}</div>@endif
@endsection
