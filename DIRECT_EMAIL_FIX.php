<?php
/**
 * DIRECT EMAIL FIX
 * If email_config.php is not working, use this file to configure email directly
 * 
 * INSTRUCTIONS:
 * 1. Open forgot_password.php
 * 2. Find the section that says "DIRECT CONFIGURATION"
 * 3. Uncomment the lines (remove /* and */)
 * 4. Replace YOUR_APP_PASSWORD_HERE with your actual Gmail App Password
 * 5. Save the file
 */

echo "<h2>Direct Email Configuration Fix</h2>";
echo "<pre>";

echo "To fix email sending directly in forgot_password.php:\n\n";
echo "1. Open: C:\\xampp\\htdocs\\smartpark\\forgot_password.php\n\n";
echo "2. Find this section (around line 50):\n";
echo "   // ⚠️ DIRECT CONFIGURATION\n\n";
echo "3. Uncomment the lines (remove /* and */)\n\n";
echo "4. Update these values:\n";
echo "   - SMTP_USERNAME: your Gmail address\n";
echo "   - SMTP_PASSWORD: your Gmail App Password (16 chars)\n";
echo "   - SMTP_FROM_EMAIL: your Gmail address\n\n";
echo "5. Save the file\n\n";
echo "Example:\n";
echo "─────────────────────────────────────\n";
echo "define('SMTP_USERNAME', 'dereddygangadharreddy@gmail.com');\n";
echo "define('SMTP_PASSWORD', 'abcdefghijklmnop');  // Your App Password\n";
echo "define('SMTP_FROM_EMAIL', 'dereddygangadharreddy@gmail.com');\n";
echo "─────────────────────────────────────\n\n";
echo "Then test: http://localhost/smartpark/test_email.php\n";

echo "</pre>";
?>





