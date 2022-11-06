<?php

namespace Modules\Auth;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Route;

class RouterServiceProvider extends RouteServiceProvider
{
    protected $moduleNamespace = 'Modules\Auth\Http\Controllers\V1';
    protected $moduleAdminNamespace = 'Modules\Auth\Http\Controllers\Admin';
    protected $moduleVendorNamespace = 'Modules\Auth\Http\Controllers\Vendor';
    /**
     * Called before routes are registered.
     *
     * Register any model bindings or pattern based filters.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();
    }

    /**
     * Define the routes for the application.
     *
     * @return void
     */
    public function map()
    {
        $this->mapApiRoutes();

        $this->mapAdminRoutes();
        $this->mapVendorRoutes();
    }

    /**
     * Define the "admin" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapAdminRoutes()
    {
        Route::middleware(['web',])
            ->namespace($this->moduleAdminNamespace)
            ->prefix('admin')
            ->name('admin.')
            ->group(__DIR__ . '/routes/admin.php');
    }
    /**
     * Define the "vendor" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapVendorRoutes()
    {
        Route::middleware(['web'])
            ->namespace($this->moduleVendorNamespace)
            ->prefix('vendor')
            ->name('vendor.')
            ->group(__DIR__ . '/routes/vendor.php');
    }

    /**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapApiRoutes()
    {
        Route::prefix('api/v1')
            ->middleware(['api',])
            ->namespace($this->moduleNamespace)

            ->group(__DIR__ . '/routes/api.php');
    }
}