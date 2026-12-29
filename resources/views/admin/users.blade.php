@extends('layouts.admin')

@section('title', 'Users & Roles - Admin Portal')
@section('page_title', 'Manage Users & Roles')

@section('content')
@if($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="adm-card mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h5 style="font-family:'Cormorant Garamond',serif;font-weight:700;font-size:22px;color:#F6CF6B;margin:0;">
            <i class="fa-solid fa-user-plus me-2"></i>Add New User / Artist / Owner (Direct Admin Creation)
        </h5>
        <span style="font-size:12px;color:#CFC7B7;">Use this if a customer or artist cannot register themselves (auto-verified).</span>
    </div>
    <form method="POST" action="{{ route('admin.users.store') }}" class="row g-3 align-items-end">
        @csrf
        <div class="col-md-3">
            <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Full Name</label>
            <input type="text" name="name" required class="form-control form-control-sm" placeholder="Full Name">
        </div>
        <div class="col-md-3">
            <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Gmail / Email</label>
            <input type="email" name="email" required class="form-control form-control-sm" placeholder="user@gmail.com">
        </div>
        <div class="col-md-2">
            <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Password</label>
            <input type="password" name="password" required minlength="6" class="form-control form-control-sm" placeholder="Min 6 chars">
        </div>
        <div class="col-md-2">
            <label class="form-label" style="font-size:11px;color:#FCE9B2;text-transform:uppercase;font-weight:700;">Role</label>
            <select name="role" class="form-select form-select-sm">
                <option value="customer">Customer</option>
                <option value="artist">Artist</option>
                <option value="owner_artist">Owner Artist</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn-adm-primary w-100 justify-content-center">
                <i class="fa-solid fa-plus"></i> Add Account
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
                    <th class="p-3" style="color:#F4CE6A;">Email</th>
                    <th class="p-3" style="color:#F4CE6A;">Verified</th>
                    <th class="p-3" style="color:#F4CE6A;">Current Role</th>
                    <th class="p-3" style="color:#F4CE6A;">Change Role</th>
                    <th class="p-3 text-end" style="color:#F4CE6A;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td class="p-3">#{{ $user->id }}</td>
                        <td class="p-3 fw-semibold">{{ $user->name }}</td>
                        <td class="p-3 text-muted">{{ $user->email }}</td>
                        <td class="p-3">
                            @if($user->email_verified_at)
                                <span class="badge bg-success">Verified</span>
                            @else
                                <form method="POST" action="{{ route('admin.users.verify', $user->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-warning">Verify Now</button>
                                </form>
                            @endif
                        </td>
                        <td class="p-3">
                            <span class="badge" style="background:rgba(229,185,92,0.18);border:1px solid rgba(229,185,92,0.45);color:#F6CF6B;">
                                {{ strtoupper(str_replace('_', ' ', $user->role)) }}
                            </span>
                        </td>
                        <td class="p-3">
                            <form method="POST" action="{{ route('admin.users.role', $user->id) }}" class="d-flex gap-2">
                                @csrf
                                <select name="role" class="form-select form-select-sm" style="width:auto;">
                                    <option value="customer" {{ $user->role === 'customer' ? 'selected' : '' }}>Customer</option>
                                    <option value="artist" {{ $user->role === 'artist' ? 'selected' : '' }}>Artist</option>
                                    <option value="owner_artist" {{ $user->role === 'owner_artist' ? 'selected' : '' }}>Owner Artist</option>
                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                                <button type="submit" class="btn-adm-primary" style="padding:5px 12px;font-size:11px;">Save</button>
                            </form>
                        </td>
                        <td class="p-3 text-end">
                            @if($user->id !== auth()->id() && strtolower((string) $user->email) !== 'romfarcalliart@gmail.com')
                                <form method="POST" action="{{ route('admin.users.delete', $user->id) }}" onsubmit="return confirm('Delete this user permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            @else
                                <span class="badge bg-success">Protected</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
