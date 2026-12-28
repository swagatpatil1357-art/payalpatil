<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$name = "Payal Tanaji Patil";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Payal - User Dashboard</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #080d0b;
    min-height: 100vh;
    color: white;
}

/* Header */
header {
    background: linear-gradient(135deg, #001a12, #064e35, #087f5b);
    color: white;
    text-align: center;
    padding: 40px 15px;
    border-bottom: 3px solid #00c878;
    box-shadow: 0 5px 20px rgba(0, 200, 120, 0.2);
}

header h1 {
    font-size: 32px;
    margin-bottom: 12px;
}

header h2 {
    margin: 12px;
    color: #a8ffcf;
}

header p {
    font-size: 16px;
    color: #d5ffe6;
}

/* Main Container */
.container {
    max-width: 1150px;
    margin: auto;
    padding: 35px 20px;
    text-align: center;
}

.container h2 {
    color: #00e68a;
    margin-bottom: 12px;
    font-size: 27px;
}

.subtitle {
    color: #b8c9bf;
    margin-bottom: 30px;
}

/* Activity Cards */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 22px;
}

.card {
    background: linear-gradient(145deg, #18231e, #101713);
    padding: 30px 18px;
    border-radius: 15px;
    border: 1px solid #087f5b;
    box-shadow: 0 5px 18px rgba(0, 200, 120, 0.10);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-7px);
    border-color: #00e68a;
    box-shadow: 0 8px 25px rgba(0, 230, 138, 0.25);
}

.card .icon {
    font-size: 43px;
    margin-bottom: 16px;
}

.card h3 {
    color: #00e68a;
    margin-bottom: 13px;
    font-size: 20px;
}

.card p {
    color: #c4d2ca;
    font-size: 14px;
    min-height: 35px;
    margin-bottom: 20px;
}

/* Buttons */
.card a {
    display: inline-block;
    background: linear-gradient(135deg, #087f5b, #00a86b);
    color: white;
    padding: 12px 22px;
    border-radius: 7px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.card a:hover {
    background: #00c878;
    color: #001a12;
}

/* Logout Button */
.logout {
    display: inline-block;
    background: #b91c1c;
    color: white;
    padding: 13px 35px;
    border-radius: 8px;
    text-decoration: none;
    margin-top: 35px;
    font-weight: bold;
    transition: 0.3s;
}

.logout:hover {
    background: #ef4444;
}

/* Footer */
footer {
    text-align: center;
    padding: 22px;
    color: #a9c0b2;
    margin-top: 20px;
    background: #101713;
    border-top: 1px solid #087f5b;
    line-height: 1.8;
}

@media(max-width:600px) {
    header h1 {
        font-size: 23px;
    }

    header h2 {
        font-size: 19px;
    }

    .container h2 {
        font-size: 23px;
    }
}
</style>
</head>

<body>

<header>
    <h1>♻ Smart Waste Management</h1>

    <h2>Welcome, <?php echo htmlspecialchars($name); ?>!</h2>

    <p>User Dashboard - Keep Your City Clean and Green</p>
</header>

<div class="container">

    <h2>Manage Your Activities</h2>

    <p class="subtitle">
        Choose your service below
    </p>

    <div class="cards">

        <div class="card">
            <div class="icon">♻️</div>
            <h3>Waste Categories</h3>
            <p>Explore different types of waste.</p>
            <a href="waste_categories.html">View Categories</a>
        </div>

        <div class="card">
            <div class="icon">🏢</div>
            <h3>Recycling Centers</h3>
            <p>Find recycling centers.</p>
            <a href="recycling_centers.html">Find Centers</a>
        </div>

        <div class="card">
            <div class="icon">🗑️</div>
            <h3>Waste Request</h3>
            <p>Submit your waste collection request.</p>
            <a href="waste_request.html">Submit Request</a>
        </div>

        <div class="card">
            <div class="icon">📅</div>
            <h3>Pickup Schedule</h3>
            <p>Check your pickup schedule.</p>
            <a href="my_schedules.php">View Schedule</a>
        </div>

        <div class="card">
            <div class="icon">📢</div>
            <h3>Complaints</h3>
            <p>Submit your complaints.</p>
            <a href="complaints.html">Submit Complaint</a>
        </div>

        <div class="card">
            <div class="icon">⭐</div>
            <h3>Feedback</h3>
            <p>Share your valuable feedback.</p>
            <a href="feedback.html">Give Feedback</a>
        </div>

    </div>

    <a class="logout" href="user_logout.php">
        Logout
    </a>

</div>

<footer>
    <p>♻ Smart Waste Management & Recycling Portal</p>
    <p>Save Environment | Recycle Waste | Build a Better Future</p>
</footer>

</body>
</html>