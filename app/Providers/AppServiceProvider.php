<?php

namespace App\Providers;

use App\Services\GeminiService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Modules that contribute migrations and seeders to the shared database.
     * Add a new module name here and the rest is automatic.
     */
    private const MODULES = [
        'FoodNutrition',
        'FoodAffordability',
        'MealRecommendations',
        'NutritionAnalytics',
        'ProteinGap',
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(GeminiService::class, function () {
            return new GeminiService(
                apiKey: config('services.gemini.key'),
                apiUrl: config('services.gemini.url'),
                timeout: (int) config('services.gemini.timeout'),
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureModels();
        $this->configureUrl();
        $this->loadModuleMigrations();
    }

    // -------------------------------------------------------------------------

    /**
     * Tell Laravel where to find each module's migrations.
     *
     * All module migrations live under database/modules/{ModuleName}/migrations/
     * and run as part of the standard `php artisan migrate` command alongside
     * the core migrations in database/migrations/.
     */
    private function loadModuleMigrations(): void
    {
        foreach (self::MODULES as $module) {
            $path = database_path("modules/{$module}/migrations");

            if (is_dir($path)) {
                $this->loadMigrationsFrom($path);
            }
        }
    }

    /**
     * Harden Eloquent defaults for the whole application.
     *
     * shouldBeStrict() activates three guards in one call:
     * - Throws on lazy-loaded relationships (forces explicit eager-loading)
     * - Throws on mass-assignment of columns not in $fillable
     * - Throws on access to attributes not returned by the query
     *
     * Strict mode is active outside production only — loud in dev, permissive
     * in production so a misconfigured query doesn't take the app down.
     */
    private function configureModels(): void
    {
        Model::shouldBeStrict(! app()->isProduction());
    }

    /**
     * Force HTTPS in production so every generated URL and redirect is secure.
     */
    private function configureUrl(): void
    {
        if (app()->isProduction()) {
            URL::forceScheme('https');
        }
    }
}
