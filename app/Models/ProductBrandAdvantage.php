<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductBrandAdvantage extends Model
{
    protected $fillable = [
        'product_brand_id',
        'title',
        'description',
    ];

    public function brand()
    {
        return $this->belongsTo(ProductBrand::class);
    }
}
