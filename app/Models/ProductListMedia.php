<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductListMedia extends Model
{
    protected $table = 'product_list_medias';

    protected $fillable = [
        'product_list_id',
        'title',
        'type',
        'image_path',
        'url',
        'order',
    ];

    public function list()
    {
        return $this->belongsTo(ProductList::class, 'product_list_id');
    }
}
