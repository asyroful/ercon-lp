<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\ProjectService;
use Vinkla\Hashids\Facades\Hashids;

class ProjectController extends Controller
{
    protected ProjectService $projectService;

    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }

    public function show($id)
    {
        $decodedId = Hashids::decode($id);

        if (empty($decodedId)) {
            return response()->json(['message' => 'Project not found'], 404);
        }

        $data = $this->projectService->getProjectDetail($decodedId[0]);

        if (!$data) {
            return response()->json(['message' => 'Project not found'], 404);
        }

        return response()->json([
            'data' => $data,
        ]);
    }

    public function index(Request $request)
    {
        $data = $this->projectService->getProjects($request);

        return response()->json($data);
    }

    public function summary()
    {
        $data = $this->projectService->getAllSummary();

        return response()->json([
            'data' => $data,
        ]);
    }

    public function getOngoingProjects()
    {
        $data = $this->projectService->getOngoingProjects();

        return response()->json([
            'data' => $data,
        ]);
    }

    public function getFilters()
    {
        $data = $this->projectService->getFilters();

        return response()->json([
            'data'   => $data,
        ]);
    }
}
