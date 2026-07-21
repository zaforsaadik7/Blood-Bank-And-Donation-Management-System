<?php
// Define base URL - Update this to match your actual path
define('BASE_URL', 'http://localhost/Blood-Bank-And-Donation-Management-System-master_ORIGINAL - Copy - Copy');

// Database connection parameters
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'blood_donation');

// Include database connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME) or die("Connection error");
?> 