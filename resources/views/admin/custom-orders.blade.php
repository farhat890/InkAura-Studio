@extends('layouts.admin')

@section('title', 'AI Aura Requests - Admin Portal')
@section('page_title', 'AI Aura Custom Calligraphy Requests')

@section('content')
<div class="adm-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead style="background:rgba(13, 28, 22, 0.94);">
                <tr>
                    <th class="p-3" style="color:#F4CE6A;">#</th>
                    <th class="p-3" style="color:#F4CE6A;">Preview</th>
                    <th class="p-3" style="color:#F4CE6A;">Customer</th>
                    <th class="p-3" style="color:#F4CE6A;">Text &amp; Specs</th>
                    <th class="p-3" style="color:#F4CE6A;">Status</th>
                    <th class="p-3" style="color:#F4CE6A;">Update</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customOrders ?? [] as $item)
                    <tr>
                        <td class="p-3">#{{ $item->id }}</td>
                        <td class="p-3">
                            @if($item->generated_image_url)
                                <img src="{{ $item->generated_image_url }}" alt="Preview" style="width:56px;height:56px;object-fit:cover;border-radius:8px;border:1px solid rgba(229,185,92,0.4);">
                            @endif
                        </td>
                        <td class="p-3">
                            <strong>{{ $item->user->name ?? 'Customer' }}</strong><br>
                            <small class="text-muted">{{ $item->user->email ?? '' }}</small>
                        </td>
                        <td class="p-3">
                            <strong style="color:#F6CF6B;">{{ Str::limit($item->design_text, 40) }}</strong><br>
                            <small class="text-muted">{{ $item->language }} • {{ $item->script }} • {{ $item->ink_color }}</small>
                        </td>
                        <td class="p-3"><span class="badge bg-warning text-dark">{{ ucfirst(str_replace('_', ' ', $item->status)) }}</span></td>
                        <td class="p-3">
                            <form method="POST" action="{{ route('admin.custom-orders.status', $item->id) }}" class="d-flex gap-2">
                                @csrf
                                <select name="status" class="form-select form-select-sm" style="width:auto;">
                                    @foreach(['pending', 'in_progress', 'completed', 'cancelled'] as $st)
                                        <option value="{{ $st }}" {{ $item->status === $st ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-adm-primary" style="padding:5px 12px;font-size:11px;">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-muted">No custom AI Aura requests yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@if(isset($customOrders) && method_exists($customOrders, 'links'))<div class="mt-4">{{ $customOrders->links() }}</div>@endif
@endsection
