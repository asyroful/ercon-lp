<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductSolutionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'description' => $this->description,
            'image' => $this->image_path ? asset('storage/' . $this->image_path) : null,
            'brands' => $this->brands->map(fn($b) => [
                'slug' => $b->slug,
                'name' => $b->name,
                'short_desc' => $b->short_desc,
                'logo' => $b->logo_path
                    ? asset('storage/' . ltrim($b->logo_path, '/'))
                    : null,
                'image' => $b->image_path
                    ? asset('storage/' . ltrim($b->image_path, '/'))
                    : null,
            ]),
        ];
    }
}
