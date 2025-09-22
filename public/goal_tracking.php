<?php
header('Content-Type: application/json');

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'goal_tracker';

// Connect to MySQL
$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'Database connection failed.']));
}

// Handle GET Request - Fetch goals
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query("SELECT * FROM goals");
    $goals = [];
    while ($row = $result->fetch_assoc()) {
        $goals[] = $row;
    }
    echo json_encode(['status' => 'success', 'data' => $goals]);
    exit;
}

// Handle POST Request - Add a goal
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $name = $data['name'] ?? '';
    $type = $data['type'] ?? '';
    $startDate = $data['startDate'] ?? '';
    $targetDate = $data['targetDate'] ?? '';
    $milestones = $data['milestones'] ?? '';
    $description = $data['description'] ?? '';
    $status = 'Pending';

    if ($name && $type && $startDate && $targetDate) {
        $stmt = $conn->prepare("INSERT INTO goals (name, type, start_date, target_date, milestones, description, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('sssssss', $name, $type, $startDate, $targetDate, $milestones, $description, $status);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Goal added successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to add goal.']);
        }
        $stmt->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid input data.']);
    }
}

$conn->close();
?>
