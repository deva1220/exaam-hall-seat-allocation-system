<?php
session_start();
include 'db.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject = $_POST['subject'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $room_id = $_POST['room_id'];

    $sql = "INSERT INTO exams (subject, date, time, room_id) VALUES ('$subject', '$date', '$time', '$room_id')";
    if ($conn->query($sql)) {
        header("Location: admin_dashboard.html");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
