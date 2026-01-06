<?php
/**
 * Check Email Configuration
 * This will show you what email settings are currently configured
 */

echo "<h2>Email Configuration Check</h2>";
echo "<pre>";

// Try to load email config
@include "email_config.php";

echo "Current Configuration:\n";
echo "====================\n\n";

$smtpUsername = defined('SMTP_USERNAME') ? SMTP_USERNAME : 'NOT DEFINED';
$smtpPassword = defined('SMTP_PASSWORD') ? SMTP_PASSWORD : 'NOT DEFINED';
$smtpFromEmail = defined('SMTP_FROM_EMAIL') ? SMTP_FROM_EMAIL : 'NOT DEFINED';

echo "SMTP_USERNAME: " . ($smtpUsername === 'your-email@gmail.com' ? '❌ NOT CONFIGURED' : $smtpUsername) . "\n";
echo "SMTP_PASSWORD: " . ($smtpPassword === 'your-app-password' ? '❌ NOT CONFIGURED' : '***CONFIGURED***') . "\n";
echo "SMTP_FROM_EMAIL: " . ($smtpFromEmail === 'your-email@gmail.com' ? '❌ NOT CONFIGURED' : $smtpFromEmail) . "\n";
echo "SMTP_HOST: " . (defined('SMTP_HOST') ? SMTP_HOST : 'NOT DEFINED') . "\n";
echo "SMTP_PORT: " . (defined('SMTP_PORT') ? SMTP_PORT : 'NOT DEFINED') . "\n";
echo "SMTP_SECURE: " . (defined('SMTP_SECURE') ? SMTP_SECURE : 'NOT DEFINED') . "\n\n";

if ($smtpUsername === 'your-email@gmail.com' || $smtpPassword === 'your-app-password') {
    echo "❌ ERROR: Email is NOT configured!\n\n";
    echo "To fix:\n";
    echo "1. Open: C:\\xampp\\htdocs\\smartpark\\email_config.php\n";
    echo "2. Update these 3 lines:\n";
    echo "   - SMTP_USERNAME\n";
    echo "   - SMTP_PASSWORD\n";
    echo "   - SMTP_FROM_EMAIL\n";
    echo "3. Get Gmail App Password from: https://myaccount.google.com/security\n";
} else {
    echo "✅ Email configuration looks good!\n";
    echo "Try: http://localhost/smartpark/test_email.php\n";
}

echo "</pre>";
?>





