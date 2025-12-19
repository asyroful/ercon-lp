<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'category_contact_id',
        'company_id',
        'phone',
        'email',
        'address',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class)
            ->where('companies.code', '!=', 'EPG')
            ->orderBy('companies.id', 'asc');
    }

    public function categoryContact()
    {
        return $this->belongsTo(CategoryContact::class);
    }
}
