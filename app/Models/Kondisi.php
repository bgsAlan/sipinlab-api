<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kondisi extends Model
{
    protected $table = "kondisi";

    protected $fillable = ["nama", "deskripsi"];

    public function alat(): HasMany
    {
        return $this->hasMany(Alat::class);
    }
}
