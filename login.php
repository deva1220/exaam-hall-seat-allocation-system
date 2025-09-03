<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $res = $conn->query("SELECT * FROM users WHERE username='$username'");
  if ($res->num_rows > 0) {
      $row = $res->fetch_assoc();
      if (password_verify($password, $row['password'])) {
          $_SESSION['user_id'] = $row['id'];
          $_SESSION['role'] = $row['role'];

          if ($row['role'] == 'admin') {
              header("Location: admin_dashboard.html");
          } else {
              header("Location: student_dashboard.html");
          }
          exit;
      } else {
          echo "Invalid password.";
      }
  } else {
      echo "User not found.";
  }
}
?>
