<?php
/**
 * Debug Email - Shows detailed information about email configuration
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Email Configuration Debug</h2>";
echo "<pre>";

// Load email config
$configLoaded = @include "email_config.php";

echo "Config file loaded: " . ($configLoaded ? "YES" : "NO") . "\n\n";

// Check if constants are defined
$smtpUsername = defined('SMTP_USERNAME') ? SMTP_USERNAME : 'NOT DEFINED';
$smtpPassword = defined('SMTP_PASSWORD') ? SMTP_PASSWORD : 'NOT DEFINED';
$smtpFromEmail = defined('SMTP_FROM_EMAIL') ? SMTP_FROM_EMAIL : 'NOT DEFINED';

echo "SMTP_USERNAME: " . $smtpUsername . "\n";
echo "SMTP_PASSWORD: " . (strlen($smtpPassword) > 0 && $smtpPassword !== 'your-app-password' ? '***SET*** (' . strlen($smtpPassword) . ' chars)' : 'NOT SET') . "\n";
echo "SMTP_FROM_EMAIL: " . $smtpFromEmail . "\n";
echo "SMTP_HOST: " . (defined('SMTP_HOST') ? SMTP_HOST : 'NOT DEFINED') . "\n";
echo "SMTP_PORT: " . (defined('SMTP_PORT') ? SMTP_PORT : 'NOT DEFINED') . "\n";
echo "SMTP_SECURE: " . (defined('SMTP_SECURE') ? SMTP_SECURE : 'NOT DEFINED') . "\n\n";

// Check if PHPMailer files exist
echo "PHPMailer Files:\n";
echo "  PHPMailer.php: " . (file_exists('PHPMailer.php') ? 'EXISTS' : 'MISSING') . "\n";
echo "  SMTP.php: " . (file_exists('SMTP.php') ? 'EXISTS' : 'MISSING') . "\n";
echo "  Exception.php: " . (file_exists('Exception.php') ? 'EXISTS' : 'MISSING') . "\n\n";

// Try to load PHPMailer
require_once 'PHPMailer.php';
require_once 'SMTP.php';
require_once 'Exception.php';

use PHPMailer\PHPMailer\PHPMailer;

$phpmailerAvailable = class_exists('PHPMailer\PHPMailer\PHPMailer');
echo "PHPMailer class available: " . ($phpmailerAvailable ? 'YES' : 'NO') . "\n\n";

if ($smtpUsername === 'your-email@gmail.com' || $smtpPassword === 'your-app-password' || $smtpPassword === 'NOT DEFINED') {
    echo "❌ ERROR: Email configuration not updated!\n";
    echo "\nPlease update C:\\xampp\\htdocs\\smartpark\\email_config.php\n";
    echo "Update lines 12, 13, and 14 with your Gmail credentials.\n";
    exit;
}

// Try to send a test email
echo "Attempting to send test email...\n";
echo "─────────────────────────────────────\n\n";

try {
    $mail = new PHPMailer(true);
    
    // Enable full debug output
    $mail->SMTPDebug = 2;
    $mail->Debugoutput = function($str, $level) {
        echo htmlspecialchars($str);
    };
    
    $mail->isSMTP();
    $mail->Host = defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = $smtpUsername;
    $mail->Password = $smtpPassword;
    
    $smtpSecure = defined('SMTP_SECURE') ? SMTP_SECURE : 'ssl';
    if ($smtpSecure === 'ssl') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    } else {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    }
    
    $mail->Port = defined('SMTP_PORT') ? SMTP_PORT : 465;
    $mail->CharSet = 'UTF-8';
    $mail->Timeout = 30;
    
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );
    
    $mail->setFrom($smtpFromEmail, 'SmartPark Debug');
    $mail->addAddress($smtpUsername, 'Test');
    $mail->isHTML(true);
    $mail->Subject = 'Test Email from SmartPark';
    $mail->Body = '<h2>Test Email</h2><p>If you receive this, email is working!</p>';
    $mail->AltBody = 'Test Email - If you receive this, email is working!';
    
    $mail->send();
    
    echo "\n\n✅ SUCCESS: Email sent successfully!\n";
    echo "Check your inbox: $smtpUsername\n";
    echo "Also check spam folder.\n";
    
} catch (Exception $e) {
    echo "\n\n❌ ERROR: " . $e->getMessage() . "\n";
    if (isset($mail)) {
        echo "PHPMailer Error: " . $mail->ErrorInfo . "\n";
    }
    echo "\nCommon fixes:\n";
    echo "1. Check Gmail App Password is correct (16 chars, no spaces)\n";
    echo "2. Make sure 2-Step Verification is enabled\n";
    echo "3. Try port 587 with TLS instead of 465 with SSL\n";
    echo "4. Check Windows Firewall\n";
}

echo "</pre>";
?>





