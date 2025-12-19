<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductLineResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return $this->classifications
            ->map(function ($c) {
                return [
                    'id'            => $c->id,
                    'name'          => $c->name,
                    'image_path'    => $c->image_path ? asset('storage/' . $c->image_path) : null,
                    'brochure_link' => $c->brochure_link,
                    'product_slug' => $c->productList?->slug,
                    'specs' => $c->specs->map(function ($spec) {
                        return [
                            'name'  => $spec->specKey?->name,
                            'value' => $spec->value,
                        ];
                    })->values()->toArray(),
                ];
            })
            ->values()
            ->toArray();
    }
}
