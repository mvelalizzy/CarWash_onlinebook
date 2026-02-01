<?php
session_start();
if(!isset($_SESSION['customer_id'])){
    header("Location: ../login.php");
    exit();
}

$_SESSION['vehicle_id'] = $_POST['vehicle_id'];
?>
<head>
  <title>Choose Date & Time</title>
  <link rel="stylesheet" href="../assets/style.css">



<h2>Choose Date & Time</h2>
<form method="POST" action="review_confirm.php">
  <input type="date" name="date" required>
  <input type="time" name="time" required>
  <textarea name="notes" placeholder="Special requests..."></textarea>
  <button type="submit">Continue</button>
</form>
</head>
