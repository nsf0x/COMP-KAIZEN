# Google Ads conversion tracking

Set these variables in the production environment; use the values shown in your own Google tag and Google Ads account:

```dotenv
GOOGLE_TAG_ID=
GOOGLE_ADS_ID=
GOOGLE_ADS_LABEL_WHATSAPP=
GOOGLE_ADS_LABEL_FORM=
```

- `GOOGLE_TAG_ID` enables `gtag.js` on public pages. It is not added to the Filament admin layout.
- `GOOGLE_ADS_ID` is the Google Ads destination ID (for example, the account-provided `AW-...` value).
- `GOOGLE_ADS_LABEL_WHATSAPP` is the conversion label for clicks on WhatsApp links.
- `GOOGLE_ADS_LABEL_FORM` is the conversion label for a successful contact form submission.

The form conversion is emitted only after the POST is validated, saved, and the one-time `/terima-kasih` session flag is consumed. Opening that URL directly will redirect to `/kontak`. WhatsApp conversion tracking uses a delegated click listener and beacon transport so the outgoing link is not delayed.

Contact messages are also emailed to `CONTACT_NOTIFICATION_EMAIL` (default: `kaizenkreasi@gmail.com`). Configure a real production mail transport; `.env.example` uses the `log` mailer for local development and will not deliver to an inbox.

After setting values, clear Laravel's cached configuration (`php artisan config:clear`, then rebuild the configuration cache if used in deployment). In Google Tag Assistant, connect to the deployed site, submit the contact form once, and verify one `conversion` event with the form `send_to`. Then click a WhatsApp link and verify one `conversion` event with the WhatsApp label. Check both the page source and browser consent settings if an organizational consent mechanism is enabled. No cookie/consent banner is currently present in this project.
