<?php

use App\Http\Controllers\Api\AboutUsController;
use App\Http\Controllers\Api\CareerController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\ProductBrandController;
use App\Http\Controllers\Api\ProductLineController;
use App\Http\Controllers\Api\ProductListController;
use App\Http\Controllers\Api\ProductSolutionController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\DownloadController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api', 'throttle:60,1'])->group(function () {
    Route::get('/address', [ContactController::class, 'addresses']);

    Route::prefix('about-us')->group(function () {
        Route::get('/', [AboutUsController::class, 'index'])->name('aboutUs.index');
        Route::get('/clients', [AboutUsController::class, 'getClients'])->name('aboutUs.getClients');
        Route::get('/partners', [AboutUsController::class, 'getPartners'])->name('aboutUs.getPartners');
        Route::get('/achievements', [AboutUsController::class, 'getAchievements'])->name('aboutUs.getAchievements');
        Route::get('/documentaries', [AboutUsController::class, 'getDocumentaries'])->name('aboutUs.getDocumentaries');
    });

    Route::prefix('careers')->group(function () {
        Route::get('/', [CareerController::class, 'index'])->name('careers.index');
        Route::get('/{slug}', [CareerController::class, 'show'])->name('careers.show');
    });

    Route::prefix('company')->group(function () {
        Route::get('/{slug}', [CompanyController::class, 'index'])->name('company.index');
    });

    Route::prefix('contacts')->group(function () {
        Route::get('/categories', [ContactController::class, 'categories']);
        Route::get('/', [ContactController::class, 'index'])->name('contacts.index');
        Route::post('/send', [ContactController::class, 'send']);
    });

    Route::prefix('home')->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('home.index');
    });

    Route::prefix('product')->group(function () {
        Route::get('/solutions', [ProductSolutionController::class, 'index']);
        Route::get('/solutions/{slug}', [ProductSolutionController::class, 'getSolutionDetails']);
        Route::get('/brands/{slug}', [ProductBrandController::class, 'index']);
        Route::get('/lines/{id}', [ProductLineController::class, 'index']);
        Route::get('/lists', [ProductListController::class, 'index']);
        Route::get('/detail/{slug}', [ProductListController::class, 'getDetails']);
        Route::get('/download-file', [DownloadController::class, 'downloadFile']);
    });

    Route::prefix('project')->group(function () {
        Route::get('/', [ProjectController::class, 'summary']);
        Route::get('/ongoing', [ProjectController::class, 'getOngoingProjects']);
        Route::get('/filters', [ProjectController::class, 'getFilters']);
        Route::post('/lists', [ProjectController::class, 'index']);
        Route::get('/{id}', [ProjectController::class, 'show']);
    });

    Route::prefix('services')->group(function () {
        Route::get('/', [ServiceController::class, 'index'])->name('services.index');
        Route::get('/all-services', [ServiceController::class, 'getAllServices'])->name('services.all');
    });
});
