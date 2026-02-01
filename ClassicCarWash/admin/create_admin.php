<?php
include("../db.php"); // make sure db.php connects to your carwash database

$name = "Hellena Shombe";
$email = "admin@carwash.com";
$phone = "0793232608";
$role = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);

$sql = "INSERT INTO admin (name, email, phone, role, password) 
        VALUES ('$name','$email','$phone','$role','$password')";
mysqli_query($conn, $sql);
echo "Admin account created!";
?>
