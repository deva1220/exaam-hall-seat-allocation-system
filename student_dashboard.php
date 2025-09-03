<?php
session_start();
include 'db.php';
if ($_SESSION['role'] != 'student') {
    header("Location: login.html");
    exit;
}
$student_id = $_SESSION['user_id'];

$sql = "SELECT exams.subject, exams.date, exams.time, rooms.room_name, seating.seat_number 
        FROM seating
        JOIN exams ON seating.exam_id = exams.id
        JOIN rooms ON exams.room_id = rooms.id
        WHERE seating.student_id = $student_id";
$res = $conn->query($sql);
?>
<table border="1" style="width:80%;margin:20px auto;border-collapse:collapse;">
  <tr><th>Subject</th><th>Date</th><th>Time</th><th>Room</th><th>Seat No.</th></tr>
  <?php while($row = $res->fetch_assoc()) { ?>
      <tr>
          <td><?= $row['subject'] ?></td>
          <td><?= $row['date'] ?></td>
          <td><?= $row['time'] ?></td>
          <td><?= $row['room_name'] ?></td>
          <td><?= $row['seat_number'] ?></td>
      </tr>
  <?php } ?>
</table>
