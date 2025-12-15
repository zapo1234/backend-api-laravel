<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Repositories\Categorie\CategorieRepositoryInterface::class, \App\Repositories\Categorie\CategorieRepository::class);
        $this->app->bind(\App\Repositories\InvoiceModule\InvoiceModuleRepositoryInterface::class, \App\Repositories\InvoiceModule\InvoiceModuleRepository::class);
        //
        
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
