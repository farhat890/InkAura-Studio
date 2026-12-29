<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArtistProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bio',
        'portfolio_url',
        'approval_status',
        'commission_rate',
        'total_sales',
        'rating',
    ];

    // Artist account
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // All artworks uploaded by this artist
    public function artworks()
    {
        return $this->hasMany(Artwork::class, 'artist_id');
    }

    // Only approved artworks
    public function approvedArtworks()
    {
        return $this->hasMany(Artwork::class, 'artist_id')
                    ->where('status', 'approved');
    }

    // Check artist approval
    public function isApproved()
    {
        return $this->approval_status === 'approved';
    }

    // Get approved artists
    public function scopeApproved($query)
    {
        return $query->where('approval_status', 'approved');
    }
}
