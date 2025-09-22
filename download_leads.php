<?php
// Database connection
$servername = "mysql.hostinger.com"; // Replace with Hostinger database host
$username = "u230344840_gPdLL"; // Replace with Hostinger database username
$password = "Digitifyu@12"; // Replace with Hostinger database password
$dbname = "u230344840_cjixC"; // Replace with Hostinger database name

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Fetch all enrolled users
$sql = "SELECT * FROM enquiries";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Define the CSV file name
    $filename = "enrolled_users_" . date('Ymd') . ".csv";

    // Send headers to initiate file download
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=\"$filename\"");

    // Open PHP output stream
    $output = fopen('php://output', 'w');

    // Write the CSV headers
    fputcsv($output, ['Name', 'Email', 'Phone', 'Age', 'Degree', 'Year of Pass Out', 'Area of Interest', 'Strengths', 'Weaknesses', 'Job Title', 'Location', 'Enrolled At']);

    // Write the data rows
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['name'],
            $row['email'],
            $row['phone'],
            $row['age'],
            $row['degree'],
            $row['year_of_pass_out'],
            $row['area_of_interest'],
            $row['strengths'],
            $row['weaknesses'],
            $row['job_title'],
            $row['location'],
            $row['created_at']
        ]);
    }

    fclose($output);
    exit;
} else {
    echo "No data found";
}

$conn->close();
?>
