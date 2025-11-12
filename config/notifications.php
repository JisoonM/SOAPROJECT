<?php
// config/notifications.php
// Configure email (PHPMailer) and SMS (Semaphore) settings here.
return [
    'email' => [
        // If PHPMailer is installed in libraries/phpmailer, the send script will use it.
        'from_email' => 'no-reply@school.local',
        'from_name' => 'School Name',
        // SMTP settings (optional). If empty, PHP mail() will be used as fallback.
        'smtp_host' => '',
        'smtp_port' => 587,
        'smtp_user' => '',
        'smtp_pass' => '',
        'smtp_secure' => 'tls',
    ],
    'sms' => [
        // Semaphore credentials (not required for MVP). Add if you want SMS support.
        'semaphore_api_key' => '',
        'semaphore_from' => '',
    ],
    'reminder_days_before_due' => 7, // used by cron when deciding which SOAs to queue
];
