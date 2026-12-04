<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KondisiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "nama" => $this->nama,
            "deskripsi" => $this->deskripsi,
            "jumlah_alat" => $this->whenCounted("alat"),
        ];
    }
}
