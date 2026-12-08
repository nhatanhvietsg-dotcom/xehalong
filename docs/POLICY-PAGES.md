# Service policies and Google Ads destination preparation

The owner requested policy pages for Google Ads. Eight pages are published: `/chinh-sach/`, `/dieu-khoan-dieu-kien/`, `/chinh-sach-bao-mat/`, `/chinh-sach-dat-ve/`, `/chinh-sach-doi-huy-hoan-tien/`, `/chinh-sach-thanh-toan/`, `/giai-quyet-khieu-nai/`, `/chinh-sach-cookie/`.

The footer exposes every policy, with a separate directory page. Existing privacy/booking URLs remain stable so the consent link and old links keep working. Each page has a title, description, canonical URL and update date. Body copy is editable in WordPress pages; the initial content and navigation labels are in `theme/halong-journey/templates/policies.json`. Apply `tools/apply-policies.php` after the previous brand/contact migrations when deploying WordPress later. It updates only these pages and their SEO metadata, not customer requests or notification settings.

## Basis and scope

- The company, registration and offices are the established Hạ Long Star details. Contact remains the owner's replacement hotline/Zalo 0919003169 and tiencuongbose@gmail.com.
- Operational copy follows the implemented flow: a request, not automatic seat reservation/ticket issuance; staff confirmation; no online payment gateway, card collection or published bank account number.
- Reference pages retrieved 2026-12-08: https://xehalongstar.vn/chinh-sach-doi-huy-ve-hoan-tien/ , https://xehalongstar.vn/chinh-sach-thanh-toan-ha-long-star/ , https://xehalongstar.vn/dieu-khoan-va-dieu-kien-xe-ha-long-star/ . Source attribution is kept here rather than in public marketing copy, following the owner's shared-brand instruction.
- The existing refund policy supplies the 48h change request window, 20% cancellation fee/80% refund, resale condition inside 24h, no refund in the last 4h, and 10–15 working day refund period. The table uses non-overlapping time windows and states scope, verification and special-period conditions. This is not a new automatic refund function.
- The reference site's claims about automatic payment timeouts, automatic e-ticket issuance, absolute payment security, unrestricted reuse of submitted personal information, broad waivers and retroactive policy changes were not copied into this site's policies. They do not describe the implemented workflow or a balanced customer disclosure.
- Privacy describes the actual Netlify Forms processor, notification destination, limited management access, infrastructure processing, data requests, and the absence of fixed automatic deletion. No unimplemented retention deadline or analytics consent mechanism is claimed.
- No Google Analytics/Google Ads conversion tag or remarketing pixel was added. The cookie page states the current absence of those tools and explains that notice/choice needs updating before adding them.

## Google Ads crawler access

The static export allows AdsBot-Google and AdsBot-Google-Mobile to fetch public landing/policy pages while excluding the hidden form definition. The existing general search-indexing restriction and noindex headers remain; these are independent of an ad approval decision. The pages do not claim Google certification, legal approval, a transport licence, or guaranteed ad acceptance. Advertiser identity checks, ad content, platform review, tracking configuration and the accuracy of the operator's business documents remain separate from publishing policy pages.

## Checks

21 PHP files parsed; 257 policy checks passed across 320/390/768/1440px: page HTTP status, one H1, no draft placeholders, readable body type, internal links, canonical URLs, footer discovery, no horizontal document overflow, and AdsBot rules. The existing 16 Netlify booking checks passed with consent policy version `2026-12-08.2`. No live booking test, phone call or email was sent. Full-page captures are in `qa/policies/` and were visually inspected.
