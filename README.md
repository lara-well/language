# lara-well/language

Languages reference table for Laravel. Keys are BCP 47 tags with a region (`sk-SK`, `en-US`), so one column says both the language and the regional variant.

## Install
```bash
composer require lara-well/language
php artisan migrate
```
The migrations create `languages` and insert the reference rows (all disabled). Enable the languages of your application in your own migration:

```php
app(\Larawell\Language\Languages::class)->setEnabled(['sk-SK', 'en-US']);
```

## Usage
```php
use Larawell\Language\Languages;
use Larawell\Language\Rules\EnabledLanguage;

$languages = app(Languages::class);

$languages->enabled();                 // Collection<Language>, cached
$languages->isEnabled('sk-SK');        // true
$languages->match($request->header('Accept-Language', ''));  // "sk-SK"

$language = $languages->find('sk-SK');
$language->locale();                   // "sk"
$language->direction;                  // Direction::Ltr
$language->localizedName('en');        // "Slovak"

$request->validate(['language_id' => ['required', new EnabledLanguage]]);
```

Foreign keys in other tables are named `language_id` and typed `char(5)`.

## Data
`data/languages.php` is a snapshot generated from ICU by `php bin/generate-data.php`. Add a tag to the list in that script and regenerate; ship the change as a new migration.

## Testing
```bash
composer test && composer analyse && composer format
```
