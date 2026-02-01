<?php
include("../db.php");

// Add new service
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['service_name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];

    $sql = "INSERT INTO service (service_name, description, price, duration)
            VALUES ('$name','$desc','$price','$duration')";
    if(mysqli_query($conn, $sql)){
        echo "Service added successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$services = mysqli_query($conn, "SELECT * FROM service");
?>

<head>
  <title>Manage Services</title>
  <link rel="stylesheet" href="../assets/style.css">

</head>

<h2>Manage Services</h2>
<form method="POST">
  <input type="text" name="service_name" placeholder="Service Name" required>
  <textarea name="description" placeholder="Description"></textarea>
  <input type="number" step="0.01" name="price" placeholder="Price" required>
  <input type="number" name="duration" placeholder="Duration (mins)" required>
  <button type="submit">Add Service</button>
</form>

<h3>Existing Services</h3>
<?php while($s = mysqli_fetch_assoc($services)){ ?>
  <p><?php echo $s['service_name']." - $".$s['price']." (".$s['duration']." mins)"; ?></p>
<?php } ?>
<br>
  <a href="admin.php" class="back-btn">Back to Admin</a>

