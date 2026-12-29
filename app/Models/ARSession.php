<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ARSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'artwork_id',
        'room_type',
        'wall_image',
        'session_data',
    ];

    protected $casts = [
        'session_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function artwork()
    {
        return $this->belongsTo(Artwork::class);
    }
}