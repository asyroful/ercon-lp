<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CareerResource;
use App\Http\Resources\CareerDetailResource;
use App\Models\Career;
use Vinkla\Hashids\Facades\Hashids;

class CareerController extends Controller
{
    public function index()
    {
        $careers = Career::with('company')
            ->active()
            ->orderByRaw('ISNULL(deadline), deadline ASC')
            ->orderBy('id', 'desc')
            ->get();

        return CareerResource::collection($careers);
    }

    public function show($slug)
    {
        $parts = explode('-', $slug);
        $hash = end($parts);

        $decoded = Hashids::decode($hash);
        abort_unless($decoded, 404);

        $career = Career::with('company')->findOrFail($decoded[0]);

        $otherJobs = Career::active()
            ->where('id', '!=', $career->id)
            ->inRandomOrder()
            ->take(2)
            ->get();

        return response()->json([
            'career' => new CareerDetailResource($career),
            'other_jobs' => CareerResource::collection($otherJobs),
        ]);
    }
}
