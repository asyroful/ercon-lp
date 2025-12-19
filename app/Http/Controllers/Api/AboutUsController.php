<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AboutUsService;
use App\Services\ServiceService;
use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    protected AboutUsService $aboutUsService;
    protected ServiceService $serviceService;

    public function __construct(AboutUsService $aboutUsService, ServiceService $serviceService)
    {
        $this->aboutUsService = $aboutUsService;
        $this->serviceService = $serviceService;
    }

    public function index()
    {
        return response()->json([
            'vision'   => $this->aboutUsService->getAboutUs()['vision'],
            'mission'  => $this->aboutUsService->getAboutUs()['mission'],
            'services' => $this->serviceService->getAllServices(true),
            'journeys' => $this->aboutUsService->getJourneys()
        ]);
    }

    public function getClients(Request $request)
    {
        return response()->json([
            'data' => $this->aboutUsService->getClients($request->company),
        ]);
    }

    public function getPartners(Request $request)
    {
        return response()->json([
            'data' => $this->aboutUsService->getPartners($request->company),
        ]);
    }

    public function getAchievements(Request $request)
    {
        return response()->json([
            'data' => $this->aboutUsService->getAchievements($request->company),
        ]);
    }

    public function getDocumentaries(Request $request)
    {
        return response()->json([
            'data' => $this->aboutUsService->getDocumentaries($request->tab),
        ]);
    }
}
