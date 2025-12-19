<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ProductBrand extends Model
{
    protected $fillable = [
        'product_solution_id',
        'name',
        'short_desc',
        'description',
        'tagline',
        'tagline_desc',
        'logo_path',
        'image_path',
        'brochure_link',
    ];

    protected $casts = [
        'tagline_desc' => 'array',
    ];

    public function solution()
    {
        return $this->belongsTo(ProductSolution::class, 'product_solution_id');
    }

    public function advantages()
    {
        return $this->hasMany(ProductBrandAdvantage::class);
    }

    public function filters()
    {
        return $this->hasMany(ProductBrandFilter::class);
    }

    public function medias()
    {
        return $this->hasMany(ProductBrandMedia::class);
    }

    public function lines()
    {
        return $this->hasMany(ProductLine::class);
    }

    public function sections()
    {
        return $this->hasMany(ProductBrandSection::class)->orderBy('order');
    }

    protected static function booted()
    {
        static::saving(function ($brand) {
            if ($brand->isDirty('name')) {
                $brand->slug = Str::slug(Str::limit($brand->name, 50, ''));
            }
        });
    }
}
