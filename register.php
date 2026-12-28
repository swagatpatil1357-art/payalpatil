<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Please open register.html and submit the form.");
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$address = trim($_POST['address'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($name == '' || $email == '' || $mobile == '' ||
    $address == '' || $username == '' || $password == '') {
    die("Error: All fields are required.");
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users
(name, email, mobile, address, username, password)
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

$stmt->bind_param(
    "ssssss",
    $name,
    $email,
    $mobile,
    $address,
    $username,
    $hashedPassword
);

if ($stmt->execute()) {
    echo "<h2>Registration Successful!</h2>";
    echo "<p>User ID: " . $stmt->insert_id . "</p>";
    echo "<a href='login.html'>Login Here</a>";
} else {
    echo "Registration Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>