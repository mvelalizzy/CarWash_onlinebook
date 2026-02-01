<?php
session_start();
include("../db.php");

// Protect admin page
if(!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin'){
    header("Location: adminlogin.php");
    exit();
}

// Handle update request
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['booking_id'])){
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];

    $sql = "UPDATE booking SET status='$status' WHERE booking_id='$booking_id'";
    if(mysqli_query($conn, $sql)){
        $message = "✅ Status updated successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}

// Fetch all bookings (admins can see everything)
$sql = "SELECT b.booking_id, b.date, b.time, b.status, 
               s.service_name, s.description, s.price,
               c.first_name, c.last_name
        FROM booking b
        JOIN service s ON b.service_id = s.service_id
        JOIN customer c ON b.customer_id = c.customer_id
        ORDER BY b.date DESC, b.time DESC";

$bookings = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Update Booking Status</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <h1>Update Booking Status</h1>

  <?php if(isset($message)) echo "<p><strong>$message</strong></p>"; ?>

  <?php if(mysqli_num_rows($bookings) > 0){ ?>
    <table border="1" cellpadding="10" cellspacing="0">
      <tr>
        <th>Customer</th>
        <th>Service</th>
        <th>Description</th>
        <th>Date</th>
        <th>Time</th>
        <th>Price</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
      <?php while($b = mysqli_fetch_assoc($bookings)){ ?>
        <tr>
          <td><?php echo $b['first_name']." ".$b['last_name']; ?></td>
          <td><?php echo $b['service_name']; ?></td>
          <td><?php echo $b['description']; ?></td>
          <td><?php echo $b['date']; ?></td>
          <td><?php echo $b['time']; ?></td>
          <td><?php echo number_format($b['price'], 0)." TZS"; ?></td>
          <td><?php echo ucfirst($b['status']); ?></td>
          <td>
            <form method="POST" action="update_status.php">
              <input type="hidden" name="booking_id" value="<?php echo $b['booking_id']; ?>">
              <select name="status">
                <option value="pending" <?php if($b['status']=="pending") echo "selected"; ?>>Pending</option>
                <option value="confirmed" <?php if($b['status']=="confirmed") echo "selected"; ?>>Confirmed</option>
                <option value="completed" <?php if($b['status']=="completed") echo "selected"; ?>>Completed</option>
                <option value="cancelled" <?php if($b['status']=="cancelled") echo "selected"; ?>>Cancelled</option>
              </select>
              <button type="submit" class="btn">Update</button>
            </form>
          </td>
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
