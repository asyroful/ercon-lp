<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductListFile extends Model
{
    protected $fillable = [
        'product_list_id',
        'name',
        'custom_name',
        'file_type',
        'link',
    ];

    public function list()
    {
        return $this->belongsTo(ProductList::class);
    }
}
