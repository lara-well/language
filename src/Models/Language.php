<?php

declare(strict_types=1);

namespace Larawell\Language\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Larawell\Language\Enums\Direction;
use Larawell\Language\Languages;
use Locale;

/**
 * @property string $id BCP 47 tag with region, e.g. sk-SK
 * @property string $name
 * @property string $native_name
 * @property Direction $direction
 * @property bool $enabled
 * @property int $sort
 */
class Language extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['id', 'name', 'native_name', 'direction', 'enabled', 'sort'];

    protected static function booted(): void
    {
        static::saved(static fn () => app(Languages::class)->flush());
        static::deleted(static fn () => app(Languages::class)->flush());
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'direction' => Direction::class,
            'enabled' => 'boolean',
            'sort' => 'integer',
        ];
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopeEnabled(Builder $query): void
    {
        $query->where('enabled', true);
    }

    /**
     * Two-letter language code used by Laravel translations, e.g. "sk".
     */
    public function locale(): string
    {
        return Locale::getPrimaryLanguage($this->id) ?: $this->id;
    }

    /**
     * Two-letter region code, e.g. "SK".
     */
    public function region(): string
    {
        return Locale::getRegion($this->id) ?: '';
    }

    /**
     * Name of the language in the given locale, e.g. "slovenčina" for "sk".
     */
    public function localizedName(string $locale): string
    {
        return Locale::getDisplayLanguage($this->id, $locale) ?: $this->name;
    }
}
