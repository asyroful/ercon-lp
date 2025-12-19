<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Project;
use App\Models\CompanyDetail;
use App\Models\HomeSetting;
use Vinkla\Hashids\Facades\Hashids;

class HomeService
{
    public function getHomeData(): array
    {
        return [
            'backgrounds'     => HomeSetting::value('backgrounds'),
            'company_images'  => $this->getCompanyImages(),
            'projects'        => $this->getProjects(),
        ];
    }

    private function getCompanyImages()
    {
        return CompanyDetail::query()
            ->whereNotNull('hero_images')
            ->pluck('hero_images')
            ->flatten()
            ->filter()
            ->map(fn($path) => asset('storage/' . ltrim($path, '/')))
            ->values();
    }

    private function getProjects()
    {
        return Project::query()
            ->where('show_at_home', true)
            ->get(['id', 'name', 'summary', 'images'])
            ->map(function ($project) {
                $firstImage = null;
                if (is_array($project->images) && count($project->images)) {
                    $firstImage = asset('storage/' . $project->images[0]);
                }

                return [
                    'id'       => Hashids::encode($project->id),
                    'name'     => $project->name,
                    'summary'  => $project->summary,
                    'image'    => $firstImage,
                ];
            });
    }
}
