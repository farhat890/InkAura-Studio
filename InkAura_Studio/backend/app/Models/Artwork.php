<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Artwork extends Model
{
    use HasFactory, SoftDeletes;

    protected $connection = 'mongodb';
    protected $collection = 'artworks';

    protected $fillable = [
        'uuid',
        'artist_id',
        'artist_uuid',
        'title',
        'description',
        'language',
        'calligraphy_style',
        'images',
        'video_url',
        'model_3d_url',
        'pricing',
        'inventory',
        'physical_specs',
        'ai_aura',
        'ar_preview',
        'tags',
        'categories',
        'seo_slug',
        'meta_title',
        'meta_description',
        'status',
        'featured',
        'featured_until',
        'view_count',
        'favorite_count',
        'share_count',
        'published_at',
    ];

    protected $casts = [
        'images' => 'array',
        'pricing' => 'array',
        'inventory' => 'array',
        'physical_specs' => 'array',
        'ai_aura' => 'array',
        'ar_preview' => 'array',
        'tags' => 'array',
        'categories' => 'array',
        'featured' => 'boolean',
        'featured_until' => 'datetime',
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => 'draft',
        'view_count' => 0,
        'favorite_count' => 0,
        'share_count' => 0,
        'featured' => false,
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function artist()
    {
        return $this->belongsTo(User::class, 'artist_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'artwork_categories', 'artwork_id', 'category_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'artwork_id');
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items', 'artwork_id', 'order_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true)
                     ->where('featured_until', '>', now());
    }

    public function scopeByArtist($query, $artistId)
    {
        return $query->where('artist_id', $artistId);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('categories', $categoryId);
    }

    public function scopeByLanguage($query, $language)
    {
        return $query->where('language', $language);
    }

    public function scopeByStyle($query, $style)
    {
        return $query->where('calligraphy_style', $style);
    }

    public function getPrimaryImageAttribute()
    {
        return collect($this->images)->firstWhere('is_primary', true)
            ?? collect($this->images)->first();
    }

    public function getPriceAttribute()
    {
        return $this->pricing['base_price'] ?? 0;
    }

    public function isAvailable(): bool
    {
        if ($this->status !== 'active') return false;
        if ($this->inventory['track_quantity'] && !$this->inventory['is_unlimited']) {
            return $this->inventory['quantity'] > 0;
        }
        return true;
    }

    public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }

    public function incrementFavoriteCount(): void
    {
        $this->increment('favorite_count');
    }

    public function decrementFavoriteCount(): void
    {
        $this->decrement('favorite_count');
    }
}