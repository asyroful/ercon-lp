<?php

namespace App\Services;

use App\Models\ProductSolution;
use Vinkla\Hashids\Facades\Hashids;

class ProductSolutionService
{
    public function getProductSolutions($companySlug = null)
    {
        return ProductSolution::query()
            ->when($companySlug, function ($q) use ($companySlug) {
                $q->whereHas(
                    'companies',
                    fn($c) =>
                    $c->where('companies.slug', $companySlug)
                );
            })
            ->with('brands')
            ->orderBy('order')
            ->get();
    }

    public function getSolutionDetails($slug)
    {
        $productSolution = ProductSolution::where('slug', $slug)
            ->with(['brands', 'projects'])
            ->firstOrFail();

        $featuredProjects = $productSolution->featuredProjects->map(function ($project) {
            $image = null;

            if (!empty($project->images) && is_array($project->images)) {
                $image = asset('storage/' . $project->images[0]);
            }

            return [
                'id'      => Hashids::encode($project->id),
                'name'    => $project->name,
                'summary' => $project->summary,
                'image'   => $image,
            ];
        });

        return [
            'data' => $productSolution,
            'featured_projects' => $featuredProjects,
        ];
    }
}
