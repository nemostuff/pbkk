# Security and callback contract

Passwords are hashed using `password_hash(PASSWORD_DEFAULT)` and verified with `password_verify`. Successful login regenerates the session ID; login attempts are limited by IP and IP/email. Role filters do not trust a role supplied by a form. The auth filter rereads account status and version on requests, and logout destroys the session. The last active admin is protected by serialized admin-account changes.

CI4 CSRF applies to state-changing browser routes. Route matching excludes only `webhooks/payment` from CSRF. Models use bound values or query-builder parameters; views escape text and attributes, and Excel user-controlled cells are explicitly strings. Poster uploads allow JPEG/PNG/WebP, validate size, dimensions, extension, MIME, and decode content before writing a fresh WebP to a randomly named file. Serve the upload directory as static files only. QR tokens are random 256-bit values; check-in requires a scoped staff session and checks booking and ticket status server-side.

## Local simulator

The adapter is available only in development/testing with `tiketin.simulatorSecret` set. Customers create attempts; scoped admin or organizer users choose the simulated provider outcome. The simulator signs the exact raw JSON body with HMAC-SHA256 and presents the lowercase hex digest as `X-Tiketin-Signature`. The contract uses:

| Field | Format |
| --- | --- |
| `event_id` | 64 hexadecimal characters; unique provider delivery ID |
| `reference` | `SIM-` followed by 32 uppercase hexadecimal characters |
| `amount` | Canonical string representation of the IDR amount, e.g. `"505000"` |
| `currency` | `"IDR"` |
| `status` | `"Paid"`, `"Failed"`, `"Expired"` or `"Refunded"` |

The webhook returns 401 for bad signatures, 422 for invalid payloads or amount/reference mismatches, 409 for disallowed transitions/conflicting event ID reuse and 200 for applied or idempotent callbacks. It returns 503 with the adapter disabled. The transaction locks the booking before checking or applying payment state. Invalid-signature logs store a SHA-256 digest of the request; authenticated delivery logs store the payload and outcome. Callback logs are operational records and require retention controls if deployed.

Payments received after reservation expiry or after another payment settled the booking are tracked in staff **Pembayaran** as reconciliation entries. Staff can record a simulated refund. Production requires a real provider implementation and credentials before accepting online payments.
