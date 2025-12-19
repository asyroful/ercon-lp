<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductClassification extends Model
{
    protected $fillable = [
        'product_line_id',
        'name',
        'image_path',
        'brochure_link',
        'product_list_id',
    ];

    public function line()
    {
        return $this->belongsTo(ProductLine::class, 'product_line_id');
    }

    public function specs()
    {
        return $this->hasMany(ProductClassificationSpec::class, 'product_classification_id');
    }

    public function productList()
    {
        return $this->belongsTo(ProductList::class, 'product_list_id');
    }
}
