<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

$adminName = $_SESSION['admin_name'] ?? 'Administrator';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Smart Waste Management - Admin Panel</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

/* Body */
body {
    background: #080d0b;
    color: white;
}

/* Main Header - SAME DESIGN */
header {
    background: linear-gradient(rgba(0,55,35,.78),rgba(0,80,45,.78)),
                url('images/wet_waste.jpeg');
    background-size: cover;
    background-position: center;
    color: white;
    text-align: center;
    padding: 65px 15px;
}

header h1 {
    font-size: 36px;
    margin-bottom: 12px;
}

header h3 {
    font-size: 21px;
    letter-spacing: 2px;
    margin-bottom: 10px;
}

header p {
    font-size: 16px;
}

/* Navigation - SAME DESIGN */
nav {
    background: white;
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
    padding: 18px 10px;
    box-shadow: 0 3px 12px #c8d9cd;
}

nav a {
    background: #08783e;
    color: white;
    text-decoration: none;
    padding: 12px 18px;
    border-radius: 8px;
    font-weight: bold;
    transition: .3s;
}

nav a:hover {
    background: #064e35;
    transform: translateY(-3px);
}

/* Welcome - DARK MODE */
.welcome {
    text-align: center;
    padding: 40px 15px 25px;
    background: #080d0b;
}

.welcome h2 {
    color: #00e68a;
    font-size: 29px;
    margin-bottom: 15px;
}

.welcome p {
    color: #d1e5d8;
    line-height: 1.8;
}

/* Dashboard Heading */
.section-title {
    text-align: center;
    color: #00e68a;
    font-size: 28px;
    margin: 25px 0 30px;
}

/* Dashboard Cards */
.container {
    width: 92%;
    max-width: 1250px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(235px, 1fr));
    gap: 25px;
}

.card {
    background: linear-gradient(145deg, #19251f, #101713);
    border-radius: 16px;
    overflow: hidden;
    text-align: center;
    text-decoration: none;
    color: white;
    box-shadow: 0 5px 18px rgba(0,200,120,.10);
    border: 1px solid #08783e;
    border-bottom: 5px solid #00c878;
    transition: .3s;
}

.card:hover {
    transform: translateY(-8px);
    border-color: #00e68a;
    box-shadow: 0 10px 25px rgba(0,230,138,.25);
}

.card img {
    width: 100%;
    height: 165px;
    object-fit: cover;
}

.icon-area {
    height: 165px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #123d2b, #08783e);
    font-size: 75px;
}

.card-content {
    padding: 20px 12px;
}

.card h2 {
    color: #00e68a;
    font-size: 20px;
    margin-bottom: 12px;
}

.card p {
    color: #c5d8cc;
    font-size: 14px;
    line-height: 1.5;
}

/* Footer */
footer {
    background: #101713;
    color: #d1e5d8;
    text-align: center;
    padding: 22px;
    margin-top: 45px;
    line-height: 1.8;
    border-top: 2px solid #08783e;
}

@media(max-width:600px) {
    header h1 {
        font-size: 27px;
    }

    nav a {
        padding: 10px 12px;
        font-size: 13px;
    }
}
</style>
</head>

<body>

<header>
    <h1>♻ Smart Waste Management</h1>
    <h3>ADMIN CONTROL PANEL</h3>
    <p>Clean Environment | Green Future 🌱</p>
</header>

<nav>
    <a href="index.php">🏠 Home</a>
    <a href="register.html">📝 User Registration</a>
    <a href="login.html">👤 User Login</a>
    <a href="admin_login.html">🔐 Admin Login</a>
    <a href="logout.php" onclick="return confirm('Are you sure you want to logout?')">🚪 Logout</a>
</nav>

<div class="welcome">
    <h2>Welcome Administrator!</h2>
    <p>Welcome, <?php echo htmlspecialchars($adminName); ?>!</p>
    <p>Manage Smart Waste Management & Recycling Portal</p>
</div>

<h2 class="section-title">📊 Admin Dashboard</h2>

<div class="container">

    <a href="admin_users.php" class="card">
        <img src="images/wet_waste.jpeg" alt="Manage Users">
        <div class="card-content">
            <h2>👥 Manage Users</h2>
            <p>Manage all registered users</p>
        </div>
    </a>

    <a href="admin_categories.php" class="card">
        <img src="images/dry_waste.jpeg" alt="Waste Categories">
        <div class="card-content">
            <h2>♻ Waste Categories</h2>
            <p>Manage different waste categories</p>
        </div>
    </a>

    <a href="admin_recycling_centers.php" class="card">
        <img src="images/plastic_waste.jpeg" alt="Recycling Centers">
        <div class="card-content">
            <h2>🏢 Recycling Centers</h2>
            <p>Manage recycling centers</p>
        </div>
    </a>

    <a href="admin_requests.php" class="card">
        <img src="images/paper_waste.jpeg" alt="Waste Requests">
        <div class="card-content">
            <h2>🗑 Waste Requests</h2>
            <p>View and manage waste requests</p>
        </div>
    </a>

    <a href="admin_schedules.php" class="card">
        <img src="images/E_waste.jpeg" alt="Pickup Schedules">
        <div class="card-content">
            <h2>📅 Pickup Schedules</h2>
            <p>Manage pickup schedules</p>
        </div>
    </a>

    <a href="admin_complaints.php" class="card">
        <div class="icon-area">📢</div>
        <div class="card-content">
            <h2>Complaints</h2>
            <p>View and manage user complaints</p>
        </div>
    </a>

    <a href="admin_feedback.php" class="card">
        <div class="icon-area">⭐</div>
        <div class="card-content">
            <h2>Feedback</h2>
            <p>View user feedback and ratings</p>
        </div>
    </a>

    <a href="admin_reports.php" class="card">
        <div class="icon-area">📊</div>
        <div class="card-content">
            <h2>View Reports</h2>
            <p>View waste management reports</p>
        </div>
    </a>

</div>

<footer>
    <p>© 2026 Smart Waste Management & Recycling Portal</p>
    <p>Clean Environment | Green Future 🌱</p>
</footer>

</body>
</html>