<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'target_artist_id',
        'reference_text',
        'reference_image',
        'language',
        'script',
        'style',
        'material',
        'size',
        'ink_color',
        'background_color',
        'special_instructions',
        'status',
        'total_price',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function targetArtist()
    {
        return $this->belongsTo(ArtistProfile::class, 'target_artist_id');
    }
}