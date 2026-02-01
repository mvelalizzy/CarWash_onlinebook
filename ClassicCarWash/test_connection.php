<?php
// Database connection details
$host = "localhost";   // XAMPP default
$user = "root";        // XAMPP default user
$password = "";        // XAMPP default password is empty
$dbname = "carwash";   // Make sure this database exists in phpMyAdmin

// Try to connect
$conn = mysqli_connect($host, $user, $password, $dbname);

// Check connection
if (!$conn) {
    die("❌ Connection failed: " . mysqli_connect_error());
} else {
    echo "✅ Connected successfully to database: " . $dbname;
}
?>
