<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductLineResource;
use App\Services\ProductLineService;

class ProductLineController extends Controller
{
    protected $service;

    public function __construct(ProductLineService $service)
    {
        $this->service = $service;
    }

    public function index($id)
    {
        $data = $this->service->getClassifications($id);

        return new ProductLineResource($data);
    }
}
