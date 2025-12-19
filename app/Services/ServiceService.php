<?php

namespace App\Services;

use App\Http\Resources\ServiceResource;
use App\Models\Service;

class ServiceService
{
    public function getServices()
    {
        $services = Service::with('company')
            ->whereNull('parent_id')
            ->whereRelation('company', 'code', '!=', 'EPG')
            ->orderBy('company_id')
            ->orderBy('id')
            ->get();

        $grouped = $services->groupBy(fn($item) => $item->company->slug);

        return $grouped->map(function ($items, $slug) {
            $company = $items->first()->company;

            return [
                'slug'         => $slug,
                'company_id'   => $company->id,
                'company_name' => $company->name,
                'services'     => ServiceResource::collection($items)->values(),
            ];
        })->values();
    }

    public function getAllServices(bool $withSubservice = false)
    {
        $services = Service::select('id', 'company_id', 'parent_id', 'title', 'description')
            ->with([
                'company:id,name,slug,image_path',
                ...($withSubservice ? ['subservices:id,parent_id,title,description'] : []),
            ])
            ->whereNull('parent_id')
            ->orderBy('company_id')
            ->orderBy('id')
            ->get();

        $grouped = $services
            ->filter(fn($item) => $item->company)
            ->groupBy(fn($item) => $item->company->slug);

        return $grouped->map(function ($items, $slug) use ($withSubservice) {
            $company = $items->first()->company;

            return [
                'slug'     => $slug,
                'name'     => $company->name,
                'image'    => $company->image_path ? asset('storage/' . $company->image_path) : null,
                'services' => $items->map(function ($service) use ($withSubservice) {
                    $data = [
                        'title'       => $service->title,
                        'description' => $service->description,
                    ];

                    if ($withSubservice) {
                        $data['subservices'] = $service->subservices
                            ->map(fn($sub) => [
                                'title'       => $sub->title,
                                'description' => $sub->description,
                            ])
                            ->values();
                    }

                    return $data;
                })->values(),
            ];
        })->values();
    }

    public function getServiceTitle(int $id)
    {
        return Service::find($id)->title;
    }
}
