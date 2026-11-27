<?php

declare(strict_types=1);

namespace Larawell\Language;

use Illuminate\Contracts\Cache\Factory as CacheFactory;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Database\Eloquent\Collection;
use Larawell\Language\Models\Language;
use Locale;

/**
 * Read access to the languages reference table with a cached list of enabled languages.
 */
class Languages
{
    private const string CACHE_KEY = 'larawell.language.enabled';

    public function __construct(private readonly CacheFactory $cache) {}

    /**
     * Enabled languages ordered by sort and id.
     *
     * @return Collection<int, Language>
     */
    public function enabled(): Collection
    {
        /** @var list<array<string, mixed>> $rows */
        $rows = $this->store()->remember(
            self::CACHE_KEY,
            (int) config('language.cache.ttl', 86400),
            static fn (): array => Language::query()->enabled()->orderBy('sort')->orderBy('id')->get()->map->getAttributes()->all(),
        );

        return Language::hydrate($rows);
    }

    /**
     * @return list<string>
     */
    public function enabledIds(): array
    {
        return array_values($this->enabled()->map(static fn (Language $language): string => $language->id)->all());
    }

    public function isEnabled(string $id): bool
    {
        return in_array($id, $this->enabledIds(), true);
    }

    public function find(string $id): ?Language
    {
        return Language::query()->find($id);
    }

    /**
     * Enable exactly the given languages (in the given order) and disable all others.
     *
     * @param  list<string>  $ids
     */
    public function setEnabled(array $ids): void
    {
        Language::query()->whereNotIn('id', $ids)->where('enabled', true)->update(['enabled' => false]);

        foreach ($ids as $sort => $id) {
            Language::query()->whereKey($id)->update(['enabled' => true, 'sort' => $sort]);
        }

        $this->flush();
    }

    /**
     * Best enabled language for an Accept-Language header or a list of preferred tags.
     * Matches the full tag first ("sk-SK"), then the language only ("sk"), then the fallback.
     *
     * @param  string|list<string>  $preferred
     */
    public function match(string|array $preferred, ?string $fallback = null): ?string
    {
        $enabled = $this->enabledIds();
        $tags = is_array($preferred) ? $preferred : $this->parseAcceptLanguage($preferred);

        foreach ($tags as $tag) {
            $canonical = str_replace('_', '-', Locale::canonicalize($tag) ?: $tag);

            foreach ($enabled as $id) {
                if (strcasecmp($id, $canonical) === 0) {
                    return $id;
                }
            }

            $language = Locale::getPrimaryLanguage($tag);

            foreach ($enabled as $id) {
                if (Locale::getPrimaryLanguage($id) === $language) {
                    return $id;
                }
            }
        }

        return $fallback ?? ($enabled[0] ?? null);
    }

    public function flush(): void
    {
        $this->store()->forget(self::CACHE_KEY);
    }

    /**
     * @return list<string>
     */
    private function parseAcceptLanguage(string $header): array
    {
        $weighted = [];

        foreach (explode(',', $header) as $index => $part) {
            [$tag, $quality] = array_pad(explode(';q=', trim($part), 2), 2, '1');

            if ($tag === '' || $tag === '*') {
                continue;
            }

            $weighted[] = ['tag' => $tag, 'q' => (float) $quality, 'index' => $index];
        }

        usort($weighted, static fn (array $a, array $b): int => [$b['q'], $a['index']] <=> [$a['q'], $b['index']]);

        return array_column($weighted, 'tag');
    }

    private function store(): Repository
    {
        return $this->cache->store(config('language.cache.store'));
    }
}
