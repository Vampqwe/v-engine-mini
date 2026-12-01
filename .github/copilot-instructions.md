# Project instructions

- This is a small Apache/PHP static website. `index.php` is the front controller, `.htaccess` rewrites unmatched paths to it, `routes.json` maps canonical paths to files under `pages/`, and `route_aliases.json` maps legacy paths to canonical routes.
- For routing changes, update `routes.json` and `route_aliases.json` consistently. Use trailing-slash canonical paths in `routes.json` and preserve the direct-match-before-301 behavior in `index.php`.
- Keep every route target inside `pages/`. Do not weaken or bypass the `realpath()` containment and regular-file checks in `index.php`.
- Keep page content in `pages/`; do not move or rename a page file unless the corresponding route map is updated at the same time.
- Preserve the existing Russian UTF-8 HTML, metadata, navigation, and inline styling/JavaScript patterns. Keep changes to the relevant page rather than introducing a new framework or build system.
- For SEO-sensitive pages, preserve or update together: `<title>`, meta description, canonical link, Open Graph metadata, and `application/ld+json` structured data.
- For PHP, preserve `declare(strict_types=1)`, use safe JSON and path handling, and keep JSON request maps decodable.
- After PHP or routing changes, run `php -l index.php` and validate both JSON files with `php -r 'json_decode(file_get_contents("routes.json"), true, 512, JSON_THROW_ON_ERROR); json_decode(file_get_contents("route_aliases.json"), true, 512, JSON_THROW_ON_ERROR);'`.
- Validate every `routes.json` value resolves to an existing regular file under `pages/` and every `route_aliases.json` value is a key in `routes.json`. Report pre-existing discrepancies rather than silently normalizing unrelated data.
