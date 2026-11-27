<?php

declare(strict_types=1);

namespace Larawell\Language\Providers;

use Larawell\Language\Languages;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

final class LanguageServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('language')
            ->hasConfigFile()
            ->hasTranslations()
            ->runsMigrations()
            ->hasMigrations([
                '2026_01_01_000001_create_languages_table',
                '2026_01_01_000002_seed_languages_table',
            ]);
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(Languages::class);
    }
}
