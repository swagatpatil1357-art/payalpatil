<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

include 'db.php';

// Count records safely
function getCount($conn, $table) {
    $allowed = [
        'users',
        'waste_requests',
        'pickup_schedules',
        'complaints',
        'feedback',
        'waste_categories',
        'recycling_centers'
    ];

    if (!in_array($table, $allowed)) {
        return 0;
    }

    $result = $conn->query("SELECT COUNT(*) AS total FROM `$table`");

    if ($result) {
        $row = $result->fetch_assoc();
        return $row['total'];
    }

    return 0;
}

$users = getCount($conn, 'users');
$requests = getCount($conn, 'waste_requests');
$schedules = getCount($conn, 'pickup_schedules');
$complaints = getCount($conn, 'complaints');
$feedback = getCount($conn, 'feedback');
$categories = getCount($conn, 'waste_categories');
$centers = getCount($conn, 'recycling_centers');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Reports</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #edf7f0;
    color: #263b30;
}

header {
    background: linear-gradient(120deg, #064e35, #159957);
    color: white;
    text-align: center;
    padding: 30px 15px;
}

header h1 {
    margin-bottom: 10px;
}

.container {
    width: 90%;
    max-width: 1100px;
    margin: 35px auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 22px;
}

.card {
    background: white;
    padding: 28px 15px;
    text-align: center;
    border-radius: 14px;
    box-shadow: 0 4px 14px #c7d8cc;
    border-bottom: 5px solid #159957;
}

.card h2 {
    color: #08783e;
    font-size: 19px;
    margin-bottom: 15px;
}

.number {
    font-size: 35px;
    font-weight: bold;
    color: #159957;
}

.back {
    text-align: center;
    margin: 35px;
}

.back a {
    display: inline-block;
    background: #08783e;
    color: white;
    padding: 13px 25px;
    text-decoration: none;
    border-radius: 8px;
}

footer {
    background: #064e35;
    color: white;
    text-align: center;
    padding: 18px;
}
</style>
</head>

<body>

<header>
    <h1>📊 Smart Waste Management</h1>
    <h2>Admin Reports</h2>
    <p>Project Summary and Records</p>
</header>

<div class="container">

    <div class="card">
        <h2>👥 Total Users</h2>
        <div class="number"><?php echo $users; ?></div>
    </div>

    <div class="card">
        <h2>🗑 Waste Requests</h2>
        <div class="number"><?php echo $requests; ?></div>
    </div>

    <div class="card">
        <h2>📅 Pickup Schedules</h2>
        <div class="number"><?php echo $schedules; ?></div>
    </div>

    <div class="card">
        <h2>📢 Complaints</h2>
        <div class="number"><?php echo $complaints; ?></div>
    </div>

    <div class="card">
        <h2>⭐ Feedback</h2>
        <div class="number"><?php echo $feedback; ?></div>
    </div>

    <div class="card">
        <h2>♻ Waste Categories</h2>
        <div class="number"><?php echo $categories; ?></div>
    </div>

    <div class="card">
        <h2>🏢 Recycling Centers</h2>
        <div class="number"><?php echo $centers; ?></div>
    </div>

</div>

<div class="back">
    <a href="admin_dashboard.php">🏠 Back to Admin Dashboard</a>
</div>

<footer>
    <p>© 2026 Smart Waste Management & Recycling Portal</p>
    <p>Clean Environment | Green Future 🌱</p>
</footer>

</body>
</html>