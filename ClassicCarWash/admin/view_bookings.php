<?php
session_start();
include("../db.php");

// Fetch all bookings with service info
$sql = "SELECT b.booking_id, b.date, b.time, b.status, 
               s.service_name, s.description, s.price
        FROM booking b
        JOIN service s ON b.service_id = s.service_id
        ORDER BY b.date DESC, b.time DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>View Bookings</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <h1>All Bookings</h1>

  <?php if(mysqli_num_rows($result) > 0){ ?>
    <table border="1" cellpadding="10" cellspacing="0">
      <tr>
        <th>Service</th>
        <th>Description</th>
        <th>Date</th>
        <th>Time</th>
        <th>Price</th>
        <th>Status</th>
      </tr>
      <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
          <td><?php echo $row['service_name']; ?></td>
          <td><?php echo $row['description']; ?></td>
          <td><?php echo $row['date']; ?></td>
          <td><?php echo $row['time']; ?></td>
          <td><?php echo number_format($row['price'], 0)." TZS"; ?></td>
          <td><?php echo ucfirst($row['status']); ?></td>
        </tr>
      <?php } ?>
    </table>
  <?php } else { ?>
    <p>No bookings found.</p>
  <?php } ?>

  <br>
 <a href="admin.php" class="back-btn">Back to Admin</a>
</body>
</html>
