@extends('layouts.admin')

@section('title', 'Marketplace Orders - Admin Portal')
@section('page_title', 'All Marketplace Orders & Payment Details')

@section('content')
<div class="adm-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead style="background:rgba(13, 28, 22, 0.94);">
                <tr>
                    <th class="p-3" style="color:#F4CE6A;">Order #</th>
                    <th class="p-3" style="color:#F4CE6A;">Customer</th>
                    <th class="p-3" style="color:#F4CE6A;">Amount</th>
                    <th class="p-3" style="color:#F4CE6A;">Payment Details</th>
                    <th class="p-3" style="color:#F4CE6A;">Status</th>
                    <th class="p-3" style="color:#F4CE6A;">Update</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders ?? [] as $order)
                    <tr>
                        <td class="p-3 fw-bold">
                            {{ $order->order_number }}
                            <div class="text-muted small">{{ optional($order->created_at)->format('d M Y') }}</div>
                        </td>
                        <td class="p-3">
                            <strong>{{ $order->user->name ?? 'Customer' }}</strong><br>
                            <small class="text-muted">{{ $order->user->email ?? '' }}</small>
                            <div class="text-muted small">{{ Str::limit($order->shipping_address, 45) }}</div>
                        </td>
                        <td class="p-3 fw-semibold" style="color:#F6CF6B;">Rs. {{ number_format($order->total_amount, 2) }}</td>
                        <td class="p-3" style="font-size:12.5px;">
                            <strong style="color:#6EE7B7;">{{ strtoupper($order->payment->method ?? $order->payment_method) }}</strong>
                            <span class="badge bg-secondary ms-1">{{ ucfirst($order->payment_status) }}</span>
                            @if($order->payment && ($order->payment->sender_name || $order->payment->sender_account || $order->payment->transaction_id))
                                <div class="text-muted mt-1">
                                    @if($order->payment->sender_name) Name: {{ $order->payment->sender_name }}<br>@endif
                                    @if($order->payment->sender_account) Acc: {{ $order->payment->sender_account }}<br>@endif
                                    @if($order->payment->transaction_id) TID/Ref: {{ $order->payment->transaction_id }}@endif
                                </div>
                            @endif
                            @if($order->payment && $order->payment->payment_details)
                                <div class="text-muted small">{{ Str::limit($order->payment->payment_details, 70) }}</div>
                            @endif
                        </td>
                        <td class="p-3"><span class="badge bg-info text-dark">{{ ucfirst($order->status) }}</span></td>
                        <td class="p-3">
                            <form method="POST" action="{{ route('admin.orders.status', $order->id) }}" class="d-flex flex-column gap-1">
                                @csrf
                                <select name="status" class="form-select form-select-sm">
                                    @foreach(['pending', 'paid', 'processing', 'shipped', 'delivered', 'cancelled'] as $st)
                                        <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>Order: {{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                                <select name="payment_status" class="form-select form-select-sm">
                                    @foreach(['pending', 'paid', 'completed', 'failed', 'refunded'] as $ps)
                                        <option value="{{ $ps }}" {{ $order->payment_status === $ps ? 'selected' : '' }}>Pay: {{ ucfirst($ps) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-adm-primary justify-content-center" style="padding:5px 12px;font-size:11px;">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-muted">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@if(isset($orders) && method_exists($orders, 'links'))<div class="mt-4">{{ $orders->links() }}</div>@endif
@endsection
