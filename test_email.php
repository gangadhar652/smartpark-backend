<?php
/**
 * Test Email Script
 * Use this to test if SMTP is working
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'PHPMailer.php';
require_once 'SMTP.php';
require_once 'Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

// Load email config
@include "email_config.php";

// Get settings
$smtpHost = defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com';
$smtpPort = defined('SMTP_PORT') ? SMTP_PORT : 465;
$smtpSecure = defined('SMTP_SECURE') ? SMTP_SECURE : 'ssl';
$smtpUsername = defined('SMTP_USERNAME') ? SMTP_USERNAME : 'your-email@gmail.com';
$smtpPassword = defined('SMTP_PASSWORD') ? SMTP_PASSWORD : 'your-app-password';
$smtpFromEmail = defined('SMTP_FROM_EMAIL') ? SMTP_FROM_EMAIL : 'your-email@gmail.com';

echo "<h2>SMTP Email Test</h2>";
echo "<pre>";
echo "Host: $smtpHost\n";
echo "Port: $smtpPort\n";
echo "Secure: $smtpSecure\n";
echo "Username: " . (empty($smtpUsername) || $smtpUsername === 'your-email@gmail.com' ? 'NOT CONFIGURED' : $smtpUsername) . "\n";
echo "Password: " . (empty($smtpPassword) || $smtpPassword === 'your-app-password' ? 'NOT CONFIGURED' : '***CONFIGURED***') . "\n";
echo "\n";

if ($smtpUsername === 'your-email@gmail.com' || $smtpPassword === 'your-app-password') {
    echo "❌ ERROR: Please update email_config.php with your Gmail credentials!\n";
    echo "\n";
    echo "Edit: C:\\xampp\\htdocs\\smartpark\\email_config.php\n";
    echo "Update:\n";
    echo "  - SMTP_USERNAME\n";
    echo "  - SMTP_PASSWORD\n";
    echo "  - SMTP_FROM_EMAIL\n";
    exit;
}

$mail = new PHPMailer(true);

try {
    // Enable debug output
    $mail->SMTPDebug = 2; // 0 = off, 1 = client, 2 = client and server
    $mail->Debugoutput = function($str, $level) {
        echo $str;
    };
    
    $mail->isSMTP();
    $mail->Host = $smtpHost;
    $mail->SMTPAuth = true;
    $mail->Username = $smtpUsername;
    $mail->Password = $smtpPassword;
    
    if ($smtpSecure === 'ssl') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    } else {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    }
    
    $mail->Port = $smtpPort;
    $mail->CharSet = 'UTF-8';
    $mail->Timeout = 30;
    
    // SSL options
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );
    
    $mail->setFrom($smtpFromEmail, 'SmartPark Test');
    $mail->addAddress($smtpUsername, 'Test User'); // Send to yourself
    $mail->isHTML(true);
    $mail->Subject = 'Test Email from SmartPark';
    $mail->Body = '<h2>Test Email</h2><p>If you receive this, SMTP is working correctly!</p>';
    $mail->AltBody = 'Test Email - If you receive this, SMTP is working correctly!';
    
    echo "\n--- Attempting to send email ---\n\n";
    $mail->send();
    echo "\n\n✅ SUCCESS: Email sent successfully!\n";
    echo "Check your inbox: $smtpUsername\n";
    
} catch (PHPMailerException $e) {
    echo "\n\n❌ ERROR: " . $mail->ErrorInfo . "\n";
    echo "\nTroubleshooting:\n";
    echo "1. Check if Gmail App Password is correct\n";
    echo "2. Make sure 2-Step Verification is enabled\n";
    echo "3. Check Windows Firewall (port $smtpPort)\n";
    echo "4. Try port 587 with TLS instead\n";
} catch (Exception $e) {
    echo "\n\n❌ ERROR: " . $e->getMessage() . "\n";
}

echo "</pre>";
?>





