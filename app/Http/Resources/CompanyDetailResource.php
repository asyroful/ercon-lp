<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'hero_images'        => $this->hero_images,
            'hero_title'         => $this->hero_title,
            'hero_description'   => $this->hero_description,
            'profile_link'       => $this->profile_link,
            'has_custom_section' => $this->has_custom_section,
            'custom_image'       => $this->custom_image,
            'custom_title'       => $this->custom_title,
            'custom_description' => $this->custom_description,
        ];
    }
}
