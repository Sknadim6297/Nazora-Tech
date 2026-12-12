<?php
/**
 * Example server configuration template for Hostinger (DO NOT store real secrets in git).
 *
 * To activate on Hostinger:
 *   1. Preferred: save a copy one folder ABOVE public_html as `nazora-config.php`
 *      (for example: /home/<user>/domains/nazora.tech/nazora-config.php).
 *      Fallback: save as `storage/config.local.php` inside the project (blocked by .htaccess and .gitignore).
 *   2. Create and verify the info@nazora.tech mailbox in Hostinger Email, then fill SMTP_PASSWORD on the server.
 *   3. Fill in the real mailbox password only on the server, never in the repository.
 */

return [
    'SITE_CONTACT_EMAIL' => 'info@nazora.tech',
    'SMTP_HOST' => 'smtp.hostinger.com',
    'SMTP_PORT' => '465',
    'SMTP_ENCRYPTION' => 'ssl',
    'SMTP_USERNAME' => 'info@nazora.tech',
    'SMTP_PASSWORD' => 'REPLACE_WITH_MAILBOX_PASSWORD', // mailbox password, typed only on the server
    'SMTP_FROM_EMAIL' => 'info@nazora.tech',
    'SMTP_FROM_NAME' => 'Nazora Tech',
    'CONTACT_NOTIFY_EMAIL' => 'info@nazora.tech', // enquiry notifications land here
    'CONTACT_AUTOREPLY' => '1',
    // Backups (defaults to ../nazora-backups outside public_html on Hostinger, or storage/backups)
    'BACKUP_DIR' => '',
    'BACKUP_KEEP_COUNT' => '14', // set to '0' to disable pruning

    // Optional overrides
    'GA4_MEASUREMENT_ID' => '',  // e.g. G-XXXXXXXXXX once created
    // Google Search Console HTML-tag token only (paste from GSC → Ownership verification → HTML tag).
    // Leave blank until you have a real token. DNS verification needs no code change.
    'GOOGLE_SITE_VERIFICATION' => '',
];
