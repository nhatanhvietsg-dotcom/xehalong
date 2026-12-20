# Direct booking email via Gmail SMTP

Implemented 2026-12-18 after owner-authorized live tests showed that Netlify Forms received requests but classified the tests and the owner's noon request as spam. Verified-submission notifications did not reach the recipient. The known requests were recovered from Spam; no customer submissions were deleted.

The live browser still archives booking fields into Netlify Forms. After a successful archive HTTP response, it calls `/.netlify/functions/booking-email`. The server validates the route, date, whole-hour time, passenger count, Vietnamese mobile number, consent, request UUID, text lengths, origin and honeypot. It sends plain-text mail using TLS to the fixed recipients `tiencuongbose@gmail.com` and `hoankiemhtxdientu@gmail.com`. The SMTP credential is a production-only Netlify Secret, never part of the theme, export, repository or browser payload. Public success requires an explicit SMTP acceptance receipt matching the request reference. This means the mail server accepted it; inbox placement is verified separately in Gmail.

Netlify Forms remains the management interface. Its independent spam classification can still put requests in Spam, so the notification email links to the form dashboard and tells staff to check that list. SMTP sending does not depend on that classification.

Delivery state/digests are cached privately in a context-separated Netlify Blobs store to suppress duplicate emails on retries. This cache does not contain booking fields or customer contact details. Failed deliveries clear their claim and retain customer fields in the browser. Retries within the same page session reuse the archive acknowledgement and request ID. SMTP acceptance followed by a network/storage failure is inherently ambiguous; fixed Message-ID and delivery cache reduce duplicates but do not provide an exactly-once guarantee.

The endpoint has a platform IP rate limit (5 requests per 60 seconds), same-origin validation, a 16KB body limit and honeypot checks. It cannot send to a client-supplied recipient and logs technical error codes only. No public endpoint reads stored booking data. Existing WordPress booking behavior is retained; direct SMTP applies to the Netlify export.

Validation: five server tests cover rejected input/origins, SMTP failure, recipient isolation, receipts and idempotency. Twenty browser checks exercise the archive path, SMTP failure, retry without duplicate archive, matching reference, and preservation of form fields. Live end-to-end verification uses clearly labelled non-travel test requests and the recipient's Gmail session.

2026-12-20: Added the second recipient at the owner’s request. Success requires acceptance of both recipients. Partial acceptance is cached so retry targets only the missing recipient, avoiding duplicate mail to the address that already accepted it. The SMTP sending identity and public contact email remain unchanged.
