<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    protected $fillable = [
        'name', 'slug', 'address', 'city', 'country',
        'phone', 'email', 'logo', 'license_number',
        'bed_capacity', 'status', 'plan', 'plan_expires_at', 'settings',
    ];

    protected $casts = [
        'settings'       => 'array',
        'plan_expires_at'=> 'date',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function doctors()
    {
        return $this->hasManyThrough(Doctor::class, User::class);
    }

    public function patients()
    {
        return $this->hasManyThrough(Patient::class, User::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isPlanActive(): bool
    {
        return $this->plan_expires_at === null || $this->plan_expires_at->isFuture();
    }

    public function getPlanBadgeAttribute(): string
    {
        return match($this->plan) {
            'enterprise' => '🏆 Enterprise',
            'pro'        => '⭐ Pro',
            default      => '🔵 Basic',
        };
    }
}
