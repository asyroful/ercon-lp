<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductBrandFilter extends Model
{
    protected $fillable = [
        'product_brand_id',
        'name',
        'sub_filters',
    ];

    protected $casts = [
        'sub_filters' => 'array',
    ];

    public function brand()
    {
        return $this->belongsTo(ProductBrand::class);
    }
}
