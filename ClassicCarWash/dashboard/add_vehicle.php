<?php
session_start();
include("../db.php");

if(!isset($_SESSION['customer_id'])){
    header("Location: ../login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $customer_id = $_SESSION['customer_id'];
    $number = $_POST['vehicle_number'];
    $type = $_POST['vehicle_type'];
    $model = $_POST['vehicle_model'];
    $color = $_POST['vehicle_color'];

    $sql = "INSERT INTO vehicle (customer_id, vehicle_number, vehicle_type, vehicle_model, vehicle_color)
            VALUES ('$customer_id','$number','$type','$model','$color')";
    if(mysqli_query($conn, $sql)){
        header("Location: dashboard.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<head>
  <title>Add Vehicles</title>
  <link rel="stylesheet" href="../assets/style.css">



<form method="POST">
  <input type="text" name="vehicle_number" placeholder="Vehicle Number" required>
  <input type="text" name="vehicle_type" placeholder="Vehicle Type" required>
  <input type="text" name="vehicle_model" placeholder="Vehicle Model" required>
  <input type="text" name="vehicle_color" placeholder="Vehicle Color" required>
  <button type="submit">Add Vehicle</button>
</form>
</head>
