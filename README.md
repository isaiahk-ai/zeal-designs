# Zeal Designs — Design & SEO changes (apply to your local project)

These files were edited in the live workspace. Copy them over your local project
at C:\Users\Isaiah\Herd\zeal-designs\ (preserving the folder structure).

## Files in this package

| File | What changed |
|---|---|
| public/css/site.css | Full design system: serif display (Georgia) + system sans, warm accent tints, sticky header, hero (full-bleed + text fallback), trust band, work cards, process steps, about split, CTA band, micro-interactions. All existing classes preserved. |
| public/favicon.svg | New SVG favicon (the Z brand mark). |
| resources/views/layouts/app.blade.php | Sticky header w/ brand mark + mobile menu toggle, favicon links, 3-column footer. JSON-LD/canonical/OG preserved. |
| resources/views/pages/home.blade.php | New homepage: hero (@if hero_image → full-bleed, else text), trust band, 3 service cards w/ icons, featured work (latest 3 projects / empty state), 4-step process, about snippet, CTA band. |
| resources/views/pages/about.blade.php | Removed placeholder text; truthful copy + process + CTA panel. |
| resources/views/pages/interior.blade.php | Removed placeholder; added process + CTA panel. |
| resources/views/pages/repairs.blade.php | Removed placeholder; added process + CTA panel. |
| config/site.php | Added hero_image, hero_alt, about_image, about_alt keys (empty until real photos). |
| app/Console/Commands/GenerateSitemap.php | Uncommented the /privacy line so the sitemap includes the privacy page. |

## Also do on your local copy

- DELETE resources/views/welcome.blade.php (Laravel default, unused dead code).

## After copying the files, on your machine

1. Delete the test projects and enquiries in the admin (or run a fresh DB):
     php artisan migrate:fresh --seed
   (DatabaseSeeder only seeds furniture categories + items — no test data.)
2. Regenerate the sitemap:
     php artisan sitemap:generate
3. Create the storage structure if missing:
     mkdir -p storage/framework/views storage/framework/sessions storage/framework/cache/data storage/logs
4. Clear cache:
     php artisan config:clear && php artisan view:clear
5. Reload the homepage — you should see the new serif typography and layout.

## Still blocked on the client (content only — not code)

- Real photographs → set hero_image / about_image in config/site.php, add projects via admin.
- Real phone, WhatsApp, business email → fill config/site.php / .env SITE_EMAIL.
- og:image → set once a hero photograph exists.

## Verified in the workspace (2026-12-15)

- All 9 public pages: HTTP 200, 13–19 KB, 7–13 ms.
- /furniture?category=living canonical includes the query string.
- Sitemap lists 8 URLs incl. /privacy, zero stale test URLs.
- JSON-LD validates (FurnitureStore schema).
- Admin login → 302 → dashboard 200; /admin unauth → 302 to login.
- Contact form has CSRF + honeypot; furniture filter living = 4 items.
