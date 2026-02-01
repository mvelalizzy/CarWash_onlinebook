<?php
class Booking {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    // Create a booking
    public function createBooking($customer_id, $vehicle_id, $service_id, $date, $time) {
        $sql = "INSERT INTO booking (customer_id, vehicle_id, service_id, date, time, status)
                VALUES ('$customer_id','$vehicle_id','$service_id','$date','$time','pending')";
        return mysqli_query($this->conn, $sql);
    }

    // Get bookings for a customer
    public function getBookingsByCustomer($customer_id) {
        $sql = "SELECT b.*, s.service_name, v.vehicle_model, v.vehicle_color
                FROM booking b
                JOIN service s ON b.service_id=s.service_id
                JOIN vehicle v ON b.vehicle_id=v.vehicle_id
                WHERE b.customer_id='$customer_id'
                ORDER BY b.date DESC, b.time DESC";
        return mysqli_query($this->conn, $sql);
    }

    // Update booking status
    public function updateStatus($booking_id, $status) {
        $sql = "UPDATE booking SET status='$status' WHERE booking_id='$booking_id'";
        return mysqli_query($this->conn, $sql);
    }

    // Get all bookings (for admin)
    public function getAllBookings() {
        $sql = "SELECT b.*, c.first_name, c.last_name, v.vehicle_model, s.service_name
                FROM booking b
                JOIN customer c ON b.customer_id=c.customer_id
                JOIN vehicle v ON b.vehicle_id=v.vehicle_id
                JOIN service s ON b.service_id=s.service_id
                ORDER BY b.date DESC, b.time DESC";
        return mysqli_query($this->conn, $sql);
    }
}
?>
<head>
  <title>BOOKING</title>
  <link rel="stylesheet" href="assets/style.css">
</head>

