<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'biography' => $this->biography,
            'photo' => $this->photo ? url('storage/' . $this->photo) : null,
            'birth_date' => $this->birth_date?->format('d-m-Y'),
            'death_date' => $this->death_date?->format('d-m-Y'),
            'age' => $this->age,
            'is_alive' => $this->is_alive,
            'nationality' => $this->nationality,
            'website' => $this->website,
            // 'books' => BookResource::collection($this->whenLoaded('books')),
            'books_count' => $this->when($this->relationLoaded('books'), fn() => $this->books->count()),
            'created_at' => $this->created_at?->format('d-m-Y h:s:i'),
            'updated_at' => $this->updated_at?->format('d-m-Y h:s:i'),
        ];
    }
}
