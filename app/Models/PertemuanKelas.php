<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PertemuanKelas extends Model
{
    protected $table = 'pertemuan_kelas';

    protected $fillable = ['kelas_id', 'pertemuan_ke', 'tanggal', 'jam_mulai', 'jam_selesai', 'is_terbuka'];

    protected $casts = ['tanggal' => 'date', 'is_terbuka' => 'boolean'];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'pertemuan_id');
    }
}
