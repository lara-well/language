<?php

declare(strict_types=1);

namespace Larawell\Language\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Larawell\Language\Providers\LanguageServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    use RefreshDatabase;

    protected function getPackageProviders($app): array
    {
        return [LanguageServiceProvider::class];
    }
}
