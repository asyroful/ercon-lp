<?php

namespace App\Services;

use App\Enums\ProjectEnums;
use App\Models\BuildingType;
use App\Models\Client;
use App\Models\Company;
use App\Models\ProductSolution;
use App\Models\Project;
use Vinkla\Hashids\Facades\Hashids;

class ProjectService
{
    public function getProjects($request)
    {
        $query = Project::query()
            ->select([
                'id',
                'building_type_id',
                'name',
                'short_desc',
                'scale',
                'location',
                'year',
                'images',
                'is_maintenance',
            ])
            ->with([
                'buildingType:id,name',
                'companies:id,name',
                'productSolutions:id,name'
            ]);

        if (!empty($request->building_types)) {
            $query->whereIn('building_type_id', $request->building_types);
        }

        if (!empty($request->companies)) {
            $query->whereHas('companies', function ($q) use ($request) {
                $q->whereIn('companies.id', $request->companies);
            });
        }

        if (!empty($request->maintenance)) {
            $query->whereIn('is_maintenance', $request->maintenance);
        }

        if ($request->filled('product_solution')) {
            if ($request->product_solution === 'general') {
                $query->doesntHave('productSolutions');
            } else {
                $query->whereHas('productSolutions', function ($q) use ($request) {
                    $q->where('product_solutions.id', $request->product_solution);
                });
            }
        }

        if ($request->filled('search')) {
            $search = strtolower(trim($request->search));
            $searchNoSpace = str_replace(' ', '', $search);

            $query->where(function ($q) use ($search, $searchNoSpace) {
                $q->where('short_desc', 'LIKE', "%{$search}%")
                    ->orWhereRaw("REPLACE(short_desc, ' ', '') LIKE ?", ["%{$searchNoSpace}%"])
                    ->orWhereRaw("? LIKE CONCAT(short_desc, '%')", [$search]);
            });
        }

        $query->orderByDesc('year');

        $paginated = $query->paginate($request->per_page ?? 10);
        $paginated->setCollection(
            $paginated->getCollection()->map(function ($project) {
                $image = null;
                if (is_array($project->images) && count($project->images)) {
                    $image = asset('storage/' . $project->images[0]);
                }

                return [
                    'id'       => Hashids::encode($project->id),
                    'name'     => $project->name,
                    'scale'    => $project->scale,
                    'location' => $project->location,
                    'image'    => $image,
                ];
            })
        );

        return $paginated;
    }

    public function getAllSummary()
    {
        $totalProjects = Project::count();
        $totalClients  = Client::count();
        $totalYears    = now()->year - 1995;

        $projects = Project::select('id', 'name', 'year', 'area', 'images')
            ->whereNotNull('area')
            ->orderByDesc('year')
            ->get();

        $areas = $projects
            ->groupBy('area')
            ->map(function ($group) {
                return [
                    'total'  => $group->count(),
                    'latest' => $group->take(3)->map(function ($project) {
                        $firstImage = null;
                        if (is_array($project->images) && count($project->images)) {
                            $firstImage = asset('storage/' . $project->images[0]);
                        }

                        return [
                            'id'    => Hashids::encode($project->id),
                            'name'  => $project->name,
                            'image' => $firstImage,
                        ];
                    })->values()
                ];
            });

        $featured = Project::where('is_featured', 1)
            ->select('id', 'name', 'images', 'year', 'location', 'scale', 'summary')
            ->orderByDesc('year')
            ->get()
            ->map(function ($project) {
                $firstImage = null;
                if (is_array($project->images) && count($project->images)) {
                    $firstImage = asset('storage/' . $project->images[0]);
                }

                return [
                    'id'    => Hashids::encode($project->id),
                    'name'  => $project->name,
                    'scale'  => $project->scale,
                    'summary'  => $project->summary,
                    'location'  => $project->location,
                    'image' => $firstImage,
                ];
            });

        return [
            'summary' => [
                'total_projects' => $totalProjects,
                'total_clients'  => $totalClients,
                'total_years'    => $totalYears,
            ],
            'areas' => $areas,
            'featured' => $featured,
        ];
    }

    public function getOngoingProjects()
    {
        $projects = Project::where('status', 'ongoing')
            ->orderByDesc('year')
            ->get([
                'id',
                'name',
                'location',
                'year',
                'scale',
                'summary',
                'images'
            ])
            ->map(function ($project) {
                $firstImage = null;
                if (is_array($project->images) && count($project->images)) {
                    $firstImage = asset('storage/' . $project->images[0]);
                }

                return [
                    'id'    => Hashids::encode($project->id),
                    'name'  => $project->name,
                    'scale'  => $project->scale,
                    'summary'  => $project->summary,
                    'location'  => $project->location,
                    'image' => $firstImage,
                ];
            });

        return $projects;
    }

    public function getFilters()
    {
        return [
            'building_types' => BuildingType::select('id', 'name')
                ->orderBy('name')
                ->get(),

            'solutions' => ProductSolution::select('id', 'name')
                ->orderBy('name')
                ->get(),

            'companies' => Company::select('id', 'name')
                ->where('code', '!=', 'EPG')
                ->orderBy('id', 'asc')
                ->get(),
        ];
    }

    public function getProjectDetail($id)
    {
        $project = Project::with([
            'buildingType',
            'companies',
            'productSolutions'
        ])->find($id);

        if (!$project) {
            return null;
        }

        $images = [];
        if (is_array($project->images) && count($project->images)) {
            $images = collect($project->images)->map(function ($img) {
                return asset('storage/' . $img);
            })->toArray();
        }

        return [
            'id'             => Hashids::encode($project->id),
            'name'           => $project->name,
            'status'         => $project->status,
            'summary'        => $project->summary,
            'details'        => $project->details,
            'client'         => $project->client,
            'scale'          => $project->scale,
            'location'       => $project->location . ', ' . ProjectEnums::areas()[$project->area],
            'year'           => $project->year,
            'scope_of_works' => $project->scope_of_works,
            'images'         => $images,
            'building_type'  => $project->buildingType ? $project->buildingType->name : null,
            'companies'      => $project->companies->map(function ($company) {
                return [
                    'slug'   => $company->slug,
                    'name' => $company->name,
                ];
            }),
            'product_solutions' => $project->productSolutions->map(function ($solution) {
                return [
                    'name' => $solution->name,
                    'slug' => $solution->slug,
                ];
            }),
            'related_projects' => $this->getRelatedProjects($project),
        ];
    }

    protected function getRelatedProjects($project)
    {
        $solutionIds = $project->productSolutions->pluck('id')->toArray();

        $query = Project::where('id', '!=', $project->id);

        if (empty($solutionIds)) {
            $query->doesntHave('productSolutions');
        } else {
            $query->whereHas('productSolutions', function ($q) use ($solutionIds) {
                $q->whereIn('product_solutions.id', $solutionIds);
            });
        }

        return $query->inRandomOrder()
            ->limit(3)
            ->get()
            ->map(function ($related) {
                $firstImage = null;
                if (is_array($related->images) && count($related->images)) {
                    $firstImage = asset('storage/' . $related->images[0]);
                }

                return [
                    'id'    => Hashids::encode($related->id),
                    'name'  => $related->name,
                    'image' => $firstImage,
                    'scale'  => $related->scale,
                    'summary'  => $related->summary,
                    'location'  => $related->location,
                ];
            });
    }
}
