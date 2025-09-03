<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $sql = "INSERT INTO users (username,password,role) VALUES ('$username','$password','student')";
  if ($conn->query($sql)) {
      echo "Registration successful! <a href='login.html'>Login</a>";
  } else {
      echo "Error: " . $conn->error;
  }
}
?>
