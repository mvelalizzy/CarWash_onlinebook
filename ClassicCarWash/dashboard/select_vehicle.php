<?php
include("../db.php");
session_start();

if(!isset($_SESSION['customer_id'])){
    header("Location: ../login.php");
    exit();
}

$_SESSION['service_id'] = $_POST['service_id'];
$customer_id = $_SESSION['customer_id'];

$vehicles = mysqli_query($conn, "SELECT * FROM vehicle WHERE customer_id='$customer_id'");
?>
<head>
  <title>Select Vehicle</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>


<h2>Select Your Vehicle</h2>
<?php while($v = mysqli_fetch_assoc($vehicles)){ ?>
  <form method="POST" action="choose_datetime.php">
    <input type="hidden" name="vehicle_id" value="<?php echo $v['vehicle_id']; ?>">
    <p><?php echo $v['vehicle_model']." - ".$v['vehicle_color']." (".$v['vehicle_number'].")"; ?></p>
    <button type="submit">Select Vehicle</button>
  </form>
<?php } ?>
