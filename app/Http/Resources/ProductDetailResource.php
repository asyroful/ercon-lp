<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'description' => $this->description,
            'details' => $this->details,
            'images' => $this->images,
            'solution' => $this->brand?->solution?->only(['name', 'slug']),
            'brand' => $this->brand?->only(['name', 'slug']),
            'files' => $this->files->map(fn($f) => [
                'name' => $f->name,
                'custom_name' => $f->custom_name,
                'file_type' => $f->file_type,
                'link' => $f->link,
            ]),
            'medias' => $this->medias->map(fn($m) => [
                'title' => $m->title,
                'type' => $m->type,
                'image_path' => $m->image_path,
                'url' => $m->url,
            ]),
        ];
    }
}
