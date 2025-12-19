<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\CompanyDetailResource;
use App\Services\CompanyService;

class CompanyController extends Controller
{
    protected CompanyService $companyService;

    public function __construct(CompanyService $companyService)
    {
        $this->companyService = $companyService;
    }

    public function index($slug)
    {
        $data = $this->companyService->getCompanyData($slug);

        return response()->json([
            'data'     => new CompanyDetailResource($data['data']),
            'services' => $data['services'],
            'featured_projects' => $data['featured_projects'],
        ]);
    }
}
