# Kinderopvang Mirakel – WordPress site

This folder is the complete WordPress site for Kinderopvang Mirakel (built from the Figma file
**Mirakel web design (EN)**): WordPress core, the plugins and the custom theme `wp-content/themes/mirakel`.

Not in the repository: `wp-config.php` (database password and keys), `.htaccess`, `wp-content/uploads/`
(media) and logs. The pages are created by the theme's setup, so a fresh install needs no database import.

The static HTML version of the site is kept in `html-backup/` (on this computer, not in the repository).
It is the source the theme is generated from.

## What's in it

| Path | What it is |
| --- | --- |
| `wp-admin/`, `wp-includes/`, `*.php` | WordPress core (7.1.5) |
| `wp-content/plugins/contact-form-7/` | Contact Form 7 (for the site's forms; not wired up yet) |
| `wp-content/themes/mirakel/` | The custom theme (see below) |
| `html-backup/` | The static HTML site (source of the theme; local only) |
| `design-data/` | Figma frame map and the build tools (local only) |
| `dist/mirakel.zip` | The theme as an uploadable zip (local only) |

## Install

1. Put the files on a PHP 8+ server (or in XAMPP's `htdocs`), create an empty MySQL/MariaDB database.
2. Copy `wp-config-sample.php` to `wp-config.php`, fill in the database details and new keys
   (https://api.wordpress.org/secret-key/1.1/salt/), then open the site and run the WordPress installer.
3. In WP admin: Plugins → activate **Contact Form 7**; Appearance → Themes → activate **Mirakel Kinderopvang**.
4. **Appearance → Mirakel setup → Run setup**: creates the seven pages with their templates, sets Home as the
   front page and switches to pretty permalinks. Running it again only adds what is missing. (It also runs
   once automatically when the theme is first activated.)
5. Settings → Permalinks → save once if pretty URLs give a 404 (writes `.htaccess`).

To install only the theme on an existing WordPress, upload `dist/mirakel.zip` under
Appearance → Themes → Add New → Upload (about 36 MB; use FTP/SFTP if the host's upload limit is lower).

### This computer (XAMPP)

- Project folder: `D:\vishal\mirakel` (this folder). XAMPP serves it through the junction
  `C:\xampp\htdocs\mirakel` → `D:\vishal\mirakel` (same setup as bbq-chicken / blt-global).
- Site: http://localhost/mirakel/ – admin: http://localhost/mirakel/wp-admin/ (login in `.claude/wp-local-credentials.txt`)
- Static HTML site: `html-backup/` (preview `html-backup` in `.claude/launch.json`, http://localhost:5173/mirakel-home.html)
- Database `mirakel` on the local MariaDB (user `root`, no password – XAMPP default)
- Earlier experiments (WordPress Playground build, old converter, first HTML zip) are kept in `design-data/archive/`.
- Re-run the install/setup from the command line:
  `C:/xampp/php/php.exe design-data/tools/wp-install.php install` and `... wp-install.php setup`

## Pages

| Page | URL | Template |
| --- | --- | --- |
| Home | `/` | `front-page.php` → `templates/home.php` |
| Daycare | `/daycare/` | `page-templates/daycare.php` → `templates/daycare.php` |
| Location Bovenkerkerweg | `/location-bovenkerkerweg/` | `page-templates/location.php` → `templates/location.php` |
| What does it cost | `/costs/` | `page-templates/costs.php` → `templates/costs.php` |
| Careers | `/careers/` | `page-templates/careers.php` → `templates/careers.php` |
| About Mirakel | `/about/` | `page-templates/about.php` → `templates/about.php` |
| Vacancy | `/vacancy/` | `page-templates/vacancy.php` → `templates/vacancy.php` |

Pages can be renamed or moved; links between pages follow the page's template, not its slug.

## Theme structure

| Path (in `wp-content/themes/mirakel/`) | What it is |
| --- | --- |
| `templates/<page>.php` | Page content (the design's markup) |
| `templates/site-header.php`, `site-footer.php` | Vacancy ticker + header, footer |
| `page-templates/`, `front-page.php` | Thin WordPress templates that load the above |
| `header.php`, `footer.php`, `index.php`, `page.php`, `404.php` | WordPress wrappers and fallbacks |
| `inc/templates.php` | Page registry (template, slug, document title) |
| `inc/helpers.php` | `mirakel_url()`, `mirakel_asset()`, `mirakel_render()` … |
| `inc/assets.php` | Styles and scripts (shared + per page) |
| `inc/importer.php` | Appearance → Mirakel setup |
| `assets/css/` | `mirakel.css` (shared), `pages/<page>.css`, `wp.css` (WordPress-only rules) |
| `assets/js/` | `mirakel.js` (layout scaling, header, menus, motion), `pages/<page>.js` |
| `assets/img/<group>/`, `assets/svg/<group>/` | Photos and graphics, grouped per page (`shared` = header/footer/buttons) |
| `CONVERTING.md` | How the theme is generated from the HTML site (for developers) |

Breakpoints: five fixed layouts from Figma – 1920, 1440, 1024, 768 and 390 px – switched at the midpoints
(≥1680, 1232–1679, 896–1231, 579–895, <579) and scaled to the window width by `assets/js/mirakel.js`.
From 1024 down the header shows a burger menu.

## Rebuild the theme after changing the HTML site

```
node design-data/tools/build-theme.js
powershell -File design-data/tools/zip-theme.ps1
```

The first regenerates `wp-content/themes/mirakel/` from `html-backup/` (fixed theme files come from
`design-data/tools/theme-src/`); the second writes `dist/mirakel.zip`. Don't edit the generated theme files.

## Still to connect / confirm

- **Editable content:** texts and images are part of the templates; they can't be edited in WP admin yet.
- **Forms** (tour request, open application, vacancy application) validate and confirm in the browser only.
  Contact Form 7 is installed for wiring them up.
- **Menus:** the header and footer menus are fixed markup, not WordPress menus.
- Copy in [square brackets] is placeholder text from the design; the cost calculator's childcare-benefit
  figures are estimates to replace with the official 2027 numbers.
