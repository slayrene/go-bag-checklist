<?php

namespace App\Providers;

use App\Impl\CategoryImpl;
use App\Impl\DivisionImpl;
use App\Impl\GobagImpl;
use App\Impl\ItemImpl;
use App\Impl\PositionImpl;
use App\Impl\RoleImpl;
use App\Impl\SemesterImpl;
use App\Impl\UserImpl;
use App\Services\CategoryService;
use App\Services\DivisionService;
use App\Services\GobagService;
use App\Services\ItemService;
use App\Services\PositionService;
use App\Services\RoleService;
use App\Services\SemesterService;
use App\Services\UserService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use SocialiteProviders\Azure\Provider as AzureProvider;
use SocialiteProviders\Manager\SocialiteWasCalled;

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
        $this->app->bind(SemesterService::class, SemesterImpl::class);
        $this->app->bind(GobagService::class, GobagImpl::class);
        $this->app->bind(RoleService::class, RoleImpl::class);
        $this->app->bind(UserService::class, UserImpl::class);
        $this->app->bind(PositionService::class, PositionImpl::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(function (SocialiteWasCalled $event) {
            $event->extendSocialite('azure', AzureProvider::class);
        });
        
        Model::automaticallyEagerLoadRelationships();
        Model::preventLazyLoading(true);
        Model::unguard();
    }
}
