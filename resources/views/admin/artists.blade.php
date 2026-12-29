@extends('layouts.admin')

@section('title', 'Manage Artists - Admin Portal')
@section('page_title', 'Approve General Artists')

@section('content')
<div class="d-flex gap-2 mb-4 flex-wrap">
    <a href="{{ route('admin.artists') }}" class="btn btn-sm {{ !request('status') ? 'btn-adm-primary' : 'btn-outline-warning' }}">All</a>
    <a href="{{ route('admin.artists', ['status' => 'pending']) }}" class="btn btn-sm {{ request('status') == 'pending' ? 'btn-adm-primary' : 'btn-outline-warning' }}">Pending</a>
    <a href="{{ route('admin.artists', ['status' => 'approved']) }}" class="btn btn-sm {{ request('status') == 'approved' ? 'btn-adm-primary' : 'btn-outline-warning' }}">Approved</a>
    <a href="{{ route('admin.artists', ['status' => 'rejected']) }}" class="btn btn-sm {{ request('status') == 'rejected' ? 'btn-adm-primary' : 'btn-outline-warning' }}">Rejected</a>
</div>

<div class="adm-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead style="background:rgba(13, 28, 22, 0.94);">
                <tr>
                    <th class="p-3" style="color:#F4CE6A;">Artist</th>
                    <th class="p-3" style="color:#F4CE6A;">Email</th>
                    <th class="p-3" style="color:#F4CE6A;">Status</th>
                    <th class="p-3" style="color:#F4CE6A;">Joined</th>
                    <th class="p-3 text-end" style="color:#F4CE6A;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($artists ?? [] as $artist)
                    <tr>
                        <td class="p-3">
                            <div class="fw-semibold">{{ $artist->user->name ?? 'N/A' }}</div>
                            <small class="text-muted">{{ Str::limit($artist->bio ?? '', 45) }}</small>
                        </td>
                        <td class="p-3">{{ $artist->user->email ?? 'N/A' }}</td>
                        <td class="p-3">
                            <span class="badge {{ $artist->approval_status === 'approved' ? 'bg-success' : ($artist->approval_status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                {{ ucfirst($artist->approval_status) }}
                            </span>
                        </td>
                        <td class="p-3 text-muted">{{ optional($artist->created_at)->format('d M Y') }}</td>
                        <td class="p-3 text-end">
                            @if($artist->approval_status !== 'approved')
                                <form method="POST" action="{{ route('admin.artist.approve', $artist->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                </form>
                            @endif
                            @if($artist->approval_status !== 'rejected')
                                <form method="POST" action="{{ route('admin.artist.reject', $artist->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-4 text-center text-muted">No artist applications found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@if(isset($artists) && method_exists($artists, 'links'))<div class="mt-4">{{ $artists->links() }}</div>@endif
@endsection
