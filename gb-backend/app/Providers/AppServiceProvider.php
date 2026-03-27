<?php

namespace App\Providers;

use App\Impl\CategoryImpl;
use App\Impl\DivisionImpl;
use App\Impl\ItemImpl;
use App\Services\CategoryService;
use App\Services\DivisionService;
use App\Services\ItemService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CategoryService::class, CategoryImpl::class);
        $this->app->bind(DivisionService::class, DivisionImpl::class);
        $this->app->bind(ItemService::class, ItemImpl::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
