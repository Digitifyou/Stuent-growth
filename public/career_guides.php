<?php
require '../vendor/autoload.php';
use GuzzleHttp\Client;

header('Content-Type: application/json');

// Start session to retrieve Enquiry form data
session_start();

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
    die(json_encode(['error' => "Database connection failed: {$conn->connect_error}"]));
}

// Handle Career Guides submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    // Retrieve email from session
    $email = $_SESSION['email'];

    // Get other form details
    $name = $conn->real_escape_string($data['name'] ?? '');
    $phone = $conn->real_escape_string($data['phone'] ?? '');
    $age = $conn->real_escape_string($data['age'] ?? '');
    $degree = $conn->real_escape_string($data['degree'] ?? '');
    $year = $conn->real_escape_string($data['year'] ?? '');
    $interest = $conn->real_escape_string($data['interest'] ?? '');
    $strengths = $conn->real_escape_string($data['strengths'] ?? '');
    $weaknesses = $conn->real_escape_string($data['weakness'] ?? '');
    $jobTitle = $conn->real_escape_string($data['jobTitle'] ?? '');
    $location = $conn->real_escape_string($data['loction'] ?? '');

    // Check if the email already exists
    $checkQuery = "SELECT email FROM enquiries WHERE email = '$email'";
    $result = $conn->query($checkQuery);

    if ($result->num_rows > 0) {
        // Update the existing record
        $updateQuery = "
        UPDATE enquiries SET 
            age = '$age', 
            degree = '$degree', 
            year_of_pass_out = '$year', 
            area_of_interest = '$interest', 
            strengths = '$strengths', 
            weaknesses = '$weaknesses', 
            job_title = '$jobTitle', 
            location = '$location',
            created_at = NOW()
        WHERE email = '$email'";
        if ($conn->query($updateQuery) === TRUE) {
            $recommendation = fetchCareerRecommendations($name, $age, $degree, $year, $interest, $strengths, $weaknesses, $jobTitle, $location);
            echo json_encode(['success' => true, 'recommendation' => $recommendation]);
        } else {
            echo json_encode(['error' => "Failed to update data: {$conn->error}"]);
        }
    } else {
        // Insert a new record
        $insertQuery = "
        INSERT INTO enquiries (name, email, phone, age, degree, year_of_pass_out, area_of_interest, strengths, weaknesses, job_title, location, created_at)
        VALUES ('$name', '$email', '$phone', '$age', '$degree', '$year', '$interest', '$strengths', '$weaknesses', '$jobTitle', '$location', NOW())";

        if ($conn->query($insertQuery) === TRUE) {
            $recommendation = fetchCareerRecommendations($name, $age, $degree, $year, $interest, $strengths, $weaknesses, $jobTitle, $location);
            echo json_encode(['success' => true, 'recommendation' => $recommendation]);
        } else {
            echo json_encode(['error' => "Failed to save data: {$conn->error}"]);
        }
    }
}

// Fetch Career Recommendations from GPT
function fetchCareerRecommendations($name, $age, $degree, $year, $interest, $strengths, $weaknesses, $jobTitle, $location) {
    $client = new Client();
    $apiKey = trim(file_get_contents('../api_token.txt')); // Read API key from file

    // GPT prompt
    $prompt = "
        User Details:
        - Name: $name
        - Age: $age
        - Degree: $degree
        - Year of Pass Out: $year
        - Area of Interest: $interest
        - Strengths: $strengths
        - Weaknesses: $weaknesses
        - Desired Job Title: $jobTitle
        - Location: $location

        Based on the above details, generate a comprehensive and personalized career recommendation that includes:
        1. Suitable career paths and roles.
        2. Required education and certifications.
        3. Current job market trends and future outlook.
        4. Salary expectations and growth potential.
        5. Essential skills and competencies needed.
        6. Recommended courses and learning resources (include URLs with <a> tags).
        7. Networking strategies and key professional groups to join.
        8. Steps to successfully land a job in the desired field.
        9. Long-term career development and goal-setting advice.

        Format the response as an HTML structure with headings, <div>, <a>, <img>, and lists. Provide detailed recommendations in simple, friendly English.";

    // API request to OpenAI
    $response = $client->post('https://api.openai.com/v1/chat/completions', [
        'headers' => [
            'Authorization' => "Bearer {$apiKey}",
            'Content-Type' => 'application/json',
        ],
        'json' => [
            'model' => 'gpt-4',
            'messages' => [['role' => 'user', 'content' => $prompt]],
            'max_tokens' => 1500,
        ]
    ]);

    $output = json_decode($response->getBody(), true);
    return $output['choices'][0]['message']['content'] ?? 'No recommendations found.';
}

$conn->close();
