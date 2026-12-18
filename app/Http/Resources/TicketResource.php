<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'deskripsi' => $this->deskripsi,
            'status' => $this->status,
            'prioritas' => $this->prioritas ?? null,
            'kategori' => new CategoryResource($this->whenLoaded('category')),
            'pelapor' => $this->user?->name,
            'lampiran' => $this->lampiran,
            'created_at' => $this->created_at?->format('Y-m-d H:i'),
        ];
    }
}