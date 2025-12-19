<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductListClassification extends Model
{
    protected $table = 'product_list_cls';

    protected $fillable = [
        'product_list_id',
        'product_classification_id',
    ];

    public function list()
    {
        return $this->belongsTo(ProductList::class, 'product_list_id');
    }

    public function classification()
    {
        return $this->belongsTo(ProductClassification::class, 'product_classification_id');
    }
}
