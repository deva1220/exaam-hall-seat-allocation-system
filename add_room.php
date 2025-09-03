<?php
session_start();
include 'db.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $room_name = $_POST['room_name'];
    $capacity = $_POST['capacity'];

    $sql = "INSERT INTO rooms (room_name, capacity) VALUES ('$room_name', '$capacity')";
    if ($conn->query($sql)) {
        header("Location: admin_dashboard.html");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
