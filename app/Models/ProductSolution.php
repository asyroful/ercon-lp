<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ProductSolution extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image_path',
    ];

    public function brands()
    {
        return $this->hasMany(ProductBrand::class);
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_product_solutions')
            ->withPivot('is_featured')
            ->withTimestamps();
    }

    public function featuredProjects()
    {
        return $this->projects()->wherePivot('is_featured', 1);
    }

    public function companies()
    {
        return $this->belongsToMany(Company::class, 'product_companies')
            ->withTimestamps();
    }

    protected static function booted()
    {
        static::saving(function ($solution) {
            if ($solution->isDirty('name')) {
                $baseSlug = Str::slug($solution->name);

                $existsCount = ProductSolution::where('slug', 'LIKE', $baseSlug . '%')
                    ->where('id', '!=', $solution->id ?? 0)
                    ->count();

                $solution->slug = $existsCount ? $baseSlug . '-' . ($existsCount + 1) : $baseSlug;
            }
        });
    }
}
