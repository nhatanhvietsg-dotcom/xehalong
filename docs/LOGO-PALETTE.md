# Hạ Long Star palette

Applied 2026-12-09 at the user's request to match the supplied logo. Green `#307048`, deep green `#103c28`, yellow `#ffeb3b`, red `#c51a12`. Green anchors the header, route section and footer; yellow identifies primary booking actions; red accents the telephone action and process numerals. Zalo retains its official blue.

`assets/css/brand.css` loads after the approved layout styles. Typography, spacing, imagery, responsive rules, animation and booking behavior are preserved. Browser theme color follows deep green.

Validation: identical geometry for navigation, hero heading/actions, booking, route comparison and footer before/after at 390 and 1440px; no horizontal overflow across four representative pages at 320/390/768/1101/1440px. Seven foreground/background pairs exceed 4.5:1. These checks cover those pairs, not a full WCAG audit. PHP parsing and 16 mocked Netlify booking checks pass; no live booking was submitted. Full-page desktop/mobile captures and results are in `qa/logo-palette/`.
