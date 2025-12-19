<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductBrandSection extends Model
{
    protected $fillable = [
        'product_brand_id',
        'type',
        'content',
        'order'
    ];

    protected $casts = [
        'content' => 'array',
    ];

    public function brand()
    {
        return $this->belongsTo(ProductBrand::class);
    }
}
