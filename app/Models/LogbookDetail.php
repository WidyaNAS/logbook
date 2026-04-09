<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogbookDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'logbook_id', 'jam_mulai', 'jam_selesai', 'kegiatan', 'output',
    ];

    // ─── Relationships ─────────────────────────────────────────────
    public function logbook()
    {
        return $this->belongsTo(Logbook::class);
    }

    // ─── Helper ────────────────────────────────────────────────────
    public function durasiMenit(): int
    {
        $mulai   = \Carbon\Carbon::createFromFormat('H:i:s', $this->jam_mulai);
        $selesai = \Carbon\Carbon::createFromFormat('H:i:s', $this->jam_selesai);

        return $selesai->diffInMinutes($mulai);
    }
}
