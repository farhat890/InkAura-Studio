<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artwork extends Model
{
    use HasFactory;

    protected $fillable = [
        'artist_id',
        'category_id',
        'title',
        'description',
        'language',
        'script',
        'style',
        'price',
        'image_url',
        'material',
        'size',
        'ink_color',
        'background_color',
        'status',
        'is_featured',
        'views',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'views' => 'integer',
    ];

    public function artist()
    {
        return $this->belongsTo(ArtistProfile::class, 'artist_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function images()
    {
        return $this->hasMany(ArtworkImage::class, 'artwork_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'artwork_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'artwork_id');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
