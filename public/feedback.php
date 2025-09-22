<?php
session_start();

// Database connection
$servername = "mysql.hostinger.com";
$username = "u230344840_gPdLL";
$password = "Digitifyu@12";
$dbname = "u230344840_cjixC";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(['error' => "Database connection failed: {$conn->connect_error}"]));
}

// Handle feedback submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    // Retrieve email from session
    $email = $_SESSION['email'] ?? 'unknown';

    // Sanitize inputs
    $helpful = $conn->real_escape_string($data['helpful'] ?? '');
    $howHelpful = $conn->real_escape_string($data['howHelpful'] ?? '');
    $improve = $conn->real_escape_string($data['improve'] ?? '');
    $additional = $conn->real_escape_string($data['additional'] ?? '');

    // Insert feedback into database
    $sql = "
        INSERT INTO feedback (email, helpful, how_helpful, improve, additional, created_at) 
        VALUES ('$email', '$helpful', '$howHelpful', '$improve', '$additional', NOW())
    ";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true, 'message' => 'Feedback submitted successfully!']);
    } else {
        echo json_encode(['error' => "Failed to save feedback: {$conn->error}"]);
    }
}

$conn->close();
?>
