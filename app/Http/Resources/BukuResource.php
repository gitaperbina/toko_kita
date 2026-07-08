<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BukuResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'judul' => $this->judul,
            'pengarang' => $this->pengarang,
            'tahun_terbit' => 'Tahun '.$this->tahun_terbit,
            'sinopsis' => $this->sinopsis,
        ];
    }
}