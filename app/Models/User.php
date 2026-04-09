<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'is_active',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // ─── Role helpers ──────────────────────────────────────────────
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isVerifier(): bool
    {
        return $this->role === 'verifier';
    }

    // ─── Relationships ─────────────────────────────────────────────
    public function logbooks()
    {
        return $this->hasMany(Logbook::class);
    }

    // Bagi staff: verifier mana yang ditugaskan untuk mereka
    public function assignedVerifiers()
    {
        return $this->belongsToMany(
            User::class,
            'staff_assignments',
            'staff_id',
            'verifier_id'
        );
    }

    // Bagi verifier: staff mana yang menjadi tanggung jawabnya
    public function assignedStaff()
    {
        return $this->belongsToMany(
            User::class,
            'staff_assignments',
            'verifier_id',
            'staff_id'
        );
    }

    public function verifiedLogbooks()
    {
        return $this->hasMany(Logbook::class, 'verified_by');
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }
}
