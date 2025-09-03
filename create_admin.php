<?php
include 'db.php';

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$role = "admin";

$sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
if ($conn->query($sql)) {
    echo "Admin created! Username: admin | Password: admin123";
} else {
    echo "Error: " . $conn->error;
}
?>
