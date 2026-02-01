<?php
$host = "127.0.0.1";   // or "localhost"
$user = "root";
$password = "Hellie@2003";
$dbname = "carwash";
$port = 3307;          // Workbench port

$conn = mysqli_connect($host, $user, $password, $dbname, $port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
