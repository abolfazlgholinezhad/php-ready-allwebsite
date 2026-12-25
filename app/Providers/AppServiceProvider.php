<?php

namespace App\Providers;

use App\Support\Jalali;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Model::shouldBeStrict(! $this->app->isProduction());

        Carbon::macro('toJalali', function (string $format = 'Y/m/d', bool $persianDigits = false): string {
            return (string) Jalali::format($this, $format, $persianDigits);
        });

        Scramble::configure()
            ->withDocumentTransformers(function (OpenApi $openApi): void {
                $openApi->secure(
                    SecurityScheme::http('bearer')
                );
            });

        Gate::define('viewApiDocs', function ($user): bool {
            $adminEmail = config('app.admin_email');

            return is_string($adminEmail)
                && $adminEmail !== ''
                && strtolower($user->email) === strtolower($adminEmail);
        });
    }
}
