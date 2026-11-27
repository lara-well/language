# Rules for AI agents: lara-well/language

- Primary key of `languages` is the BCP 47 tag with region (`char(5)`, `sk-SK`). Never add an auto-increment or ULID key. Foreign keys elsewhere are `language_id char(5)`.
- Read enabled languages through `Larawell\Language\Languages` (cached). Do not query `Language::where('enabled', true)` in request code.
- Data ships through idempotent migrations (`insertOrIgnore`), never seeders. Never edit `data/languages.php` by hand; change `bin/generate-data.php` and regenerate.
- Which languages are enabled is an application decision: the package ships all rows disabled.
- No user-facing text in code; translation keys in English under `language::`, files in `resources/lang/{en,sk}`.
- The service provider lives in `src/Providers/` (namespace `…\Providers`), like in every lara-well package.
- Before a commit: `composer test`, `composer analyse` (Larastan level 8), `composer format`.

## Repository and development
The package has its own repository, `https://github.com/lara-well/language`. Locally it sits in a `lara-well/` folder next to the applications that use it; they link `../lara-well/*` with a Composer path repository (symlink), and their CI clones the public repositories their `composer.lock` takes from that folder.

Run the checks here after `composer install` (the path repository `../*` finds the sibling lara-well packages): `composer test`, `composer analyse`, `composer format`. An application that links the package may run the suite on its own autoloader instead, so the folder needs no `vendor`.

Keep `version` in `composer.json` equal to the newest tag (`0.1.0` and `v0.1.0`): a path repository reads the version from the file, Packagist checks it against the tag. Raise both together with the changelog.
