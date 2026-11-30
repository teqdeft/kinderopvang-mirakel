# How this theme is made

The theme is **generated** from the static HTML site in `html-backup/` by
`design-data/tools/build-theme.js` (both kept on the development machine, outside the repository).
Edit the HTML site, then rebuild; don't edit generated files by hand.

```
node design-data/tools/build-theme.js
powershell -File design-data/tools/zip-theme.ps1      # dist/mirakel.zip
```

## What is generated, what is fixed

| Theme file | Comes from |
| --- | --- |
| `templates/<key>.php` | the page's sections in `html-backup/<page>.html` |
| `templates/site-header.php` | the vacancy ticker + `<header class="header">` (first page) |
| `templates/site-footer.php` | `<footer class="sec footer">` (first page) |
| `page-templates/<key>.php` | generated loader (`Template Name: Mirakel – …`) |
| `assets/css/pages/<key>.css` | the page's inline `<style>` (1920 design) + `css/pages/<key>.css` (breakpoints) |
| `assets/js/pages/<key>.js` | the page's inline `<script>` |
| `assets/css/mirakel.css`, `assets/js/mirakel.js` | `css/mirakel.css`, `js/mirakel.js` |
| `assets/img/<group>/…`, `assets/svg/<group>/…` | `assets/<group>/…` (SVGs to `svg/`, everything else to `img/`) |
| `inc/templates.php` | page registry: key, title, slug, template, wrapper class, document title |
| everything else (`functions.php`, `inc/helpers.php`, `inc/assets.php`, `inc/importer.php`, `header.php`, `footer.php`, `front-page.php`, `page.php`, `index.php`, `404.php`, `style.css`, `assets/css/wp.css`, `screenshot.jpg`, this file) | copied from `design-data/tools/theme-src/` |

Page keys: `home`, `daycare`, `location`, `costs`, `careers`, `about`, `vacancy`.

## Rewrites done by the build

- Links between pages: `href="daycare.html#kosten"` → `href="<?php echo esc_url( mirakel_url( 'daycare', 'kosten' ) ); ?>"`.
  `mirakel_url()` finds the page by its template, so renamed pages keep working.
- Assets in markup (`src`, `href`, `srcset`, inline `url()`): `assets/home/x.jpg` → `mirakel_asset( 'img/home/x.jpg' )`.
- `url()` in CSS: recomputed relative to the stylesheet's new place (`../../img/…`, `../svg/…`).
- Asset paths in scripts: `'assets/shared/x.svg'` → `'assets/svg/shared/x.svg'`; `mirakel.js` finds the theme
  root from its own URL (`…/assets/js/mirakel.js`).
- The header's "current page" underline: `aria-current="page"` becomes `mirakel_current( … )`
  (Vacancy highlights Careers).

## Rules for the HTML site (so the build keeps working)

- Every page has `<div class="page" id="page">` (extra classes allowed, e.g. `page loc`), with the
  `<section class="sec ticker">`, `<header class="header">` and `<footer class="sec footer">` blocks inside.
  Ticker, header and footer must be the same on every page (the build uses the first page's and warns
  about differences).
- Links between pages use the page file names (`daycare.html`, `careers.html#vacatures`, …).
- Asset paths start with `assets/`, `css/` or `js/`; page stylesheets are linked as
  `<link rel="stylesheet" href="css/pages/<key>.css">` after the inline `<style>`.
- The burger menu is built at runtime by `mirakel.js` from the header markup; no extra markup is needed.

## Checking

- Lint: `C:/xampp/php/php.exe -l file.php`
- Parity with the HTML site: each page's `#page` height at 1920/1440/1024/768/390 must equal the Figma frame
  (`design-data/figma-frames.md`), e.g. in the browser console on http://localhost/mirakel/:
  `document.getElementById('page').offsetHeight` at each window width.
- Debug log: `wp-content/debug.log` (WP_DEBUG_LOG is on locally).
