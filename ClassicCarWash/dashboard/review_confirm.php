<?php
include("../db.php");
session_start();

if(!isset($_SESSION['customer_id'])){
    header("Location: ../login.php");
    exit();
}

$_SESSION['date'] = $_POST['date'];
$_SESSION['time'] = $_POST['time'];

$service_id = $_SESSION['service_id'];
$vehicle_id = $_SESSION['vehicle_id'];

$service = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM service WHERE service_id='$service_id'"));
$vehicle = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM vehicle WHERE vehicle_id='$vehicle_id'"));
?>
<head>
  <title>Reviwe Confirm</title>
  <link rel="stylesheet" href="../assets/style.css">



<h2>Review & Confirm</h2>
<p>Service: <?php echo $service['service_name']; ?></p>
<p>Vehicle: <?php echo $vehicle['vehicle_model']." - ".$vehicle['vehicle_color']; ?></p>
<p>Date: <?php echo $_SESSION['date']; ?></p>
<p>Time: <?php echo $_SESSION['time']; ?></p>
<p>Total: $<?php echo $service['price']; ?></p>

<form method="POST" action="confirm_booking.php">
  <button type="submit">Confirm Booking</button>
</form>
</head>
