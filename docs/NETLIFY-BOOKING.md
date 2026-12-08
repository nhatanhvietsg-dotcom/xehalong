# Interim booking management with Netlify Forms

The owner chose Netlify Forms before deploying the full WordPress CMS. The live site is https://datxehalong.com; the registered form is `ha-long-star-booking`.

## Managing requests

Sign in with the existing Netlify account and open https://app.netlify.com/projects/cool-treacle-813b52/forms. Select `ha-long-star-booking`, open a submission to see the customer's contact and journey, or use Download as CSV. Only authorized team users can access these records. Do not publish downloaded CSV files or screenshots containing real customer details.

Check both Verified and Spam lists when a request is missing. The form uses Netlify's spam filtering and a `website` honeypot. Verified/spam are filtering states, not business booking statuses. This interim dashboard does not implement the WordPress workflow for staff notes and contacting/confirmed/cancelled statuses. Requests are not tickets; staff must contact the customer before confirming a trip.

## Email

The requested destination is `tiencuongbose@gmail.com`. An email notification for new form submissions has been created in Netlify. Netlify requires the mailbox owner to confirm the address; at setup it showed **Waiting for tiencuongbose@gmail.com to confirm**. Notifications must not be described as active until this confirmation is complete. Netlify sends notifications for verified submissions; spam-filtered requests may need review in the dashboard. We cannot verify final Gmail inbox delivery without the mailbox owner's confirmation.

## Implementation

`tools/export-preview.py` defaults to `HJ_BOOKING_PROVIDER=netlify`: it removes the old visual-preview banner, exports a single static form definition at `/__forms.html`, adds matching visible form field names, and sets the public provider configuration. POST is same-origin URL-encoded, not JSON. No provider token, WordPress nonce or backend credentials are shipped to the client. `HJ_BOOKING_PROVIDER=preview` produces the explicitly disabled visual preview when required.

The existing V3 form is retained. It validates route, name, Vietnam mobile number, dates/time, and consent before sending; browser constraints also limit field lengths. A pending submission disables the submit button. Errors retain entered values and never show success. Successful responses show a client request reference (not an authoritative ticket ID). Retries preserve the reference to help staff identify duplicates; Netlify Forms does not provide the WordPress database idempotency lock. If a connection fails after server acceptance, staff should check for repeated references.

The static site's privacy page describes Netlify processing and the contact for data correction/deletion. The WordPress theme retains its independent JSON API, private booking records and staff status workflow for later hosting deployment.

## Validation before publication

- 75 service/layout checks and 61 mobile readability checks passed.
- 16 Netlify-specific browser checks passed: form identity, matching registered fields, URL-encoded body, journey/consent/reference data, invalid phone, HTTP 503, network failure with preserved fields, retry reference, success wording, and privacy copy. These tests mock the transport and do not prove live storage.
- A separate live submission marked **QA — KHÔNG ĐIỀU XE** must be verified in Netlify after deployment. Leave it clearly identifiable as testing rather than removing real submissions.

## Live setup evidence (2026-12-08)

Deploy `e8e09de` registered Netlify form ID `6b17e47680b39bf0a3a5ccf8`, with all 20 expected fields and honeypot enabled. All 18 live public pages match the exported Forms build. Direct authenticated management URL: https://app.netlify.com/projects/cool-treacle-813b52/forms/6b17e47680b39bf0a3a5ccf8 .

The one live QA request was filled in but **not submitted**: automatic action review rejected the final submission because the exact test payload and possible email notification needed explicit user authorization. A request for authorization was presented; do not retry the submission or use an indirect method until the owner agrees. At the last inspection, the form had no verified submissions. The notification recipient was still waiting for email confirmation. Neither live storage nor real Gmail delivery has been claimed as tested.
