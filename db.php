<?php
$host = "localhost";
$user = "root";   // default XAMPP username
$pass = "root";       // default XAMPP password is empty
$db   = "examhall";  // updated DB name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}
?>
