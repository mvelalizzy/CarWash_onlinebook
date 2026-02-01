<?php
session_start();
include("../db.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);

        if(password_verify($password, $row['password'])){
            // Save session
            $_SESSION['admin_id'] = $row['admin_id'];
            $_SESSION['role'] = $row['role'];

            // Only allow admins
            if($row['role'] == 'admin'){
                header("Location: admin.php");
                exit();
            } else {
                $error = "Access denied. Not an admin.";
            }
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Admin not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Login</title>
  <link rel="stylesheet" href="../assets/style.css">

</head>
<body>
  <h1>Admin Login</h1>
  <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
  <form method="POST">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>
    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
  </form>
<a href="../logout.php" class="logout-btn">Logout</a>


</body>
</html>
