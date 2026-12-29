<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $connection = 'mongodb';
    protected $collection = 'orders';

    protected $fillable = [
        'order_number',
        'uuid',
        'customer_id',
        'customer_snapshot',
        'items',
        'pricing',
        'shipping',
        'payment',
        'status',
        'status_history',
        'ai_aura_workflow',
        'completed_at',
    ];

    protected $casts = [
        'customer_snapshot' => 'array',
        'items' => 'array',
        'pricing' => 'array',
        'shipping' => 'array',
        'payment' => 'array',
        'status_history' => 'array',
        'ai_aura_workflow' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'completed_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function scopeByCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function updateStatus(string $status, ?string $note = null, ?string $changedBy = null): void
    {
        $history = $this->status_history ?? [];
        $history[] = [
            'status' => $status,
            'note' => $note,
            'changed_by' => $changedBy,
            'created_at' => now(),
        ];

        $this->update([
            'status' => $status,
            'status_history' => $history,
            'completed_at' => $status === 'completed' ? now() : $this->completed_at,
        ]);
    }

    public function calculateTotals(): array
    {
        $items = $this->items ?? [];
        $subtotal = 0;

        foreach ($items as $item) {
            $subtotal += ($item['total_price'] ?? 0);
        }

        $platformFee = round($subtotal * 0.15, 2);
        $shippingFee = $this->shipping['fee'] ?? 0;
        $tax = round($subtotal * 0.05, 2); // 5% tax
        $discount = $this->pricing['discount'] ?? 0;

        $total = $subtotal + $platformFee + $shippingFee + $tax - $discount;

        return [
            'subtotal' => $subtotal,
            'platform_fee' => $platformFee,
            'shipping_fee' => $shippingFee,
            'tax' => $tax,
            'discount' => $discount,
            'total' => $total,
            'currency' => $this->pricing['currency'] ?? 'PKR',
        ];
    }

    public static function generateOrderNumber(): string
    {
        $year = date('Y');
        $random = str_pad(random_int(1, 999999), 6, '0', STR_PAD_LEFT);
        return "INK-{$year}-{$random}";
    }
}