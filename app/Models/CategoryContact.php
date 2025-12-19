<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryContact extends Model
{
    protected $fillable = ['name'];

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }
}
