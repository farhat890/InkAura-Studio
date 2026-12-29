<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as AuthenticatableUser;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends AuthenticatableUser implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $connection = 'mongodb';
    protected $collection = 'users';

    protected $fillable = [
        'uuid',
        'role',
        'email',
        'password',
        'phone',
        'phone_verified',
        'email_verified_at',
        'status',
        'first_name',
        'last_name',
        'display_name',
        'avatar_url',
        'bio',
        'website',
        'social_links',
        'artist_profile',
        'customer_profile',
        'admin_profile',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_verified' => 'boolean',
        'last_login_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $attributes = [
        'role' => 'customer',
        'status' => 'pending',
        'phone_verified' => false,
        'email_verified' => false,
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function artworks()
    {
        return $this->hasMany(Artwork::class, 'artist_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    public function artistOrders()
    {
        return $this->hasMany(Order::class, 'artist_id');
    }

    public function aiStyles()
    {
        return $this->hasMany(AiStyle::class, 'artist_id');
    }

    public function aiGenerations()
    {
        return $this->hasMany(AiGeneration::class, 'customer_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'customer_id');
    }

    public function artistReviews()
    {
        return $this->hasMany(Review::class, 'artist_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function isOwnerArtist(): bool
    {
        return $this->role === 'artist_owner';
    }

    public function isRegisteredArtist(): bool
    {
        return $this->role === 'artist';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function canSell(): bool
    {
        return $this->isOwnerArtist() || $this->isRegisteredArtist();
    }

    public function hasAiAuraAccess(): bool
    {
        return $this->isOwnerArtist() ||
               ($this->isRegisteredArtist() && ($this->artist_profile['ai_aura_access'] ?? false));
    }
}