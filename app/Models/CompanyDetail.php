<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyDetail extends Model
{
    protected $fillable = [
        'company_id',
        'hero_images',
        'hero_title',
        'hero_description',
        'profile_link',
        'has_custom_section',
        'custom_image',
        'custom_title',
        'custom_description',
    ];

    protected $casts = [
        'hero_images' => 'array',
        'has_custom_section' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function projects()
    {
        return $this->company
            ? $this->company->projects()
            : collect();
    }
}
