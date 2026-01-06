<?php
// Ensure no output before this point
if (ob_get_level()) ob_end_clean();
ob_start();

error_reporting(0);
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    ob_end_clean();
    http_response_code(200);
    exit;
}

function sendJson($data) {
    ob_end_clean();
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        $json = json_encode(["status" => "error", "message" => "JSON encoding failed"]);
    }
    echo $json;
    exit;
}

// Register shutdown function to catch fatal errors
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        ob_end_clean();
        echo json_encode(["status" => "error", "message" => "Server error occurred"]);
        exit;
    }
});

// Load PHPMailer files
@require_once 'PHPMailer.php';
@require_once 'SMTP.php';
@require_once 'Exception.php';

// Load email configuration
$configFile = __DIR__ . '/email_config.php';
if (file_exists($configFile)) {
    include $configFile;
}

// ⚠️ DIRECT CONFIGURATION - Update these values directly here if email_config.php doesn't work
// Uncomment and fill these if email_config.php is not being read:
/*
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');
define('SMTP_USERNAME', 'dereddygangadharreddy@gmail.com');  // Your Gmail
define('SMTP_PASSWORD', 'YOUR_APP_PASSWORD_HERE');            // Your Gmail App Password
define('SMTP_FROM_EMAIL', 'dereddygangadharreddy@gmail.com'); // Your Gmail
define('SMTP_FROM_NAME', 'SmartPark');
define('DEVELOPMENT_MODE', true);
*/

include "db.php";

if (!isset($conn) || $conn === null) {
    sendJson(["status" => "error", "message" => "Database connection failed. Please check:\n1. XAMPP MySQL is running\n2. Database 'smartpark' exists\n3. Check db.php configuration"]);
}

if (isset($conn->connect_error) && $conn->connect_error) {
    sendJson(["status" => "error", "message" => "Database connection error: " . $conn->connect_error]);
}

$input = @file_get_contents("php://input");
if ($input === false) {
    sendJson(["status" => "error", "message" => "Failed to read input"]);
}

$data = @json_decode($input, true);
if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
    sendJson(["status" => "error", "message" => "Invalid JSON input"]);
}

if (empty($data['email'])) {
    sendJson(["status" => "error", "message" => "Email is required"]);
}

$email = trim($data['email']);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendJson(["status" => "error", "message" => "Invalid email format"]);
}

// Check if users table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'users'");
if (!$tableCheck) {
    $error = $conn->error ?: "Unknown error";
    sendJson(["status" => "error", "message" => "Database error: " . $error]);
}
if ($tableCheck->num_rows == 0) {
    sendJson(["status" => "error", "message" => "Users table does not exist. Please run create_table.sql in phpMyAdmin."]);
}

// Get user information - try different column combinations
$stmt = $conn->prepare("SELECT email, full_name FROM users WHERE email = ?");
if (!$stmt) {
    // Try without full_name if it doesn't exist
    $stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
    if (!$stmt) {
        $error = $conn->error ?: "Failed to prepare statement";
        sendJson(["status" => "error", "message" => "Database query failed: " . $error]);
    }
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    sendJson(["status" => "success", "message" => "If the email exists, an OTP has been sent", "email_sent" => false]);
}

$user = $result->fetch_assoc();
$userName = isset($user['full_name']) ? $user['full_name'] : (isset($user['name']) ? $user['name'] : 'User');

$otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
$expiresAt = date('Y-m-d H:i:s', strtotime('+10 minutes'));

