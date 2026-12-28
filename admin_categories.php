<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Waste Categories</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f0f7f2;
    padding: 25px;
}

header {
    background: linear-gradient(135deg, #087f45, #27ae60);
    color: white;
    text-align: center;
    padding: 30px 15px;
    border-radius: 15px;
    margin-bottom: 25px;
}

header h1 {
    font-size: 30px;
    margin-bottom: 10px;
}

header p {
    font-size: 16px;
}

h2 {
    text-align: center;
    color: #176b40;
    margin-bottom: 25px;
}

.categories-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
    max-width: 1000px;
    margin: auto;
}

.category-card {
    background: white;
    padding: 15px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.12);
    transition: 0.3s;
}

.category-card:hover {
    transform: translateY(-5px);
}

.category-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 12px;
}

.category-card h3 {
    color: #087f45;
    margin: 15px 0 10px;
}

.category-card p {
    color: #555;
    font-size: 15px;
    line-height: 1.5;
}

.back-btn {
    display: block;
    width: fit-content;
    margin: 30px auto;
    padding: 12px 25px;
    background: #087f45;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
}

.back-btn:hover {
    background: #055c32;
}

footer {
    text-align: center;
    padding: 20px;
    color: #555;
}

@media (max-width: 600px) {
    .categories-container {
        grid-template-columns: 1fr;
    }

    header h1 {
        font-size: 23px;
    }
}
</style>
</head>

<body>

<header>
    <h1>♻ Smart Waste Management</h1>
    <p>Separate Waste, Save Environment</p>
</header>

<h2>Our Waste Categories</h2>

<div class="categories-container">

    <div class="category-card">
        <img src="images/plastic_waste.jpeg" alt="Plastic Waste">
        <h3>Plastic Recycling Center</h3>
        <p>Waste Type: Plastic</p>
        <p>Service: Plastic collection and recycling</p>
    </div>

    <div class="category-card">
        <img src="images/paper_waste.jpeg" alt="Paper Waste">
        <h3>Paper Recycling Center</h3>
        <p>Waste Type: Paper</p>
        <p>Service: Paper and cardboard recycling</p>
    </div>

    <div class="category-card">
        <img src="images/e_waste.jpeg" alt="E-Waste">
        <h3>E-Waste Recycling Center</h3>
        <p>Waste Type: Electronic Waste</p>
        <p>Service: Electronic waste collection</p>
    </div>

    <div class="category-card">
        <img src="images/wet_waste.jpeg" alt="Wet Waste">
        <h3>Organic Waste Center</h3>
        <p>Waste Type: Wet Waste</p>
        <p>Service: Organic waste recycling</p>
    </div>

</div>

<a href="admin_dashboard.php" class="back-btn">
    ← Back to Admin Dashboard
</a>

<footer>
    <p>♻ Smart Waste Management & Recycling Portal</p>
</footer>

</body>
</html>