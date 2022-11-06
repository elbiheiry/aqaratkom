<?php


namespace Modules\Auth;

use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Finder\Finder;

class ModuleProvider extends ServiceProvider
{
    public function boot()
    {

        $this->loadMigrationsFrom(__DIR__ . '/migrations');
    }
    /**
     * Register bindings in the container.
     *
     * @return void
     */
    public function register()
    {
        $this->app->register(RouterServiceProvider::class);

        if (File::exists(__DIR__ . "/configs")) {
            foreach (Finder::create()->in(__DIR__ . '/configs')->name('*.php') as $file) {
                $this->mergeConfigFrom($file->getRealPath(), basename($file->getRealPath(), '.php'));
            }
        }
        $this->loadViewsFrom(__DIR__ . '/views', 'auth');
    }
}
