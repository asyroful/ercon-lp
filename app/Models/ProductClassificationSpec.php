<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductClassificationSpec extends Model
{
    protected $table = 'product_cls_specs';

    protected $fillable = [
        'product_classification_id',
        'product_line_spec_key_id',
        'value',
    ];

    public function classification()
    {
        return $this->belongsTo(ProductClassification::class, 'product_classification_id');
    }

    public function specKey()
    {
        return $this->belongsTo(ProductLineSpecKey::class, 'product_line_spec_key_id');
    }
}
