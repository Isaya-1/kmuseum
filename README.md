# Kanyigo Museum — PHP version

A dependency-free PHP implementation of the Kanyigo Museum website for shared hosting (including cPanel/InMotion plans that support PHP). This is a separate PHP project; it does not use Node.js, Google AI Studio, or a Google AI API.

## Included

- Responsive home page, image carousel, museum story, mission/vision, history, and location.
- Four galleries and searchable-by-category artifact explorer.
- Static FAQ (no AI chat).
- Visit request form with printable request pass; requests are explicitly pending museum confirmation.
- Donation pledge form and public supporter wall. **No payment is processed**; visitors must request verified transfer instructions directly from the museum.
- Newsletter signup.
- Curator panel to edit museum text, manage slides/artifacts, review and remove bookings and pledges, and view subscribers.
- PHP sessions, CSRF tokens, validation, JSON data storage, safe output escaping, and protected storage directory.

## Deploy on InMotion/cPanel

1. Confirm your plan has PHP enabled. Upload the repository contents into your domain's document root (often `public_html`).
2. In cPanel File Manager, ensure `storage/` is writable by PHP (normally 750/755, subject to your account's ownership/permissions). The app creates its JSON files on first request.
3. Set a strong `KMUSEUM_ADMIN_PASSWORD` environment variable in cPanel/PHP configuration. The value must be a hash produced by PHP `password_hash`, not a plain password. Generate one locally with `php -r 'echo password_hash("your-long-unique-password", PASSWORD_DEFAULT), PHP_EOL;'`. If your hosting interface cannot set PHP environment variables, ask InMotion support for their recommended secure method; do not put a public default password in source.
4. Visit the domain over HTTPS and test booking, pledge, newsletter, and curator login. Back up `storage/*.json` regularly.
5. Update museum email, opening hours, story, images, and payment instructions after confirming details with the museum.

## Important payment and admin safety

The donation form only records a pledge; it cannot charge a card or initiate mobile-money payments. Do not collect card numbers, CVV, PINs, or mobile-money passwords. Integrate a legitimate payment provider separately if online payment is required. Booking requests are not confirmed until staff confirm them. Protect the curator password and restrict backups of the storage files, which contain submitted contact details.

The `storage/.htaccess` denies direct web access on Apache. For non-Apache setups, place storage outside the document root or configure an equivalent deny rule.
