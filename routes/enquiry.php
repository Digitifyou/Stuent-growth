<?php
session_start();
require '../vendor/autoload.php';

// Hostinger database connection
// $servername = "mysql.hostinger.com";
// $username = "u230344840_gPdLL";
// $password = "Digitifyu@12";
// $dbname = "u230344840_cjixC";

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "career_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]));
}

$data = json_decode(file_get_contents('php://input'), true);
$name = $conn->real_escape_string($data['name'] ?? '');
$email = $conn->real_escape_string($data['email'] ?? '');
$phone = $conn->real_escape_string($data['phone'] ?? '');

// Validate mandatory fields
if (empty($name) || empty($email)) {
    echo json_encode(["success" => false, "message" => "Name and email are required"]);
    exit;
}

// Store email in session
$_SESSION['email'] = $email;

// Check if email already exists
$stmt = $conn->prepare("SELECT * FROM enquiries WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Email already exists"]);
    exit;
}

// Insert into database
$stmt = $conn->prepare("INSERT INTO enquiries (name, email, phone) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $phone);
if ($stmt->execute()) {
    echo json_encode(["success" => true, "redirect" => "career_guides.html"]);
} else {
    echo json_encode(["success" => false, "message" => "Database insertion failed"]);
}

$stmt->close();
$conn->close();
exit;
?>
