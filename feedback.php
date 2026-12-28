<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    die("Please login first!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION['user_id'];
    $rating = $_POST['rating'];
    $comments = $_POST['comments'];

    $sql = "INSERT INTO feedback
    (user_id, rating, comments, feedback_date)
    VALUES (?, ?, ?, CURDATE())";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $user_id, $rating, $comments);

    if ($stmt->execute()) {
        echo "<h2>Feedback Submitted Successfully!</h2>";
        echo "<a href='user_dashboard.php'>Back to Dashboard</a>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>