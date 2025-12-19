<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'logo_path',
    ];

    public function companies()
    {
        return $this->belongsToMany(Company::class)
            ->where('companies.code', '!=', 'EPG')
            ->withTimestamps()
            ->orderBy('companies.id', 'asc');
    }
}
