<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InkAuraCustomOrder extends Model
{
    protected $fillable = [
        'user_id',
        'design_text',
        'rendered_text',
        'language',
        'script',
        'ink_color',
        'background_color',
        'material',
        'size',
        'style',
        'generated_image_url',
        'customer_notes',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
