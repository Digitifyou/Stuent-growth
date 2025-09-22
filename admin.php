<?php
session_start();
require './vendor/autoload.php';

// Database connection
$servername = "mysql.hostinger.com"; // Hostinger database host
$username = "u230344840_gPdLL"; // Hostinger database username
$password = "Digitifyu@12"; // Hostinger database password
$dbname = "u230344840_cjixC"; // Hostinger database name

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Fetch all enrolled users
$sql = "SELECT * FROM enquiries ORDER BY created_at DESC";
$result = $conn->query($sql);

// Check if deletion is requested
if (isset($_POST['delete'])) {
    $id = $_POST['delete_id'];
    $deleteQuery = "DELETE FROM enquiries WHERE enquiry_id = '$id'";
    if ($conn->query($deleteQuery)) {
        header("Location: admin.php");
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

// Handle Create/Update logic
if (isset($_POST['save'])) {
    $id = $_POST['enquiry_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];
    $degree = $_POST['degree'];
    $year = $_POST['year_of_pass_out'];
    $interest = $_POST['area_of_interest'];
    $strengths = $_POST['strengths'];
    $weaknesses = $_POST['weaknesses'];
    $jobTitle = $_POST['job_title'];
    $location = $_POST['location'];

    if (empty($id)) {
        // Insert new record
        $insertQuery = "INSERT INTO enquiries (name, email, phone, age, degree, year_of_pass_out, area_of_interest, strengths, weaknesses, job_title, location, created_at) 
                        VALUES ('$name', '$email', '$phone', '$age', '$degree', '$year', '$interest', '$strengths', '$weaknesses', '$jobTitle', '$location', NOW())";
        $conn->query($insertQuery);
    } else {
        // Update existing record
        $updateQuery = "UPDATE enquiries 
                        SET name = '$name', email = '$email', phone = '$phone', age = '$age', degree = '$degree', 
                            year_of_pass_out = '$year', area_of_interest = '$interest', strengths = '$strengths', 
                            weaknesses = '$weaknesses', job_title = '$jobTitle', location = '$location'
                        WHERE enquiry_id = '$id'";
        $conn->query($updateQuery);
    }
    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Enrolled Users</title>
    <link rel="stylesheet" href="./assets/css/admin.css">
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <h1>Admin Panel</h1>
            <p>List of all enrolled users</p>
        </div>
    </header>

    <main>
        <section class="admin-section">
            <h2>Enrolled Users</h2>
            <div class="actions">
                <!-- Button to trigger "Add New Lead" -->
                <button onclick="openModal()">Add New Lead</button>
                <!-- Download Leads Button -->
                <form action="download_leads.php" method="POST" style="display:inline;">
                    <button type="submit" class="btn-download">Download Leads</button>
                </form>
            </div>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Age</th>
                        <th>Degree</th>
                        <th>Year of Pass Out</th>
                        <th>Area of Interest</th>
                        <th>Strengths</th>
                        <th>Weaknesses</th>
                        <th>Job Title</th>
                        <th>Location</th>
                        <th>Enrolled At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        $counter = 1;
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                <td>{$counter}</td>
                                <td>{$row['name']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['phone']}</td>
                                <td>{$row['age']}</td>
                                <td>{$row['degree']}</td>
                                <td>{$row['year_of_pass_out']}</td>
                                <td>{$row['area_of_interest']}</td>
                                <td>{$row['strengths']}</td>
                                <td>{$row['weaknesses']}</td>
                                <td>{$row['job_title']}</td>
                                <td>{$row['location']}</td>
                                <td>{$row['created_at']}</td>
                                <td>
                                    <button onclick=\"editLead(" . htmlspecialchars(json_encode($row)) . ")\">Edit</button>
                                    <form method='POST' style='display:inline;'>
                                        <input type='hidden' name='delete_id' value='{$row['enquiry_id']}'>
                                        <button type='submit' name='delete'>Delete</button>
                                    </form>
                                </td>
                            </tr>";
                            $counter++;
                        }
                    } else {
                        echo "<tr><td colspan='14'>No users found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </main>

    <!-- Modal for Add/Edit Lead -->
    <div id="lead-modal" class="modal" style="display:none;">
        <div class="modal-content">
            <span onclick="closeModal()" class="close">&times;</span>
            <form method="POST">
                <input type="hidden" name="enquiry_id" id="enquiry_id">
                <label>Name: <input type="text" name="name" id="name" required></label>
                <label>Email: <input type="email" name="email" id="email" required></label>
                <label>Phone: <input type="text" name="phone" id="phone"></label>
                <label>Age: <input type="number" name="age" id="age"></label>
                <label>Degree: <input type="text" name="degree" id="degree"></label>
                <label>Year of Pass Out: <input type="number" name="year_of_pass_out" id="year_of_pass_out"></label>
                <label>Area of Interest: <input type="text" name="area_of_interest" id="area_of_interest"></label>
                <label>Strengths: <input type="text" name="strengths" id="strengths"></label>
                <label>Weaknesses: <input type="text" name="weaknesses" id="weaknesses"></label>
                <label>Job Title: <input type="text" name="job_title" id="job_title"></label>
                <label>Location: <input type="text" name="location" id="location"></label>
                <button type="submit" name="save">Save</button>
            </form>
        </div>
    </div>

    <footer class="admin-footer">
        <p>&copy; 2025 Career Growth. All rights reserved.</p>
    </footer>

    <script>
        function openModal() {
            document.getElementById("lead-modal").style.display = "block";
            document.getElementById("enquiry_id").value = "";
            document.getElementById("name").value = "";
            document.getElementById("email").value = "";
            document.getElementById("phone").value = "";
            document.getElementById("age").value = "";
            document.getElementById("degree").value = "";
            document.getElementById("year_of_pass_out").value = "";
            document.getElementById("area_of_interest").value = "";
            document.getElementById("strengths").value = "";
            document.getElementById("weaknesses").value = "";
            document.getElementById("job_title").value = "";
            document.getElementById("location").value = "";
        }

        function closeModal() {
            document.getElementById("lead-modal").style.display = "none";
        }

        function editLead(lead) {
            openModal();
            document.getElementById("enquiry_id").value = lead.enquiry_id;
            document.getElementById("name").value = lead.name;
            document.getElementById("email").value = lead.email;
            document.getElementById("phone").value = lead.phone;
            document.getElementById("age").value = lead.age;
            document.getElementById("degree").value = lead.degree;
            document.getElementById("year_of_pass_out").value = lead.year_of_pass_out;
            document.getElementById("area_of_interest").value = lead.area_of_interest;
            document.getElementById("strengths").value = lead.strengths;
            document.getElementById("weaknesses").value = lead.weaknesses;
            document.getElementById("job_title").value = lead.job_title;
            document.getElementById("location").value = lead.location;
        }
    </script>
</body>
</html>

<?php
$conn->close();
?>
