# Listed fare wording

On 2026-12-08 the owner confirmed that fares are the same listed prices as the primary Hạ Long Star website. Public price labels now use “Giá vé niêm yết” in the hero, route showcase, comparison, details, journal and metadata. The former article caveat about indicative/non-final pricing was replaced with listed-fare wording and the separate requirement to confirm trip availability.

Numeric prices remain unchanged: Hà Nội ↔ Hạ Long first seat 280.000đ and VIP 330.000đ; Nội Bài ↔ Hạ Long VIP 550.000đ. Qualifiers concerning travel duration and schedule were not removed. No booking transport, email, payment or seat availability behavior was changed.

Apply `tools/apply-listed-prices.php` after earlier content migrations on WordPress. Its shared replacement map is `tools/listed-price-copy.json`; repeated runs do not duplicate wording. Validation checked all 24 exported pages for former price labels, compared every numeric fare occurrence with the previous commit, parsed JSON-LD, and checked home/routes/detail at 320/390/1440px for overflow and the four-route comparison.
