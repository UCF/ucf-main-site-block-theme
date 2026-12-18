# UCF Main Site Block Theme

A child theme of the [UCF WordPress Block Theme](https://github.com/UCF/ucf-wordpress-block-theme)
for the main [ucf.edu](https://www.ucf.edu/) site. It inherits every token, pattern, template
and behavior from the parent and adds only what is specific to ucf.edu.

> **Status: scaffold.** The child theme loads, enqueues its stylesheet after the parent's and
> builds clean. It adds nothing visible yet.

## Requirements

-   WordPress 6.5+ (tested to 7.0)
-   PHP 8.1+
-   Node 22+ (see `.nvmrc`)
-   Composer, for the PHP linter
-   **The parent theme, [`ucf-wordpress-block-theme`](https://github.com/UCF/ucf-wordpress-block-theme),
    installed in the same `themes/` directory.** WordPress will not activate this theme without it.

## Quick start

```bash
nvm use
npm install
composer install
npm run build
```

`npm run build` compiles `src/scss/main-site.scss` to `build/css/main-site.css`. **`build/` is
committed** so the theme deploys without a build step; rebuild and commit it with any change
under `src/`.

For a local WordPress to develop against (Docker required; installs the parent from GitHub):

```bash
npm run env:start
```

## Scripts

| Command                | Does                                                         |
| ---------------------- | ------------------------------------------------------------ |
| `npm run build`        | Compile the stylesheet. Run before committing `src/` changes |
| `npm run watch`        | Recompile the stylesheet on change (expanded, for debugging) |
| `npm run lint:js`      | ESLint                                                       |
| `npm run lint:css`     | Stylelint                                                    |
| `npm run lint:php`     | PHPCS (WordPress standard)                                   |
| `npm run lint:version` | `style.css` and `package.json` versions agree                |
| `npm run format`       | Prettier, write                                              |
| `npm run format:check` | Prettier, check only                                         |

## Where things live

```
functions.php          Loader only. Never append to it
style.css              WordPress theme header: name, version, parent (Template:)
theme.json             Overrides merged over the parent's theme.json. Empty to start
includes/main-site/    Child PHP, one topic per file
src/scss/              The child stylesheet, compiled to build/css/main-site.css
build/                 Compiled output. Committed; never hand-edited
tools/                 Build and check scripts
```

Templates, template parts and patterns all come from the parent. To change one for ucf.edu
only, add a file at the same path here (`templates/page.html`, `parts/header.html`,
`patterns/…`) and WordPress uses the child's copy.

## Working in a child theme

The parent's [docs/architecture.md](https://github.com/UCF/ucf-wordpress-block-theme/blob/main/docs/architecture.md)
governs this theme too: the token escalation ladder, the role layer, patterns never naming a
color, one topic per file in `includes/`. Read it before changing anything. Three things are
specific to the child:

-   **Reach for `theme.json` first.** The child's `theme.json` is merged over the parent's, so
    a palette or spacing change is a few lines here and needs no CSS.
-   **A child file at a parent path replaces the parent's file.** The parent loads its own
    files with `get_theme_file_path()`, which checks the child first. A child
    `includes/enqueue.php` or `build/css/main.css` would silently replace the parent's. That
    is why child PHP lives in `includes/main-site/` and the stylesheet builds to
    `main-site.css`. Only shadow a parent path on purpose.
-   **Prefix with `ucf_main_site`.** The parent owns `ucf_theme`; PHPCS enforces the child's
    prefix.

## Versioning

Bump `style.css` and `package.json` together; `npm run lint:version` checks they agree and
gates CI.

## Contributing

Want to report a bug or request a feature? See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

GPL-3.0-or-later. See [LICENSE](LICENSE).
