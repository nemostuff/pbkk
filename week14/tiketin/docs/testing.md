# Test results

Final verification was repeated on Linux on 27 December 2026 with PHP 8.3.37 (extensions `intl`, `mysqli`, `gd`, `zip`, `sqlite3`), MariaDB 10.11, CodeIgniter 4.7.6, Composer, Node.js 22, and Google Chrome via Playwright. The original implementation run used Windows with PHP 8.2.12, Composer 2.11.3, CodeIgniter 4.7.6, MariaDB 10.4.32, and Chrome. The browser workflow and screenshots use an isolated `db_tiketin_test` that was freshly migrated and seeded with `DemoSeeder`; integration tests also use that database.

- `php spark migrate:status`, `php spark migrate`, `php spark db:seed DemoSeeder`, `php spark routes`, `php spark bookings:expire`, and `composer install` ran successfully during implementation. Migration verification used both `db_tiketin` and a freshly recreated `db_tiketin_test`.
- `php vendor/bin/phpunit --no-coverage --testdox`: **15 passed, 63 assertions**. Includes independent PHP processes for concurrent reservation, late payment racing expiry, and concurrent check-in. No coverage percentage was measured.
- PHP lint passed on 122 files under `app`, `public`, and `tests`.
- Chrome browser checks covered all four logins, admin setup, organizer scope, multi-category checkout and payment, real PDF QR decoding, manual and virtual-camera check-in, and PDF/Excel reports. Browser automation detected no page JavaScript exceptions in the completed workflow. The browser evidence list recorded 42 passing test cases; together with the eight integration cases that run in PHPUnit, all TC-01 through TC-50 passed. The virtual camera consumes generated Y4M frames containing a real demo ticket QR. Physical cameras and other browser engines were not tested.
- One local HTTP sample returned 200 in 0.382 seconds on the initial Windows run. This is a single HTML request and does not establish production load time or uptime.

## End-to-end demonstration

On the freshly migrated and seeded test database, the browser created a category and published an event, assigned an organizer and officer, and created Regular and VIP categories. A newly registered customer booked one of each for Rp330.000 including the fee. MariaDB recorded a signed settlement, two issued tickets, two sold units, and zero remaining reserved units for the booking. The assigned officer checked in one participant with a manual code and one with a virtual-camera scan. A repeated check-in was rejected, and the database held exactly two attendance records. The browser downloaded a receipt, a ticket PDF whose QR decoded correctly, and PDF/XLSX files for each of the seven reports. The refreshed screenshots in [`screenshots/`](../screenshots/) were captured during this run.

## Case matrix

