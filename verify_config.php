<?php
/**
 * Verify Email Configuration
 * This will show you exactly what's configured
 */

echo "<h2>Email Configuration Verification</h2>";
echo "<pre>";

// Load the config
include "forgot_password.php";

// But we need to check what's actually being used
// Let's read the file directly
$file = file_get_contents('forgot_password.php');

echo "Checking forgot_password.php file...\n";
echo "─────────────────────────────────────\n\n";

// Check for the password line
if (preg_match('/\$smtpPassword\s*=.*?[\'"]([^\'"]+)[\'"]/', $file, $matches)) {
    $passwordValue = $matches[1];
    echo "Current SMTP Password value: ";
    if ($passwordValue === 'YOUR_APP_PASSWORD_HERE' || $passwordValue === 'your-app-password' || $passwordValue === 'your-app-password') {
        echo "❌ NOT CONFIGURED\n";
        echo "\nYou need to replace: '$passwordValue'\n";
        echo "With your actual Gmail App Password (16 characters, no spaces)\n";
    } else {
        echo "✅ CONFIGURED (" . strlen($passwordValue) . " characters)\n";
    }
} else {
    echo "Could not find SMTP password configuration\n";
}

echo "\n";
echo "To fix:\n";
echo "1. Open: C:\\xampp\\htdocs\\smartpark\\forgot_password.php\n";
echo "2. Find line 167 (look for: \$smtpPassword)\n";
echo "3. Replace 'YOUR_APP_PASSWORD_HERE' with your Gmail App Password\n";
echo "4. Get App Password from: https://myaccount.google.com/security\n";
echo "5. Save the file\n";

echo "</pre>";
?>





