# SOA Management System (Starter)

This is a starter scaffold for a Statement of Account (SOA) Management System built with PHP and MySQL. It's intended to run on a local XAMPP/WAMP/LAMP setup.

Quick setup:

1. Place the `SOA` folder under your web root (already at `c:\xampp2\htdocs\SOA`).
2. Import the database schema: use phpMyAdmin or the mysql CLI to import `database/soa_system.sql`.
3. Update `config/database.php` with your DB credentials if different from defaults.
4. Start Apache & MySQL (via XAMPP control panel).
5. Visit `http://localhost/SOA` and login with (temporary):
   - username: admin
   - password: admin

Notes:
- This is a minimal starter. Replace the simple login with a proper `users` table and password hashing (password_hash/password_verify).
- Implement CSRF protection, input validation, and stronger permission checks before production use.

Next steps to implement:
- Full students CRUD with guardians management
- Payments recording and receipt generation
- SOA generation engine and PDF export
- Notification integration (Semaphore/SMS, PHPMailer)
- Reports and dashboard charts
- Unit tests and validation

---

## Testing features (notifications & mailer)

This section explains how to configure and test the notification system (email reminder queue) and the mailer used to send emails. Follow these steps on your local Windows/XAMPP environment.

1) Configure email settings

 - Open `config/notifications.php` and set the `email` block.
 - If you have SMTP credentials (recommended), fill in `smtp_host`, `smtp_port`, `smtp_user`, `smtp_pass` and `smtp_secure`.
 - Example (Gmail SMTP - not recommended for production without app password):

```php
'email' => [
      'from_email' => 'no-reply@wellspring.local',
      'from_name' => 'Wellspring of Grace',
      'smtp_host' => 'smtp.gmail.com',
      'smtp_port' => 587,
      'smtp_user' => 'your.email@gmail.com',
      'smtp_pass' => 'your_smtp_password_or_app_password',
      'smtp_secure' => 'tls',
],
```

If you don't configure SMTP, the system will fall back to PHP's `mail()` function which often requires additional setup on Windows.

2) Install PHPMailer (optional but recommended)

 - If you want to use PHPMailer, install it with Composer in the project root:

PowerShell
```powershell
cd C:\xampp2\htdocs\SOA
composer require phpmailer/phpmailer
```

 - Alternatively, place PHPMailer under `libraries/phpmailer` and ensure the autoloader or include path is correct.

3) Queue notifications (cron or manual)

 - The project includes a CLI script that queues reminders based on outstanding SOA balances:
    `cron/daily_notification.php`

 - Run it manually from PowerShell to create queued reminders:

PowerShell
```powershell
php C:\xampp2\htdocs\SOA\cron\daily_notification.php
```

 - After running the script you should see queued notifications in the UI: `Modules -> Notifications -> Queue` (or visit `http://localhost/SOA/modules/notifications/index.php`).

4) Send queued notifications from the UI

 - Open the Notification Queue page in your browser.
 - Select one or more notifications and click **Send Selected**, or use **Send All** to process the queue.
 - The send logic uses PHPMailer if available and falls back to `mail()`.

5) Verify results and history

 - Sent messages are updated to `status = 'sent'` and `sent_at` is set. Failed attempts will set `status = 'failed'`.
 - Visit `Modules -> Notifications -> History` (`modules/notifications/history.php`) to review recent notifications and details.

6) Troubleshooting

 - If emails fail with PHPMailer, check the exception message returned by the UI (or logs) and verify SMTP credentials, ports, and allowed network access.
 - On Windows, `mail()` often doesn't work out-of-the-box. Prefer an SMTP provider or install a local SMTP relay.
 - If you see `SMS sending not configured` in send.php, it's because Semaphore (SMS) credentials are empty. Add `semaphore_api_key` and `semaphore_from` in `config/notifications.php` to enable SMS sending.

7) Testing manually (quick example)

 - Create a test student and ensure they have a primary guardian (use `Students -> Add Student`).
 - Create a payment so that the SOA has a balance, or run the `daily_notification.php` script which looks for SOA records with `current_balance > 0`.
 - Open the Notification Queue page and send the queued email(s).

---

## Testing other related features

- Recording payments and generating SOA

 1. Add a student (Students -> Add Student) and a primary guardian.
 2. Record a payment at `Modules -> Payments -> Record Payment` (or open the payment form for a specific student: `modules/payments/add.php?student_id=<id>`).
 3. After saving a payment the system will update/create the SOA record for the payment's month/year and redirect to the SOA generation page, which you can print.

- Running the migration to add guardian fields to payments

   - A migration script is included: `database/migrations/20251103_add_guardian_to_payments.sql`.
   - Run it via PowerShell (adjust credentials as needed):

PowerShell
```powershell
mysql -u root -p soa_system < "C:\xampp2\htdocs\SOA\database\migrations\20251103_add_guardian_to_payments.sql"
```

---

If you want, I can add step-by-step screenshots or create a small test script to auto-populate test students/payments/notifications for QA. Tell me which you'd prefer and I will add it.