| Case | Result | Evidence |
| --- | --- | --- |
| TC-01 | Pass | Browser registers new customer. |
| TC-02 | Pass | Duplicate email rejected. |
| TC-03 | Pass | Valid credentials reach admin dashboard. |
| TC-04 | Pass | Invalid password returns generic message. |
| TC-05 | Pass | Browser logs into all four role dashboards. |
| TC-06 | Pass | Deactivation invalidates existing organizer session and blocks login; last admin protected. |
| TC-07 | Pass | Customer gets HTTP 403 on admin dashboard. |
| TC-08 | Pass | Admin adds category, publishes event, and assigns organizer and officer. |
| TC-09 | Pass | Organizer updates event; customer sees new venue. |
| TC-10 | Pass | Another organizer gets HTTP 404 and sees no private event in the report table or event selector. |
| TC-11 | Pass | Uploaded PNG is re-encoded and displayed. |
| TC-12 | Pass | Non-image content carrying a PNG name and MIME is rejected. |
| TC-13 | Pass | Regular and VIP categories saved. |
| TC-14 | Pass | Search finds the published event. |
| TC-15 | Pass | Category, location and price filter return expected record. |
| TC-16 | Pass | Multi-category booking and payment attempt persist. |
| TC-17 | Pass | Booking request beyond remaining stock throws a business validation error. |
| TC-18 | Pass | Future sale is rejected. |
| TC-19 | Pass | One of two independent reservation attempts succeeds for a one-ticket quota. |
| TC-20 | Pass | Additional browser-submitted total is ignored; stored price snapshot verified. |
| TC-21 | Pass | Reservation observed in admin inventory and in DB assertions. |
| TC-22 | Pass | Expiration releases stock once; second run has no effect. |
| TC-23 | Pass | Signed staff simulation transitions booking to Paid. |
| TC-24 | Pass | Failed payment leaves booking open; a later valid attempt can settle it. |
| TC-25 | Pass | HTTP webhook rejects invalid signature with 401. |
| TC-26 | Pass | HTTP webhook rejects signed incorrect amount with 422. |
| TC-27 | Pass | Sessionless signed re-delivery and staff replay leave issued ticket count unchanged. |
| TC-28 | Pass | Concurrent expiry and late success release stock and mark payment for reconciliation without issuing a ticket. |
| TC-29 | Pass | E-tickets appear after verification. |
| TC-30 | Pass | Unpaid customer has no issued tickets. |
| TC-31 | Pass | Regular and VIP purchases issue two tickets. |
| TC-32 | Pass | The two QR payloads differ; tokens are unique in the schema. |
| TC-33 | Pass | PDF renders and decodes to the expected 256-bit ticket token. |
| TC-34 | Pass | A second customer gets HTTP 404 on another customer's ticket PDF. |
| TC-35 | Pass | Assigned officer checks in via manual code and a virtual-camera QR scan. |
| TC-36 | Pass | Repeated check-in rejected. |
| TC-37 | Pass | Unknown code rejected. |
| TC-38 | Pass | Ticket for a different assigned event rejected. |
| TC-39 | Pass | Unassigned officer event returns HTTP 403. |
| TC-40 | Pass | Two independent scans yield one successful row. |
| TC-41 | Pass | Browser downloads valid PDF report. |
| TC-42 | Pass | Browser downloads XLSX with a worksheet entry. |
| TC-43 | Pass | Net revenue matches DB, excludes duplicate settlements and refunds. |
| TC-44 | Pass | State-changing browser route rejects missing CSRF token. |
| TC-45 | Pass | Query treats quotes and wildcard characters as search text in defensive smoke test. |
| TC-46 | Pass | Markup-like search text remains literal and creates no HTML node in the catalogue. |
| TC-47 | Pass | Logged-out session cannot reopen protected dashboard. |
| TC-48 | Pass | Homepage fits mobile viewport, menu opens and closes; tablet reflow and keyboard entry checked. |
| TC-49 | Pass | Mobile selection, attendee entry and checkout fit screen and submit. |
| TC-50 | Pass | Mobile scanner fits screen, supports camera-unavailable feedback and manual validation. |

## Reproducibility

Create `db_tiketin_test` and grant the local application account access before running the commands. In Bash, with the normal project `.env` set to development:

```bash
export TIKETIN_TEST_MODE=1
php spark migrate
php spark db:seed DemoSeeder
php vendor/bin/phpunit --no-coverage --testdox
php spark serve --host localhost --port 8084
```

In a second terminal, run `node tests/browser/workflow.cjs` with Playwright available as a Node dependency or set `PLAYWRIGHT_MODULE` to its installed path. Set `CHROME_EXE` when reusing a system Chrome. To verify and capture the QR in the rendered ticket PDF, set `PDF_TEST_MODULES` to a `node_modules` directory with `pdfjs-dist`, `@napi-rs/canvas`, and `jsqr`. To exercise camera decoding, set `TIKETIN_VIRTUAL_CAMERA=1`. Set `TIKETIN_SCREENSHOTS=1` to write evidence to [`screenshots/`](../screenshots/). `TIKETIN_URL=http://localhost:8083` runs the demo walkthrough on the development database and creates demonstration records there.

The browser flow exercises menu navigation, event filtering, event upload and assignment, form validation and confirmation, ticket selection, checkout review, payment attempt, signed settlement, ticket/receipt downloads, scanner input and retry, report exports, and logout. `TIKETIN_EVENT_NAME` can set the name of the event created by the walkthrough. `database-schema.png` and `routes.png` document MariaDB metadata and Spark output.

The final browser rerun used:

```bash
TIKETIN_URL=http://localhost:8084 TIKETIN_SCREENSHOTS=1 \
PLAYWRIGHT_MODULE=/path/to/playwright CHROME_EXE=/usr/bin/google-chrome \
PDF_TEST_MODULES=/path/to/pdf-modules TIKETIN_VIRTUAL_CAMERA=1 \
node tests/browser/workflow.cjs
```

Not run: external sandbox and SMTP, production TLS, throughput and uptime measurement, scheduled-backup restore rehearsal, physical camera/device matrix, and a comprehensive penetration test.
