<?php

namespace App\Services;

use App\Models\ProductList;

class ProductListService
{
    public function getProductList($brandId, $filter = null, $subfilter = null, $sort = 'newest')
    {
        $query = ProductList::query()
            ->where('product_brand_id', $brandId);

        if (!empty($filter)) {
            $query->where('product_brand_filter_id', $filter);
        }

        if (!empty($subfilter)) {
            $query->whereJsonContains('sub_filters', $subfilter);
        }

        $sortDirection = $sort === 'oldest' ? 'asc' : 'desc';
        $query->orderBy('created_at', $sortDirection);

        $paginated = $query->paginate(10);

        if ($paginated->isEmpty()) {
            return [
                'data' => [],
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'total' => 0,
            ];
        }

        $mapped = $paginated->getCollection()->map(function ($product) {
            return [
                'id'          => $product->id,
                'name'        => $product->name,
                'slug'        => $product->slug,
                'short_desc'  => $product->short_desc,
                'description' => $product->description,
                'details'     => $product->details,
                'image'       => $product->images[0] ?? null,
                'sub_filters' => $product->sub_filters,
            ];
        });

        $paginated->setCollection($mapped);

        return $paginated;
    }

    public function getDetails($slug)
    {
        $product = ProductList::where('slug', $slug)
            ->with(['brand','medias', 'files'])
            ->firstOrFail();

        return $product;
    }
}
