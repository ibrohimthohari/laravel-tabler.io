<?php

namespace App\Providers;

use App\Models\Setting;
use App\Repositories\MenuRepository;
use App\Services\Menu\MenuService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(MenuRepository::class);
        $this->app->singleton(MenuService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.app', 'layouts.partials.sidebar', 'layouts.partials.navbar'], function ($view) {
            $view->with('menuTree', getMenu());
        });

        try {
            $setting = Setting::where('key', '=', 'app_locale', 'and')->first();
            $locale = $setting ? $setting->value : null;
            if ($locale && in_array($locale, ['en', 'id'])) {
                App::setLocale($locale);
            }
        } catch (\Throwable $e) {
            //
        }
    }
}
