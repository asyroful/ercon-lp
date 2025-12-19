<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::create([
            'name' => 'EPCON PRIMA GUNA',
            'code' => 'EPG',
            'slug' => 'epcon-prima-guna',
            'image_path' => '',
        ]);

        Company::create([
            'name' => 'EPCON MULTI GUNA',
            'code' => 'EMG',
            'slug' => 'epcon-multi-guna',
            'image_path' => '',
        ]);

        Company::create([
            'name' => 'EPCON MITRA GUNA',
            'code' => 'ETG',
            'slug' => 'epcon-mitra-guna',
            'image_path' => '',
        ]);

        Company::create([
            'name' => 'EPCON GRAHA GUNA',
            'code' => 'EGG',
            'slug' => 'epcon-graha-guna',
            'image_path' => '',
        ]);

    }
}
