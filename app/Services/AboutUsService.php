<?php

namespace App\Services;

use App\Models\AboutUs;
use App\Models\Achievement;
use App\Models\Client;
use App\Models\Documentary;
use App\Models\Journey;
use App\Models\Partner;

class AboutUsService
{
    public function getAboutUs()
    {
        return [
            'vision' => AboutUs::value('vision'),
            'mission' => AboutUs::value('mission'),
        ];
    }

    public function getJourneys()
    {
        return Journey::select('title', 'description', 'year', 'image_path')
            ->orderBy('year', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn($item) => [
                'title' => $item->title,
                'description' => $item->description,
                'year' => $item->year,
                'image' => asset('storage/' . ltrim($item->image_path, '/')),
            ]);
    }

    public function getClients($companySlug = null)
    {
        return Client::when($companySlug, function ($q) use ($companySlug) {
            $q->whereHas(
                'companies',
                fn($c) =>
                $c->where('companies.slug', $companySlug)
            );
        })
            ->pluck('logo_path')
            ->filter()
            ->map(fn($logo) => asset('storage/' . ltrim($logo, '/')))
            ->values();
    }


    public function getPartners($companySlug = null)
    {
        return Partner::when($companySlug, function ($q) use ($companySlug) {
            $q->whereHas(
                'companies',
                fn($c) =>
                $c->where('companies.slug', $companySlug)
            );
        })
            ->select('description', 'logo_path')
            ->get()
            ->map(fn($item) => [
                'description' => $item->description,
                'logo' => asset('storage/' . ltrim($item->logo_path, '/')),
            ]);
    }

    public function getAchievements($companySlug = null)
    {
        return Achievement::when($companySlug, function ($q) use ($companySlug) {
            $q->whereHas(
                'companies',
                fn($c) =>
                $c->where('companies.slug', $companySlug)
            );
        })
            ->select('title', 'image_path')
            ->get()
            ->map(fn($item) => [
                'title' => $item->title,
                'image' => asset('storage/' . ltrim($item->image_path, '/')),
            ]);
    }

    public function getDocumentaries($tab = null)
    {
        return Documentary::when(
            $tab,
            fn($q) => $q->where('tab', $tab)
        )
            ->select('description', 'images')
            ->paginate(10);
    }
}
