<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductDetailResource;
use App\Services\ProductListService;

class ProductListController extends Controller
{
    protected ProductListService $productListService;

    public function __construct(ProductListService $service)
    {
        $this->productListService = $service;
    }

    public function index(Request $request)
    {
        $request->validate([
            'id'        => 'required|integer',
            'filter'    => 'nullable',
            'subfilter' => 'nullable',
            'page'      => 'nullable|integer',
            'sort'      => 'nullable|in:newest,oldest',
        ]);

        return $this->productListService->getProductList(
            $request->id,
            $request->filter,
            $request->subfilter,
            $request->sort,
        );
    }

    public function getDetails($slug)
    {
        $data = $this->productListService->getDetails($slug);
        
        return response()->json(new ProductDetailResource($data));
    }
}
