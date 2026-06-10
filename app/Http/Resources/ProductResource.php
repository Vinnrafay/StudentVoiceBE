<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
       return [
            'kode'  => $this->sku,
            'nama'  => $this->name,
            'harga' => 'Rp. ' . $this->price,
            'merek' => $this->brand,
            'stok'  => $this->stock,
            'kategori' => $this->category
       ];
    }
}
