<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'company_id',
        'parent_id',
        'type',
        'title',
        'description',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class)
            ->orderBy('companies.id', 'asc');
    }

    public function subServices()
    {
        return $this->hasMany(Service::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(Service::class, 'parent_id');
    }
}
