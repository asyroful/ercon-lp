<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Vinkla\Hashids\Facades\Hashids;

class ProductList extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_brand_id',
        'product_brand_filter_id',
        'name',
        'short_desc',
        'description',
        'details',
        'sub_filters',
        'images',
    ];

    protected $casts = [
        'sub_filters' => 'array',
        'images' => 'array',
    ];

    public function brand()
    {
        return $this->belongsTo(ProductBrand::class, 'product_brand_id');
    }

    public function filter()
    {
        return $this->belongsTo(ProductBrandFilter::class, 'product_brand_filter_id');
    }

    public function medias()
    {
        return $this->hasMany(ProductListMedia::class)->orderBy('order');
    }

    public function files()
    {
        return $this->hasMany(ProductListFile::class);
    }

    protected static function booted()
    {
        static::created(function ($model) {
            $model->slug = Str::slug(Str::limit($model->name, 50, '')) . '-' . Hashids::encode($model->id);
            $model->saveQuietly();
        });

        static::saving(function ($model) {
            if ($model->isDirty('name')) {
                $model->slug = Str::slug(Str::limit($model->name, 50, '')) . '-' . Hashids::encode($model->id);
            }

            if (empty($model->filter?->sub_filters)) {
                $model->sub_filters = [];
            }
        });
    }
}
