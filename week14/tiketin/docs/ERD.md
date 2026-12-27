# ERD

```mermaid
erDiagram
    ROLES ||--o{ USERS : grants
    USERS ||--o{ EVENTS : organizes
    EVENT_CATEGORIES ||--o{ EVENTS : categorizes
    EVENTS ||--o{ TICKET_CATEGORIES : offers
    USERS ||--o{ BOOKINGS : places
    EVENTS ||--o{ BOOKINGS : receives
    BOOKINGS ||--o{ BOOKING_ITEMS : contains
    TICKET_CATEGORIES ||--o{ BOOKING_ITEMS : prices
    BOOKINGS ||--o{ PAYMENTS : attempts
    BOOKINGS o|--o| PAYMENTS : settled_by
    PAYMENTS o|--o{ PAYMENT_LOGS : reports
    BOOKING_ITEMS ||--o{ E_TICKETS : issues
    E_TICKETS ||--o| CHECK_INS : admits
    USERS ||--o{ CHECK_INS : validates
    USERS ||--o{ ACTIVITY_LOGS : generates
    EVENTS ||--o{ EVENT_OFFICERS : assigns
    USERS ||--o{ EVENT_OFFICERS : serves
    APP_SETTINGS {
        varchar setting_key PK
        int setting_value
    }
```

`check_ins` stores successful admissions only, so each ticket can have at most one row. `payment_logs` may lack a payment link for invalid or unmatched deliveries.
