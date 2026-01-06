<?php
// Database connection only - no output
// Suppress any warnings/errors that might output text
error_reporting(0);
ini_set('display_errors', 0);

$conn = new mysqli("localhost", "root", "", "smartpark");

if ($conn->connect_error) {
    // Don't output here - let calling file handle errors
    // Connection will be null, calling file should check
    $conn = null;
}
?>









