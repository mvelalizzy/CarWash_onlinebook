<?php
session_start();
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM customer WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['customer_id'] = $row['customer_id'];
        header("Location: dashboard/dashboard.php");
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login -Classic Car Wash</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="login-container">
    <div class="login-box">
      <div class="car-icon">🚗</div>
      <h2>Welcome Back</h2>
      <p>Sign in to your account</p>

      <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

      <form method="POST">
        <label>Email</label>
        <input type="email" name="email" placeholder="you@example.com" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="********" required>

        <button type="submit" class="btn">Sign In</button>
      </form>

      <p class="signup-link">Don't have an account? <a href="register.php">Sign up</a></p>
    </div>
  </div>
  <a href="logout.php" class="back-btn">Logout</a>

</body>
</html>
