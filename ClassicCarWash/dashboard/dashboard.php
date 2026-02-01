<?php
session_start();
include("../db.php");

if(!isset($_SESSION['customer_id'])){
    header("Location: ../login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];

$vehicles = mysqli_query($conn, "SELECT * FROM vehicle WHERE customer_id='$customer_id'");
$bookings = mysqli_query($conn, "SELECT * FROM booking WHERE customer_id='$customer_id'");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link rel="stylesheet" href="../assets/style.css">

<body>
  <h2>My Vehicles</h2>
  <?php while($v = mysqli_fetch_assoc($vehicles)){ ?>
    <p><?php echo $v['vehicle_model']." - ".$v['vehicle_color']." (".$v['vehicle_number'].")"; ?></p>
  <?php } ?>
  <a href="add_vehicle.php"><button>+ Add Vehicle</button></a>

  <h2>Recent Bookings</h2>
  <?php while($b = mysqli_fetch_assoc($bookings)){ ?>
    <p><?php echo $b['date']." ".$b['time']." - ".$b['status']; ?></p>
  <?php } ?>
  <a href="select_service.php"><button>Book a Service</button></a>

  <br><br>
  <a href="../logout.php"><button>Logout</button></a>
</head>
</body>

</html>