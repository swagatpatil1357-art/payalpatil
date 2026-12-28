<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    die("Please login first!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION['user_id'];
    $subject = $_POST['subject'];
    $description = $_POST['description'];

    $sql = "INSERT INTO complaints
    (user_id, subject, description, complaint_date, status)
    VALUES (?, ?, ?, CURDATE(), 'Pending')";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "iss",
        $user_id,
        $subject,
        $description
    );

    if ($stmt->execute()) {
        echo "<h2>Complaint Submitted Successfully!</h2>";
        echo "<a href='user_dashboard.php'>Back to Dashboard</a>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>