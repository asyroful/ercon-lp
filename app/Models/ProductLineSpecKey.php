<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductLineSpecKey extends Model
{    
    protected $table = 'product_line_spec_keys';

    protected $fillable = [
        'product_line_id',
        'name',
    ];

    public function line()
    {
        return $this->belongsTo(ProductLine::class);
    }

    public function specs()
    {
        return $this->hasMany(ProductClassificationSpec::class, 'product_line_spec_key_id');
    }
}
