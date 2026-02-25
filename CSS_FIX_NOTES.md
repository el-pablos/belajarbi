# CSS Fix: FontAwesome Icons Rendering as Squares (□)

## Date: 2026-02-25

## Problem
FontAwesome icons appeared as empty squares (□ / tofu) on the navbar brand ("BelajarBI"), "Log in" button, and navigation links. This happened because the custom CSS in Moodle's `Additional HTML Head` setting used `content: '\fxxx'` (FontAwesome unicode) without declaring `font-family: 'Font Awesome 6 Free'` on the same rule.

## Root Cause
The CSS was stored in the database (`mdl_config` table, `additionalhtmlhead` field). Several `::before` pseudo-elements had `content` with FontAwesome codes but were missing the `font-family` declaration, relying on inheritance from unrelated parent rules that didn't apply.

## Fix Applied (in database)
Added `font-family: 'Font Awesome 6 Free'; font-weight: 900;` to the following selectors:

| Selector | Icon Code | Icon |
|---|---|---|
| `.logininfo .btn:before, .btn-login:before` | `\f2f6` | sign-in |
| `.navbar a[href*="my"]:before` | `\f3fd` | dashboard |
| `.navbar a[href*="index"]:before, .breadcrumb a[href*="index"]:before` | `\f015` | home |
| `.navbar a[href*="course"]:before` | `\f19d` | graduation-cap |

## How to Reproduce Fix
If the database is reset, run this SQL or update via Moodle Admin > Appearance > Additional HTML > Within HEAD:

Ensure every CSS rule that uses `content: '\fxxx'` also includes:
```css
font-family: 'Font Awesome 6 Free';
font-weight: 900;
```

## Additional Config Changes (Local Development)
- `config.php` > `wwwroot` changed to `http://belajarbi.test:8080`
- `config.php` > `dataroot` changed to `D:/laragon/moodledata`
- `config.php` > `dbpass` set for local MySQL credentials
- Nginx config: PHP location regex changed from `\.php$` to `[^/]\.php(/|$)` to support Moodle slash arguments (PATH_INFO)
