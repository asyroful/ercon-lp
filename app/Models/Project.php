<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'building_type_id',
        'name',
        'short_desc',
        'summary',
        'client',
        'scale',
        'location',
        'area',
        'year',
        'scope_of_works',
        'images',
        'details',
        'status',
        'is_maintenance',
        'is_featured',
        'show_at_home',
    ];

    protected $casts = [
        'images' => 'array',
        'is_maintenance' => 'boolean',
        'is_featured' => 'boolean',
        'show_at_home' => 'boolean',
        'year' => 'integer',
    ];

    public function buildingType()
    {
        return $this->belongsTo(BuildingType::class, 'building_type_id');
    }

    public function companies()
    {
        return $this->belongsToMany(Company::class, 'project_companies')
            ->withPivot('is_featured')
            ->withTimestamps()
            ->orderBy('companies.id', 'asc');
    }

    public function productSolutions()
    {
        return $this->belongsToMany(ProductSolution::class, 'project_product_solutions')
            ->withPivot('is_featured')
            ->withTimestamps();
    }
}
