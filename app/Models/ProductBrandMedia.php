<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductBrandMedia extends Model
{
    protected $table = 'product_brand_medias';

    protected $fillable = [
        'product_brand_id',
        'type',
        'path',
        'url',
        'order',
    ];

    public function brand()
    {
        return $this->belongsTo(ProductBrand::class, 'product_brand_id');
    }
}
