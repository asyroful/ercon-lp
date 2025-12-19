<?php

namespace App\Providers;

use App\Models\Achievement;
use App\Models\Client;
use App\Models\Company;
use App\Models\CompanyDetail;
use App\Models\Documentary;
use App\Models\Journey;
use App\Models\Partner;
use App\Models\ProductBrand;
use App\Models\ProductBrandMedia;
use App\Models\ProductClassification;
use App\Models\ProductList;
use App\Models\ProductListMedia;
use App\Models\ProductSolution;
use App\Models\Project;
use App\Observers\AchievementObserver;
use App\Observers\ClientObserver;
use App\Observers\CompanyDetailObserver;
use App\Observers\CompanyObserver;
use App\Observers\DocumentaryObserver;
use App\Observers\JourneyObserver;
use App\Observers\PartnerObserver;
use App\Observers\ProductBrandObserver;
use App\Observers\ProductBrandMediaObserver;
use App\Observers\ProductClassificationObserver;
use App\Observers\ProductListObserver;
use App\Observers\ProductListMediaObserver;
use App\Observers\ProductSolutionObserver;
use App\Observers\ProjectObserver;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (file_exists(base_path('routes/api.php'))) {
            Route::prefix('api')
                ->middleware('api')
                ->group(base_path('routes/api.php'));
        }

        ProductSolution::observe(ProductSolutionObserver::class);
        ProductBrand::observe(ProductBrandObserver::class);
        ProductBrandMedia::observe(ProductBrandMediaObserver::class);
        ProductClassification::observe(ProductClassificationObserver::class);
        ProductList::observe(ProductListObserver::class);
        ProductListMedia::observe(ProductListMediaObserver::class);
        Project::observe(ProjectObserver::class);
        Client::observe(ClientObserver::class);
        Partner::observe(PartnerObserver::class);
        Journey::observe(JourneyObserver::class);
        Achievement::observe(AchievementObserver::class);
        Documentary::observe(DocumentaryObserver::class);
        CompanyDetail::observe(CompanyDetailObserver::class);
        Company::observe(CompanyObserver::class);
    }
}
