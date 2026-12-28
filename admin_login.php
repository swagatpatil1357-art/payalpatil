<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM admin WHERE username = ?");

    if (!$stmt) {
        die("Database Query Error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    if ($row && password_verify($password, $row['password'])) {

        session_regenerate_id(true);

        $_SESSION['admin_id'] = $row['admin_id'];
        $_SESSION['admin_name'] = $row['admin_name'];

        header("Location: admin_dashboard.php");
        exit();

    } else {
        echo "<h3 style='color:red;text-align:center;'>
        Username or Password is incorrect!
        </h3>";
        echo "<p style='text-align:center;'>
        <a href='admin_login.html'>Try Again</a></p>";
    }

    mysqli_stmt_close($stmt);
}
?>