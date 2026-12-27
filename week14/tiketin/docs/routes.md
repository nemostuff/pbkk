# Route contract

`app/Config/Routes.php` is the executable route list. Run `php spark routes` to inspect all methods and filters. HTML update and archive forms submit `POST` with `_method=PUT` or `_method=DELETE`.

| Audience | Routes |
| --- | --- |
| Public | `GET /`, `/events`, `/events/{slug}`, `/login`, `/register`, `/ketentuan-demo`; `POST /auth/login`, `/auth/register`, `/logout` |
| Customer | `GET /customer/dashboard`, `/customer/profile`, `/customer/bookings`, `/customer/bookings/{code}`, `/customer/bookings/{code}/receipt`, `/customer/tickets`, `/customer/tickets/{code}/pdf`, `/customer/checkout/{slug}`; `POST /customer/profile`, `/customer/checkout/{slug}`, `/customer/bookings`, `/customer/bookings/{code}/cancel`, `/customer/payments` |
| Admin / organizer | `GET /{role}/dashboard`, `/events`, `/ticket-categories`, `/bookings`, `/payments`, `/participants`, `/scanner`, `/check-ins`, `/reports`, `/reports/{pdf\|xlsx}` under the role prefix. State changes: `POST` collection creation, booking cancellation, simulation and check-in; `PUT` and `DELETE` individual event/ticket category; `GET` `/new` and `/{id}` forms |
| Admin only | `/admin/users` and `/admin/event-categories` collection and form routes with `GET`, `POST`, `PUT`, `DELETE`; `POST /admin/events/{id}/officers`; `GET` and `POST /admin/settings` |
| Officer | `GET /officer/dashboard`, `/officer/events`, `/officer/scanner`, `/officer/check-ins`; `POST /officer/validate` |
| Provider | `POST /webhooks/payment` with signed JSON, independent of browser sessions |

Anonymous requests to role routes redirect to login. A mismatched role returns 403. A resource outside the customer's or organizer's scope generally returns 404; scanner event authorization returns 403. Webhook replies use JSON and HTTP status codes.
