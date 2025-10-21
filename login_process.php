<?php
include 'config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM users WHERE email = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['username'] = $user['username'];
      echo "<script>alert('Login successful! Welcome, {$user['username']}'); window.location.href='product.php';</script>";
    } else {
      echo "<script>alert('Invalid password!'); window.location.href='login.php';</script>";
    }
  } else {
    echo "<script>alert('No user found with that email!'); window.location.href='login.php';</script>";
  }
}
?>
