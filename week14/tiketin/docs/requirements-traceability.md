# Requirements traceability

Source: lecturer's `PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf`, v1.0, pages 4–9. Implemented describes the local application; test evidence and scope are in [testing.md](testing.md). Source paths are relative to `app/`. **Inspection** means read-through only, with that behavior not separately executed.

| ID | Requirement | Location | Status | Test and result | Remaining limitation |
| --- | --- | --- | --- | --- | --- |
| FR-001 | Register an account | `Controllers/AuthController.php` | Implemented | TC-01/02 |  |
| FR-002 | Email/password login | `Controllers/AuthController.php` | Implemented | TC-03/04 |  |
| FR-003 | Logout | `Controllers/AuthController.php` | Implemented | TC-47 |  |
| FR-004 | Forgotten password and reset |  | Not Implemented | Not Run | No mail transport configured. Signed-in password change is available. |
| FR-005 | Admin manages user accounts | `Controllers/ManagementController.php`, `Views/management` | Implemented | TC-06/10 | Deactivation preserves the record; no hard deletion of user history. |
| FR-006 | RBAC | `Filters/RoleFilter.php`, `Models/TiketinStore.php`, `Config/Routes.php` | Implemented | TC-05/07/10/34/39 |  |
| FR-007 | Activate/deactivate account | `Controllers/ManagementController.php`, `Filters/AuthFilter.php` | Implemented | TC-06 |  |
| FR-008 | Add event | `Controllers/ManagementController.php` | Implemented | TC-08 |  |
| FR-009 | Edit event | `Controllers/ManagementController.php` | Implemented | TC-09/10 |  |
| FR-010 | Archive event | `Controllers/ManagementController.php` | Implemented | Inspection | Uses archival for historical integrity. |
| FR-011 | Upload poster | `Controllers/ManagementController.php` | Implemented | TC-11/12 |  |
| FR-012 | Choose event category | `Controllers/ManagementController.php` | Implemented | TC-08/15 |  |
| FR-013 | Event date and time | `Controllers/ManagementController.php`, `Views/frontend/event.php` | Implemented | TC-08 |  |
| FR-014 | Event venue and address | `Controllers/ManagementController.php`, `Views/frontend/event.php` | Implemented | TC-08/09/15 |  |
| FR-015 | Publication state | `Controllers/ManagementController.php`, `Models/EventCatalog.php` | Implemented | TC-08/14 |  |
| FR-016 | Public event list | `Controllers/EventController.php`, `Views/frontend/catalog.php` | Implemented | TC-14/48 |  |
| FR-017 | Search and event filters | `Controllers/EventController.php`, `Models/EventCatalog.php` | Implemented | TC-14/15 |  |
| FR-018 | Create ticket category | `Controllers/ManagementController.php` | Implemented | TC-13 |  |
| FR-019 | Set ticket price | `Controllers/ManagementController.php`, `Services/BookingService.php` | Implemented | TC-13/20 | Whole Rupiah. |
| FR-020 | Set quota | `Controllers/ManagementController.php` | Implemented | TC-13/17/19 |  |
| FR-021 | Sale window | `Controllers/ManagementController.php`, `Services/BookingService.php` | Implemented | TC-13/18 |  |
| FR-022 | Limit quantity per order | `Controllers/ManagementController.php`, `Services/BookingService.php` | Implemented | TC-13, inspection of limit check | 50 tickets per booking overall. |
| FR-023 | Display available stock | `Models/EventCatalog.php`, `Views/frontend/event.php` | Implemented | TC-15/21 |  |
| FR-024 | Stop sales when sold out | `Services/BookingService.php` | Implemented | TC-17/19 |  |
| FR-025 | Activate/deactivate ticket category | `Controllers/ManagementController.php`, `Services/BookingService.php` | Implemented | Inspection |  |
| FR-026 | Show event detail | `Controllers/EventController.php`, `Views/frontend/event.php` | Implemented | TC-14/49 |  |
| FR-027 | Select ticket categories | `Controllers/BookingController.php`, `Views/customer/checkout.php` | Implemented | TC-16/31 |  |
| FR-028 | Choose ticket quantity | `Views/customer/checkout.php`, `Services/BookingService.php` | Implemented | TC-16/17/31 |  |
| FR-029 | Calculate total | `Services/BookingService.php` | Implemented | TC-20 | Discount fixed at zero. |
| FR-030 | Capture customer/attendees | `Controllers/BookingController.php`, `Services/BookingService.php` | Implemented | TC-16/31 |  |
| FR-031 | Unique booking code | `Services/BookingService.php`, initial schema | Implemented | TC-16/19 |  |
| FR-032 | Persist booking | `Services/BookingService.php` | Implemented | TC-16/21 |  |
| FR-033 | Payment deadline | `Config/Tiketin.php`, `Services/BookingService.php` | Implemented | TC-22/28 |  |
| FR-034 | Close expired booking | `Services/BookingService.php`, `Commands/ExpireBookings.php` | Implemented | TC-22/28 | Configure a scheduler for background execution. |
| FR-035 | Booking history | `Controllers/BookingController.php`, `Views/customer/bookings.php` | Implemented | TC-23 with history walkthrough |  |
| FR-036 | Invoice summary | `Views/customer/booking.php`, `Views/customer/review.php` | Implemented | TC-20/49 |  |
| FR-037 | Create payment attempt | `Controllers/PaymentController.php`, `Services/PaymentService.php` | Implemented | TC-16/24 | Local simulated provider. |
| FR-038 | Payment gateway integration | `Services/PaymentProvider.php`, `Services/PaymentSimulator.php` | Partially Implemented | TC-23–28 for simulator; sandbox Not Run | No external gateway or sandbox credentials. |
| FR-039 | Receive provider notification | `Controllers/PaymentController.php` | Implemented | TC-25–27 | Local signed callback contract. |
| FR-040 | Verify callback | `Services/PaymentService.php`, `Services/PaymentSimulator.php` | Implemented | TC-25–28 |  |
| FR-041 | Update payment status | `Services/PaymentService.php` | Implemented | TC-23/24/28 |  |
| FR-042 | Store payment history | `Services/PaymentService.php`, `Views/customer/booking.php` | Implemented | TC-23/24 |  |
| FR-043 | Handle failed/expired payment | `Services/PaymentService.php`, `Services/BookingService.php` | Implemented | TC-22/24/28 |  |
| FR-044 | Transaction receipt | `Controllers/BookingController.php`, `Views/pdf/receipt.php` | Implemented | Receipt PDF in browser workflow | Labeled as simulation. |
| FR-045 | Issue after verified payment | `Services/PaymentService.php`, `Services/TicketService.php` | Implemented | TC-27/29/30/31 |  |
| FR-046 | Unique ticket code | `Services/TicketService.php`, initial schema | Implemented | TC-31 and schema inspection |  |
| FR-047 | QR for each ticket | `Services/QRCodeService.php` | Implemented | TC-32/33 |  |
| FR-048 | View personal tickets | `Controllers/ETicketController.php`, `Views/customer/tickets.php` | Implemented | TC-30/31/34 |  |
| FR-049 | Electronic ticket PDF | `Controllers/ETicketController.php`, `Views/pdf/ticket.php` | Implemented | TC-33/34 | One PDF per ticket. |
| FR-050 | Email delivery |  | Not Implemented | Not Run | No mail transport configured. |
| FR-051 | Event information on ticket | `Services/TicketService.php`, `Views/pdf/ticket.php` | Implemented | TC-33 and PDF inspection |  |
| FR-052 | Officer login | `Controllers/AuthController.php`, `Config/Routes.php` | Implemented | TC-05 |  |
| FR-053 | Scan QR with camera | `Views/officer/scanner.php`, `public/assets/js/scanner.js` | Implemented | TC-35/50 and camera workflow | Physical camera compatibility not tested. |
| FR-054 | Verify ticket authenticity and event | `Services/ValidationService.php` | Implemented | TC-35/37/38/39 |  |
| FR-055 | Verify payment for admission | `Services/ValidationService.php` | Implemented | TC-30/35 and inspection |  |
| FR-056 | Check usage status | `Services/ValidationService.php` | Implemented | TC-36/40 |  |
| FR-057 | Set Used on check-in | `Services/ValidationService.php` | Implemented | TC-35/40 |  |
| FR-058 | Reject previously used ticket | `Services/ValidationService.php` | Implemented | TC-36/40 |  |
| FR-059 | Record check-in time | `Services/ValidationService.php`, `Views/officer/scanner.php` | Implemented | TC-35/40 |  |
| FR-060 | Admin sees attendance recap | `Controllers/ReportController.php`, `Services/ReportService.php` | Implemented | TC-41/42, browser recap |  |
| FR-061 | Event list PDF/XLSX | `Services/ReportService.php`, `Controllers/ReportController.php` | Implemented | Shared export exercised by TC-41/42 |  |
| FR-062 | Ticket sales PDF/XLSX | `Services/ReportService.php`, `Controllers/ReportController.php` | Implemented | TC-43 dataset; shared export TC-41/42 |  |
| FR-063 | Payment transactions PDF/XLSX | `Services/ReportService.php`, `Controllers/ReportController.php` | Implemented | Shared export exercised by TC-41/42 | Includes multiple attempts and reconciliation state. |
| FR-064 | Revenue by event PDF/XLSX | `Services/ReportService.php`, `Controllers/ReportController.php` | Implemented | TC-43 dataset; shared export TC-41/42 | Whole transactions counted when narrowed by ticket category. |
| FR-065 | Sales by category PDF/XLSX | `Services/ReportService.php`, `Controllers/ReportController.php` | Implemented | Shared export exercised by TC-41/42 |  |
| FR-066 | Participants PDF/XLSX | `Services/ReportService.php`, `Controllers/ReportController.php` | Implemented | Shared export exercised by TC-41/42 | Lists issued tickets. |
| FR-067 | Attendance PDF/XLSX | `Services/ReportService.php`, `Controllers/ReportController.php` | Implemented | TC-41/42 |  |
| FR-068 | Dashboard analytics | `Services/ReportService.php`, `Views/management/dashboard.php` | Implemented | TC-43 and browser dashboard walkthrough |  |

