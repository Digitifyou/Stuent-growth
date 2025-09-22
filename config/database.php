<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_growth";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
