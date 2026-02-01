<?php
class Customer {
    private $conn;

    public function __construct($dbConnection) {
        $this->conn = $dbConnection;
    }

    // Register a new customer
    public function register($first_name, $last_name, $phone, $email, $password) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO customer (first_name, last_name, phone, email, password)
                VALUES ('$first_name','$last_name','$phone','$email','$hashedPassword')";
        return mysqli_query($this->conn, $sql);
    }

    // Login customer
    public function login($email, $password) {
        $sql = "SELECT * FROM customer WHERE email='$email'";
        $result = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($result);

        if ($row && password_verify($password, $row['password'])) {
            return $row['customer_id'];
        }
        return false;
    }

    // Get customer details
    public function getCustomer($customer_id) {
        $sql = "SELECT * FROM customer WHERE customer_id='$customer_id'";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    // Add vehicle
    public function addVehicle($customer_id, $number, $type, $model, $color) {
        $sql = "INSERT INTO vehicle (customer_id, vehicle_number, vehicle_type, vehicle_model, vehicle_color)
                VALUES ('$customer_id','$number','$type','$model','$color')";
        return mysqli_query($this->conn, $sql);
    }

    // Get vehicles
    public function getVehicles($customer_id) {
        $sql = "SELECT * FROM vehicle WHERE customer_id='$customer_id'";
        return mysqli_query($this->conn, $sql);
    }
}
?>
<head>
  <title>Customer</title>
  <link rel="stylesheet" href="assets/style.css">
</head>