// Create table if needed
$tableCheck = @$conn->query("SHOW TABLES LIKE 'password_resets'");
if (!$tableCheck || $tableCheck->num_rows == 0) {
    $sql = "CREATE TABLE IF NOT EXISTS password_resets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL,
        otp VARCHAR(6) NOT NULL,
        expires_at TIMESTAMP NOT NULL,
        used TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_email (email),
        INDEX idx_otp (otp),
        INDEX idx_expires (expires_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    @$conn->query($sql);
}

// Delete old OTPs
@$conn->query("DELETE FROM password_resets WHERE email = '" . $conn->real_escape_string($email) . "' OR expires_at < NOW()");

// Insert OTP
$stmt = @$conn->prepare("INSERT INTO password_resets (email, otp, expires_at) VALUES (?, ?, ?)");
if (!$stmt) {
    sendJson(["status" => "error", "message" => "Failed to prepare statement"]);
}

$stmt->bind_param("sss", $email, $otp, $expiresAt);
if (!$stmt->execute()) {
    sendJson(["status" => "error", "message" => "Failed to store OTP"]);
}

// Get email configuration (with defaults if config file doesn't exist)
$smtpHost = defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com';
$smtpPort = defined('SMTP_PORT') ? SMTP_PORT : 587;
$smtpSecure = defined('SMTP_SECURE') ? SMTP_SECURE : 'tls';

// ⚠️ QUICK FIX: Update these 3 lines directly here if email_config.php is not working
$smtpUsername = defined('SMTP_USERNAME') ? SMTP_USERNAME : 'dereddygangadharreddy@gmail.com';  // ⚠️ UPDATE: Your Gmail
$smtpPassword = defined('SMTP_PASSWORD') ? SMTP_PASSWORD : 'YOUR_APP_PASSWORD_HERE';            // ⚠️ UPDATE: Your Gmail App Password (16 chars, no spaces)
$smtpFromEmail = defined('SMTP_FROM_EMAIL') ? SMTP_FROM_EMAIL : 'dereddygangadharreddy@gmail.com'; // ⚠️ UPDATE: Your Gmail
$smtpFromName = defined('SMTP_FROM_NAME') ? SMTP_FROM_NAME : 'SmartPark';
$developmentMode = defined('DEVELOPMENT_MODE') ? DEVELOPMENT_MODE : true;

// Try to send email
$phpmailerAvailable = class_exists('PHPMailer\PHPMailer\PHPMailer');
$emailSent = false;
$emailError = "";

if ($phpmailerAvailable) {
    try {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        // Enable verbose debug output (uncomment for troubleshooting)
        // $mail->SMTPDebug = 2; // Shows detailed SMTP connection logs
        
        $mail->isSMTP();
        $mail->Host = $smtpHost;
        $mail->SMTPAuth = true;
        $mail->Username = $smtpUsername;
        $mail->Password = $smtpPassword;
        
        // Set encryption based on config
        if ($smtpSecure === 'ssl') {
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
        } else {
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        }
        
        $mail->Port = $smtpPort;
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = 30; // Increased timeout
        
        // SSL/TLS options to handle certificate issues
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
        
        // Only proceed if credentials are configured
        if ($smtpUsername === 'your-email@gmail.com' || $smtpPassword === 'your-app-password' || $smtpPassword === 'YOUR_APP_PASSWORD_HERE' || empty($smtpPassword)) {
            throw new Exception("Email not configured. Please update forgot_password.php (line 164-166) with your Gmail App Password, or update email_config.php");
        }
        
        $mail->setFrom($smtpFromEmail, $smtpFromName);
        $mail->addAddress($email, $userName);
        $mail->isHTML(true);
        $mail->Subject = 'Password Reset OTP - SmartPark';
        $mail->Body = "<html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background-color: #2196F3; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                    .content { padding: 20px; background-color: #f9f9f9; border-radius: 0 0 8px 8px; }
                    .otp-box { background-color: #E3F2FD; padding: 20px; text-align: center; margin: 20px 0; border-radius: 8px; }
                    .otp-code { font-size: 32px; font-weight: bold; color: #1976D2; letter-spacing: 5px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>SmartPark</h1>
                    </div>
                    <div class='content'>
                        <h2>Password Reset OTP</h2>
                        <p>Hello $userName,</p>
                        <p>You have requested to reset your password. Use the OTP below to verify your identity:</p>
                        <div class='otp-box'>
                            <div class='otp-code'>$otp</div>
                        </div>
                        <p>This OTP will expire in 10 minutes.</p>
                        <p>If you didn't request this, please ignore this email.</p>
                    </div>
                </div>
            </body>
        </html>";
        $mail->AltBody = "Password Reset OTP\n\nHello $userName,\n\nYou have requested to reset your password. Your OTP is: $otp\n\nThis OTP will expire in 10 minutes.\n\nIf you didn't request this, please ignore this email.";
        
        $mail->send();
        $emailSent = true;
    } catch (PHPMailer\PHPMailer\Exception $e) {
        $emailSent = false;
        $emailError = $mail->ErrorInfo;
    } catch (Exception $e) {
        $emailSent = false;
        $emailError = $e->getMessage();
    }
} else {
    $emailError = "PHPMailer class not found. Make sure PHPMailer.php, SMTP.php, and Exception.php are in the same directory.";
}

// Return response with OTP (always in development mode, or if email failed)
if ($developmentMode || !$emailSent) {
    $message = "OTP generated";
    if (!$emailSent) {
        if (!empty($emailError)) {
            $message .= " (Email failed: " . substr($emailError, 0, 100) . ")";
        } else {
            $message .= " (Email not configured. Update forgot_password.php with your Gmail credentials)";
        }
    } else {
        $message = "OTP sent to your email";
    }
    
    sendJson([
        "status" => "success", 
        "message" => $message,
        "email_sent" => $emailSent,
        "otp" => $otp  // OTP included for testing
    ]);
} else {
    sendJson([
        "status" => "success", 
        "message" => "OTP sent to your email",
        "email_sent" => true
    ]);
}

$conn->close();
ob_end_flush();
?>
