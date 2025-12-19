<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Company extends Model
{
    protected $fillable = [
        'name',
        'code',
        'image_path'
    ];

    public function careers()
    {
        return $this->hasMany(Career::class);
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_companies')
            ->withPivot('is_featured')
            ->withTimestamps();
    }

    public function productSolutions()
    {
        return $this->belongsToMany(ProductSolution::class, 'product_companies')
            ->withTimestamps();
    }

    public function clients()
    {
        return $this->belongsToMany(Client::class)->withTimestamps();
    }

    public function partners()
    {
        return $this->belongsToMany(Partner::class)->withTimestamps();
    }

    public function achievements()
    {
        return $this->belongsToMany(Achievement::class)->withTimestamps();
    }

    protected static function booted()
    {
        static::saving(function ($company) {
            if ($company->isDirty('name')) {
                $company->slug = Str::slug($company->name);
            }
        });
    }
}
