<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProductSolutionService;
use App\Http\Resources\ProductSolutionResource;
use Illuminate\Http\Request;

class ProductSolutionController extends Controller
{
    protected ProductSolutionService $service;

    public function __construct(ProductSolutionService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $solutions = $this->service->getProductSolutions($request->company);

        return ProductSolutionResource::collection($solutions);
    }

    public function getSolutionDetails($slug)
    {
        $data = $this->service->getSolutionDetails($slug);
        
        return response()->json([
            'data'     => new ProductSolutionResource($data['data']),
            'featured_projects' => $data['featured_projects'],
        ]);
    }
}
