<?php
include("../db.php");

// Simple report: count bookings per service
$report = mysqli_query($conn, 
    "SELECT s.service_name, COUNT(b.booking_id) AS total_bookings
     FROM booking b
     JOIN service s ON b.service_id=s.service_id
     GROUP BY s.service_id");
?><head>
  <title>Generate Reports</title>
  <link rel="stylesheet" href="../assets/style.css">




<h2>Reports</h2>
<h3>Bookings per Service</h3>
<table border="1">
  <tr>
    <th>Service</th>
    <th>Total Bookings</th>
  </tr>
  <?php while($r = mysqli_fetch_assoc($report)){ ?>
    <tr>
      <td><?php echo $r['service_name']; ?></td>
      <td><?php echo $r['total_bookings']; ?></td>
    </tr>
  <?php } ?>
  <br>
</table>
<a href="admin.php" class="back-btn">Back to Admin</a>

</head>
