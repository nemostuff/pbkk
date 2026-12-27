# Deployment and local environment

The quiz runs on Windows using XAMPP PHP 8.2.12, an existing MariaDB 10.4.32 server bound to `127.0.0.1:3311`, Composer 2.11.3, and Chrome. The app account has access only to `db_tiketin` and `db_tiketin_test`. PHP uses an additional INI directory in the OpenCode temporary folder to enable `intl`, `zip`, `gd`, and `sqlite3` without editing XAMPP globally. Port 8083 was chosen because 8080 was already occupied.

Restart on this workstation from `week14/tiketin` in PowerShell:

```powershell
$env:Path = "C:\xampp\php;$env:Path"
$env:PHP_INI_SCAN_DIR = "$env:LOCALAPPDATA\Temp\opencode\tiketin-ini"
php spark serve --host localhost --port 8083
```

Use a PHP configuration with the required extensions on another workstation. Set `app.baseURL` to the actual address. If MariaDB is stopped, start the configured instance before starting the application. Only the `public/` directory is a document root. Keep `.env` private and `writable/` writable by the PHP process. When deploying under Nginx, serve `/uploads/events/` with a dedicated `^~` static location, matching only `[a-f0-9]{40}\.webp`, and return 404 for any other file in that location. `public/uploads/events/.htaccess` applies the allowlist on Apache with `AllowOverride` enabled.

## Expiration schedule

On Linux, a deployment cron entry can run once a minute; replace `/srv/tiketin` with the installation path:

```cron
* * * * * cd /srv/tiketin && /usr/bin/php spark bookings:expire
```

On Windows, use Task Scheduler with a one-minute repeating trigger. Program `C:\xampp\php\php.exe`, arguments `spark bookings:expire`, and **Start in** set to the project directory. Ensure the scheduled process gets a PHP configuration with the enabled extensions.

## Staging and production

Run Composer from the lockfile and migrate before starting the server. Configure HTTPS, `app.forceGlobalSecureRequests = true`, `cookie.secure = true`, and appropriate proxy configuration. Use a least-privilege database account, backups via `mysqldump --single-transaction db_tiketin` (store securely and test restores), and monitor queue/scheduler errors, callback reconciliation, and application logs. Demo seeding and the payment simulator are disabled in production. There is no hosted production deployment, tested uptime or external payment provider in this submission.
