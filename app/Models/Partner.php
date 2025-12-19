<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $fillable = [
        'logo_path',
        'description',
    ];

    public function companies()
    {
        return $this->belongsToMany(Company::class, 'partner_company')
            ->where('companies.code', '!=', 'EPG')
            ->withTimestamps()
            ->orderBy('companies.id', 'asc');
    }
}
