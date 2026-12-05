# Mobile readability correction

User feedback: mobile text was too small and difficult to read over the vehicle image.

- Mobile body copy is 16–17px; form controls are at least 16px to avoid text-size-triggered zoom in iOS. Labels are 12–13px with reduced tracking.
- The hero has a stronger navy overlay, a solid mobile header, readable route facts, and full-width actions on phones. Gold buttons use navy text for contrast.
- Existing duplicate floating contact buttons are hidden on mobile; the fixed call/booking bar remains available. Desktop styling is unchanged above 850px.
- Form controls and action buttons have at least 44–48px targets; the modal remains vertically scrollable.

Validation: `node qa/service-first.cjs` passed 75 checks; `node qa/mobile-readability.cjs` passed 61 checks across 320, 360, 390, 430, and 768px. The home, route archive, route detail, booking, journal, and privacy pages have no horizontal document overflow. Verified navigation, hero CTAs, modal scrolling, and input font sizes. Existing desktop checks at 1280/1440px also passed. Screenshots were inspected in Chromium; physical iPhone/Safari testing was not performed.

Screenshots: `qa/mobile-readability/before-390.png`, `after-390.png`, `form-390.png`; updated full-page mobile images in `qa/service-first/`.

Netlify remains a static preview and does not accept booking requests.
