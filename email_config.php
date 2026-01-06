<?php
/**
 * Email Configuration for SmartPark
 * Update these settings with your email credentials
 */

// SMTP Configuration
// Try port 465 with SSL if 587 doesn't work
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 465); // Changed to 465 (SSL) - more reliable than 587
define('SMTP_SECURE', 'ssl'); // Changed to 'ssl' for port 465
define('SMTP_USERNAME', 'your-email@gmail.com');  // ⚠️ CHANGE THIS to your Gmail
define('SMTP_PASSWORD', 'your-app-password');      // ⚠️ CHANGE THIS to your Gmail App Password
define('SMTP_FROM_EMAIL', 'your-email@gmail.com'); // ⚠️ CHANGE THIS to your Gmail
define('SMTP_FROM_NAME', 'SmartPark');

// Development mode - set to false in production
define('DEVELOPMENT_MODE', true);

?>

