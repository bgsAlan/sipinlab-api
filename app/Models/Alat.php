<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alat extends Model
{
    protected $table = "alat";

    protected $fillable = [
        "kategori_id",
        "kondisi_id",
        "kode",
        "nama",
        "merek",
        "lokasi",
        "jumlah_total",
        "jumlah_tersedia",
        "kondisi",
        "keterangan",
    ];

    protected function casts(): array
    {
        return [
            "jumlah_total" => "integer",
            "jumlah_tersedia" => "integer",
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function kondisi(): BelongsTo
    {
        return $this->belongsTo(Kondisi::class);
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }
}
