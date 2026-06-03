<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'nis', 'kelas'];

    /** Atribut `nama` diambil dari user (sesuai Ketentuan C: siswa punya Nama). */
    public function getNamaAttribute(): ?string
    {
        return $this->user?->name;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function nilai(): HasMany
    {
        return $this->hasMany(Nilai::class);
    }
    protected static function booted(): void
    {
        static::deleted(function (Siswa $siswa) {
            $siswa->user()->delete();
        });
    }
    public static function generateNis(): string
    {
        $tahun = date('y'); // dua digit tahun, misal "26" untuk 2026
        $last = static::where('nis', 'like', $tahun . '%')->orderByDesc('id')->first();
        $nextNumber = $last ? ((int) substr($last->nis, 2)) + 1 : 1;
        return $tahun . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
