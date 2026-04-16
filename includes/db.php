<?php
// ============================================
// Database Connection File
// Edit the credentials below to match yours
// ============================================

define('DB_HOST',   'localhost');
define('DB_USER',   'root');       // your MySQL username
define('DB_PASS',   '');           // your MySQL password (blank for XAMPP default)
define('DB_NAME',   'profactory');
define('DB_CHARSET','utf8mb4');

// Create connection using MySQLi
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Set character encoding
$conn->set_charset(DB_CHARSET);

// Check if connection failed
if ($conn->connect_error) {
    die('<div style="padding:20px;background:#f44336;color:#fff;font-family:sans-serif;">
        <strong>Database Error:</strong> Cannot connect to database.<br>
        Make sure MySQL is running and the credentials in includes/db.php are correct.<br>
        Error: ' . $conn->connect_error . '
    </div>');
}
?>
