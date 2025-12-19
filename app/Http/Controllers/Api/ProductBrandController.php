<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProductBrandService;

class ProductBrandController extends Controller
{
    protected ProductBrandService $productBrandService;

    public function __construct(ProductBrandService $productBrandService)
    {
        $this->productBrandService = $productBrandService;
    }

    public function index($slug)
    {
        $brand = $this->productBrandService->getBrand($slug);

        return response()->json($brand);
    }
}
