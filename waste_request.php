<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION['user_id'];
    $category_id = $_POST['category_id'];
    $quantity = $_POST['quantity'];
    $pickup_address = $_POST['pickup_address'];
    $request_date = $_POST['request_date'];
    $status = "Pending";

    $sql = "INSERT INTO waste_requests
    (user_id, category_id, quantity, pickup_address, request_date, status)
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iidsss",
        $user_id,
        $category_id,
        $quantity,
        $pickup_address,
        $request_date,
        $status
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<h2>Waste Request Submitted Successfully!</h2>";
        echo "<p>Your Request Status: Pending</p>";
        echo "<a href='user_dashboard.php'>Back to Dashboard</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}
?>