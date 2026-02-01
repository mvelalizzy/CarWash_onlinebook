
<head>
  <title>Confirm Booking</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<?php
include("../db.php");
session_start();

if(!isset($_SESSION['customer_id'])){
    header("Location: ../login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];
$vehicle_id = $_SESSION['vehicle_id'];
$service_id = $_SESSION['service_id'];
$date = $_SESSION['date'];
$time = $_SESSION['time'];

$sql = "INSERT INTO booking (customer_id, vehicle_id, service_id, date, time, status) 
        VALUES ('$customer_id','$vehicle_id','$service_id','$date','$time','pending')";
if(mysqli_query($conn, $sql)){
    echo "Booking created successfully! <a href='dashboard.php'>Go to Dashboard</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
