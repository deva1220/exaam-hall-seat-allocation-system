<?php
session_start();
include 'db.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $exam_id = $_POST['exam_id'];
    $seat_number = $_POST['seat_number'];

    $sql = "INSERT INTO seating (student_id, exam_id, seat_number) 
            VALUES ('$student_id', '$exam_id', '$seat_number')";
    if ($conn->query($sql)) {
        echo "Seat allocated successfully! <a href='admin_dashboard.html'>Back</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
