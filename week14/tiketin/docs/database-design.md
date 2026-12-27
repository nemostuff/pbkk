# Database design

`db_tiketin` is the normal MariaDB/MySQL database. `db_tiketin_test` is disposable and receives integration fixtures. Both run the same CI migration, which applies the versioned initial [SQL schema](database-schema.sql). Use migrations as the installation entry point; do not import the same SQL before running the migration.

The thirteen core PRD tables use InnoDB, foreign keys and restrictive deletes. Events are archived and accounts or ticket categories deactivated so historical bookings keep their references. Event category deletion is allowed only when unused. IDR amounts are stored exactly as whole Rupiah in `DECIMAL(16,0)` and prices are snapshotted on `booking_items`. `DATETIME`, event dates and local event times are stored as WIB without an implicit server conversion; application PHP runs with the `Asia/Jakarta` timezone.

## Additions to the PRD schema

| Location | Purpose |
| --- | --- |
| `users.auth_version` | Invalidates sessions after deactivation, privilege changes or password changes |
| `events.deleted_at` | Archive timestamp |
| `booking_items.attendees` | JSON array of validated participant name/email pairs, captured before payment |
| `payments.settled_booking_id` | Nullable unique FK identifies the attempt that settled the booking |
| `payments.reconciliation` | Flags a late success, duplicate payment or recorded follow-up refund |
| `e_tickets.attendee_position` | Per-item uniqueness prevents reissuing a ticket for an existing participant slot |
| `payment_logs.outcome` | Decision taken for the authenticated delivery or rejection reason |
| `app_settings` | Admin-managed fee and payment deadline; defaults live in `Config/Tiketin.php` |

Stock is `quota - reserved_qty - sold_qty`. SQL checks enforce bounds and sale period order. Booking items are unique by booking and category. Unique indexes cover booking codes, slugs, email, ticket codes, QR tokens, payment references, callback IDs, officer assignments and successful check-ins.

Refunds cancel unused tickets and exclude the settled payment from verified revenue and the refunded booking from net sales reports. The inventory counters retain the original sold units so a recorded refund does not automatically resell capacity; attendance that already occurred is preserved.
