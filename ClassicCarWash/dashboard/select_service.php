<?php
include("../db.php");
session_start();

if(!isset($_SESSION['customer_id'])){
    header("Location: ../login.php");
    exit();
}

$services = mysqli_query($conn, "SELECT * FROM service");
?>
<head>
  <title>Select Service</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>

<h2>Select a Service</h2>
<?php if(mysqli_num_rows($services) > 0){ ?>
    <?php while($s = mysqli_fetch_assoc($services)){ ?>
        <div class="card">
            <h3><?php echo $s['service_name']; ?></h3>
            <p><?php echo $s['description']; ?></p>
            <p><strong>Price:</strong> <?php echo number_format($s['price'], 0)." TZS"; ?></p>
            <p><strong>Duration:</strong> <?php echo $s['duration']." mins"; ?></p>
            <form method="POST" action="select_vehicle.php">
                <input type="hidden" name="service_id" value="<?php echo $s['service_id']; ?>">
                <button type="submit" class="btn">Select Service</button>
            </form>
        </div>
    <?php } ?>
<?php } else { ?>
    <p>No services available. Please ask admin to add services.</p>
<?php } ?>

