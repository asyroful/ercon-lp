<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductLine extends Model
{
    protected $fillable = [
        'product_brand_id',
        'name',
    ];

    public function brand()
    {
        return $this->belongsTo(ProductBrand::class, 'product_brand_id');
    }

    public function specKeys()
    {
        return $this->hasMany(ProductLineSpecKey::class);
    }

    public function classifications()
    {
        return $this->hasMany(ProductClassification::class);
    }

    public function productList()
    {
        return $this->belongsTo(ProductList::class, 'product_list_id');
    }
}
