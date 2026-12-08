# Hạ Long Star identity and contacts

Source: https://xehalongstar.vn/ (retrieved 2026-12-08). User explicitly requested the same brand, logo and contact information.

The original 512px logo is retained unchanged at `assets/images/ha-long-star-logo.webp`, with provenance in `assets-manifest.json` and `assets/images/LICENSES.md`. It is locally hosted, imported into the WordPress Media Library, and selected as custom logo and site icon. Header/footer now show HẠ LONG STAR / LIMOUSINE. Public page content, titles and copyright no longer use HALONG JOURNEY.

Published details copied from the source homepage:

- Booking hotline: 1900 3169 (`tel:19003169`). One source CTA incorrectly links to `19003136` while displaying 1900 3169; this mismatch was not copied. The header, repeated booking links and footer consistently publish 1900 3169.
- Mobile: 0915 216 929 (`tel:0915216929`).
- Email: xehalongstar@gmail.com.
- Zalo: https://zalo.me/278045426405446329.
- Facebook: https://www.facebook.com/H%E1%BA%A1-Long-Star-Limousine-61578058511046/ (source homepage's labeled Facebook link).
- Hà Nội office: 15 P. Hoa Động, Cự Khối, Long Biên, Hà Nội, Việt Nam.
- Quảng Ninh office: 473 Nguyễn Văn Cừ, Hồng Hà, Hạ Long, Quảng Ninh, Việt Nam.
- Legal entity: CÔNG TY CỔ PHẦN OBOT; GPKD số 0110341362, Thuế Thành Phố Hà Nội cấp ngày 04/05/2023.

The footer and contact page use the same CMS fields. Office addresses are not presented as guaranteed pickup locations. `tools/apply-star-brand.php` is an explicit, idempotent migration to run after the service-first migration on the WordPress install. It updates brand/contact content and logo only; existing booking records and notification recipient settings remain intact. CMS settings validate the new public email and HTTPS social URLs.

Verification: 19 PHP files parsed; 75 service-first checks and 61 mobile readability checks passed. A further 80 brand/contact checks passed across 320, 390, 768 and 1440px on the home, contact and about pages, including no horizontal overflow, loaded logo, correct public contact links, and removal of the former brand. Screenshots of the header, footer and contact page were visually inspected. Netlify remains a static preview with booking submission disabled.

## Shared-website copy update (2026-12-08)

At the owner’s request, public cross-site attribution, source links and dated verification notes have been removed from the route comparison, route details, homepage, journal, about/contact content and footer. The remaining text describes Hạ Long Star services directly. Internal provenance and licences remain in these technical documents. Run `tools/apply-direct-brand-copy.php` through WP CLI after `tools/apply-star-brand.php` when applying the migrations to a new WordPress installation. Prices, schedules, contact values and booking behavior were not changed. Validation: all 18 exported pages were checked for removed copy, JSON-LD was parsed, PHP was linted, and home/routes/contact layouts were checked at 390/1440px.