| ID | Requirement | Location | Status | Test and result | Remaining limitation |
| --- | --- | --- | --- | --- | --- |
| NFR-001 | Homepage ≤3 sec | `Controllers/EventController.php`, local assets | Partially Implemented | Local smoke timing, see testing | No production load baseline. |
| NFR-002 | Hash passwords | `Controllers/AuthController.php`, `Controllers/ManagementController.php` | Implemented | TC-03/04 and inspection |  |
| NFR-003 | HTTPS for transactions | `Config/App.php`, `docs/deployment.md` | Partially Implemented | HTTPS deployment Not Run | Localhost is HTTP; staging must enable HTTPS. |
| NFR-004 | CSRF | `Config/Filters.php`, forms | Implemented | TC-44 | Signed webhook is the sole CSRF exception. |
| NFR-005 | Server validation | Controllers and services | Implemented | TC-02/12/17/18/25/26/37/38 |  |
| NFR-006 | Injection and output protection | `Models/TiketinStore.php`, views, Excel exporter | Implemented | TC-45/46 defensive smoke tests | No external penetration test. |
| NFR-007 | Database transactions | `Models/TiketinStore.php`, transactional services | Implemented | TC-19/22/27/28/40 |  |
| NFR-008 | Scale | Initial schema, transaction services | Partially Implemented | Concurrency tests TC-19/28/40 | No throughput benchmark; reports load filtered rows in memory. |
| NFR-009 | Usability | Views and local CSS | Implemented | TC-48–50 and UAT walkthrough | No formal user study. |
| NFR-010 | Modern desktop/mobile browsers | Bootstrap, Chrome, browser scanner | Partially Implemented | TC-48–50 in Chromium | Other browser engines and real devices not tested. |
| NFR-011 | Responsive views | `Views/layouts`, `public/assets/css/tiketin.css` | Implemented | TC-48–50 |  |
| NFR-012 | Uptime ≥99% | `docs/deployment.md` | Blocked | Not Run | Requires hosted measurement period. |
| NFR-013 | MVC architecture | Controllers, models, views, service layer | Implemented | Inspection, lint, suite |  |
| NFR-014 | Scheduled backups | `docs/deployment.md` | Partially Implemented | Not Run | Backup procedure documented; scheduling/restore rehearsal not provisioned. |
| NFR-015 | Audit activity | `TiketinStore::audit`, `PaymentService` | Implemented | TC-23/27 and activity/log inspection | Production retention not configured. |
