<?php
session_start();
include("../db.php");
// Protect admin access 
 if(!isset($_SESSION['admin_id']))
  { header("Location: adminlogin.php"); // or a dedicated admin_login.php 
   exit(); }
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <h1>Admin Dashboard</h1>
  <ul>
    <li><a href="manage_service.php">Manage Services</a></li>
    <li><a href="view_bookings.php">View Bookings</a></li>
    <li><a href="generate_reports.php">Generate Reports</a></li>
    <li><a href="update_status.php">Update Status</a></li>
    <li><a href="adminlogout.php">Logout</a></li>
  </ul>
</body>
</html>
