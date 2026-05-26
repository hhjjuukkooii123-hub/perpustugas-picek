<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'no_referensi',
        'user_id',
        'buku_id',
        'petugas_id',
        'tgl_pinjam',
        'tgl_kembali_jadwal',
        'tgl_kembali_aktual',
        'durasi',
        'status',
        'status_approval',
        'kondisi',
        'blocked',
        'block_reason',
        'catatan',
    ];

    protected $casts = [
        'tgl_pinjam'         => 'date',
        'tgl_kembali_jadwal' => 'date',
        'tgl_kembali_aktual' => 'date',
        'blocked'            => 'boolean',
    ];

    // ── Relasi ──────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    // ── Helper ──────────────────────────────────────────

    /**
     * Generate nomor referensi unik: PCK-2026-XXXX
     */
    public static function generateNoReferensi(): string
    {
        do {
            $ref = 'PCK-' . date('Y') . '-' . strtoupper(substr(uniqid(), -6));
        } while (self::where('no_referensi', $ref)->exists());

        return $ref;
    }

    public function isApproved(): bool
    {
        return $this->status_approval === 'approved';
    }

    public function isPending(): bool
    {
        return $this->status_approval === 'pending';
    }

    public function isRejected(): bool
    {
        return $this->status_approval === 'rejected';
    }
}