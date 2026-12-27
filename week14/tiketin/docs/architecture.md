# Application architecture

TIKETIN is a server-rendered CodeIgniter 4 application. HTTP routes dispatch to controllers; filters refresh authenticated account status and gate role prefixes; model queries apply ownership or event assignments; services coordinate transactions. Views render supplied data and use separate local CSS and JavaScript assets.

| Layer | Main files |
| --- | --- |
| Public event catalogue | `EventController`, `EventCatalog`, `Views/frontend` |
| Authentication and staff access | `AuthController`, `AuthFilter`, `RoleFilter`, `ManagementController` |
| Data access | `TiketinStore`, `EventCatalog`, CI query builder and bound queries |
| Booking | `BookingController`, `BookingService`, `ExpireBookings` |
| Payments | `PaymentController`, `PaymentService`, `PaymentProvider`, `PaymentSimulator` |
| Electronic tickets | `ETicketController`, `TicketService`, `QRCodeService`, Dompdf PDFs |
| Check-in | `ValidationController`, `ValidationService`, browser qr-scanner |
| Reporting | `ReportController`, `ReportService`, Chart.js, Dompdf and PhpSpreadsheet |

## Transaction boundaries

- Reserving locks the event and the requested ticket categories in ID order, then repeats all pricing and availability checks against the reviewed quote. Stock and new booking records commit together.
- Settlement, expiry, cancellation and refund lock the booking first. A signed success before the deadline moves stock and issues tickets in the same transaction; late success is logged for reconciliation. A unique settlement link and callback event key are database backstops.
- Check-in stabilizes event permissions with an event row lock, then locks the booking and ticket to serialize with refunds and other check-ins. The status change and insertion of the unique successful check-in commit together.

## Interface

Design direction: modern event catalogue for Indonesian customers, with a compact operations portal for venue staff. Energy 2, Rhythm 2, Motion 1. Navy anchors the catalogue and navigation; amber highlights the ticket motif. Inter keeps labels and numeric totals legible. Posters introduce the event first; dashed ticket edges visually distinguish admission credentials from general cards. UI sections stack on smaller screens, with wide tables contained in scroll regions. Demo events use [individual WebP photos](event-photo-credits.md); the original SVG provides a fallback. Bundled third-party assets retain their [licenses](../public/assets/vendor/licenses/).
