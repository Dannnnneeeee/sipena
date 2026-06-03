<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Guru extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'kode_guru', 'mata_pelajaran'];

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
        static::deleted(function (Guru $guru) {
            $guru->user()->delete();
        });
    }
    public static function generateKode(): string
    {
        $last = static::orderByDesc('id')->first();
        $nextNumber = $last ? ((int) substr($last->kode_guru, 1)) + 1 : 1;
        return 'G' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
