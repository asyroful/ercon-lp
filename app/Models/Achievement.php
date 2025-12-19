<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'title',
        'image_path',
    ];

    public function companies()
    {
        return $this->belongsToMany(Company::class, 'achievement_company')
            ->where('companies.code', '!=', 'EPG')
            ->withTimestamps()
            ->orderBy('companies.id', 'asc');
    }
}
