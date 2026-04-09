<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'tanggal', 'status', 'submitted_at',
        'verified_at', 'verified_by', 'catatan',
    ];

    protected $casts = [
        'tanggal'      => 'date',
        'submitted_at' => 'datetime',
        'verified_at'  => 'datetime',
    ];

    // ─── Status helpers ────────────────────────────────────────────
    public function isSubmitted(): bool
    {
        return $this->status === 'submitted';
    }

    public function isVerified(): bool
    {
        return $this->status === 'verified';
    }

    /**
     * Logbook terkunci jika sudah di-submit atau verified.
     * Tidak bisa diubah / dihapus lagi.
     */
    public function isLocked(): bool
    {
        return in_array($this->status, ['submitted', 'verified']);
    }

    // ─── Relationships ─────────────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(LogbookDetail::class)->orderBy('jam_mulai');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // ─── Scopes ────────────────────────────────────────────────────
    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }

    public function scopeVerified($query)
    {
        return $query->where('status', 'verified');
    }

    public function scopeByStaff($query, int $staffId)
    {
        return $query->where('user_id', $staffId);
    }

    /**
     * Logbook yang menjadi tanggung jawab verifier tertentu
     * (berdasarkan staff_assignments).
     */
    public function scopeForVerifier($query, int $verifierId)
    {
        return $query->whereHas('user.assignedVerifiers', function ($q) use ($verifierId) {
            $q->where('users.id', $verifierId);
        });
    }
}
