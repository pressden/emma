# Emma

Emma is a block-based parent theme for WordPress. It's built for full-site editing: settings and styles live in `theme.json`, templates and parts are block markup, and child themes extend it through `theme.json`, patterns and templates rather than PHP overrides.

## Requirements

WordPress 7.2 or later, PHP 8.4 or later.

## Structure

- `theme.json`: global settings and styles (palette, type scale, spacing presets, layout sizes).
- `templates/`, `parts/`: block templates and template parts. Most are one-line delegates to a pattern.
- `patterns/`: the markup behind the templates (`hidden-*`, not shown in the inserter) and insertable patterns.
- `inc/`: PHP for enqueues, block bindings and CSS lazy loading.

Site behavior that isn't presentation (emoji removal, excluding Yoast noindex posts from search) lives in the companion plugin, [Emma Essentials](https://github.com/pressden/emma-essentials).
- `css/`: SCSS sources and the compiled `theme.css`.

## Child themes

A child theme needs a `style.css` with `Template: emma` and, usually, a `theme.json` with only the settings it changes. To replace a parent pattern, including the ones behind templates, add a pattern with the same slug (for example `emma/hidden-404`) to the child's `patterns/` folder.

## Development

Requires PHP, Composer and Node.

```sh
composer install   # PHP coding standards (WPCS + PHPCompatibility)
npm install        # Sass and the WordPress CSS linter
```

| Command | What it does |
| --- | --- |
| `npm run build` | Compile SCSS to CSS. Commit the compiled files. |
| `npm run watch` | Rebuild CSS on change. |
| `composer lint` | Check PHP against the WordPress coding standards. |
| `composer lint:fix` | Fix what can be fixed automatically. |
| `npm run lint` | Check SCSS against the WordPress standards. |
| `npm run format` | Format SCSS. |

Work happens on `test`; changes go in through pull requests against it, then get promoted to `prod`.

## License

GPLv2 or later. See [LICENSE](LICENSE).
