<?php

namespace App\Services;

use App\Models\Company;
use App\Models\CompanyDetail;
use App\Models\Project;
use App\Models\Service;
use Vinkla\Hashids\Facades\Hashids;

class CompanyService
{
    public function getCompanyData(string $slug): array
    {
        return [
            'data'     => $this->getBySlug($slug),
            'services' => $this->getCompanyWithServices($slug),
            'featured_projects' => $this->getFeaturedProjects($slug)
        ];
    }

    public function getBySlug(string $slug)
    {
        return CompanyDetail::whereHas('company', function ($q) use ($slug) {
            $q->where('slug', $slug);
        })->first();
    }

    public function getCompanyWithServices(string $slug)
    {
        $company = Company::where('slug', $slug)->first(['id']);

        if (! $company) {
            return [];
        }

        $services = Service::where('company_id', $company->id)
            ->whereNull('parent_id')
            ->with(['subservices' => function ($q) {
                $q->select('id', 'parent_id', 'title', 'description');
            }])
            ->get(['id']);

        return $services
            ->flatMap(
                fn($service) =>
                $service->subservices->map(fn($sub) => [
                    'title'       => $sub->title,
                    'description' => $sub->description,
                ])
            )
            ->values();
    }

    public function getFeaturedProjects(string $slug)
    {
        return Project::query()
            ->select('projects.id', 'projects.name', 'projects.summary', 'projects.scale', 'projects.images')
            ->join('project_companies', 'project_companies.project_id', '=', 'projects.id')
            ->join('companies', 'companies.id', '=', 'project_companies.company_id')
            ->where('companies.slug', $slug)
            ->where('project_companies.is_featured', 1)
            ->orderBy('projects.id')
            ->get()
            ->map(function ($project) {
                $firstImage = null;
                if (is_array($project->images) && count($project->images)) {
                    $firstImage = asset('storage/' . $project->images[0]);
                }

                return [
                    'id'      => Hashids::encode($project->id),
                    'name'    => $project->name,
                    'summary' => $project->summary,
                    'scale' => $project->scale,
                    'image'  => $firstImage
                ];
            });
    }
}
