<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Larawell\Language\Enums\Direction;
use Larawell\Language\Languages;
use Larawell\Language\Models\Language;
use Larawell\Language\Rules\EnabledLanguage;

it('ships the reference languages disabled by default', function (): void {
    expect(Language::query()->count())->toBeGreaterThan(30)
        ->and(Language::query()->enabled()->count())->toBe(0);

    $slovak = Language::query()->findOrFail('sk-SK');

    expect($slovak->native_name)->toBe('Slovenčina')
        ->and($slovak->direction)->toBe(Direction::Ltr)
        ->and($slovak->locale())->toBe('sk')
        ->and($slovak->region())->toBe('SK')
        ->and(Language::query()->findOrFail('ar-SA')->direction)->toBe(Direction::Rtl);
});

it('enables languages in the given order and caches the list', function (): void {
    $languages = app(Languages::class);
    $languages->setEnabled(['sk-SK', 'en-US']);

    expect($languages->enabledIds())->toBe(['sk-SK', 'en-US']);

    DB::enableQueryLog();
    $languages->enabled();
    $languages->isEnabled('sk-SK');
    expect(DB::getQueryLog())->toBeEmpty();

    $languages->setEnabled(['en-US']);
    expect($languages->enabledIds())->toBe(['en-US']);
});

it('flushes the cache when a language is saved', function (): void {
    $languages = app(Languages::class);
    $languages->setEnabled(['sk-SK']);
    expect($languages->isEnabled('cs-CZ'))->toBeFalse();

    Language::query()->findOrFail('cs-CZ')->update(['enabled' => true]);

    expect($languages->isEnabled('cs-CZ'))->toBeTrue();
});

it('matches the Accept-Language header to an enabled language', function (string $header, ?string $expected): void {
    $languages = app(Languages::class);
    $languages->setEnabled(['sk-SK', 'en-US']);

    expect($languages->match($header))->toBe($expected);
})->with([
    'exact tag' => ['en-US,en;q=0.9', 'en-US'],
    'language only' => ['sk', 'sk-SK'],
    'other region of the language' => ['en-GB,sk;q=0.5', 'en-US'],
    'quality order' => ['de;q=0.9,en;q=0.8,sk;q=0.95', 'sk-SK'],
    'unknown falls back to the first enabled' => ['ja-JP', 'sk-SK'],
]);

it('validates enabled languages', function (): void {
    app(Languages::class)->setEnabled(['sk-SK']);

    expect(Validator::make(['l' => 'sk-SK'], ['l' => new EnabledLanguage])->passes())->toBeTrue()
        ->and(Validator::make(['l' => 'en-US'], ['l' => new EnabledLanguage])->passes())->toBeFalse()
        ->and(Validator::make(['l' => ['x']], ['l' => new EnabledLanguage])->passes())->toBeFalse();
});

it('can run the data migration twice', function (): void {
    $count = Language::query()->count();
    $migration = require __DIR__.'/../../database/migrations/2026_01_01_000002_seed_languages_table.php';
    $migration->up();

    expect(Language::query()->count())->toBe($count);
});
