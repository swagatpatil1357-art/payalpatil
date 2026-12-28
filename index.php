<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Smart Waste Management & Recycling Portal</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #eaf5ed;
    color: #234b35;
}

header {
    background: linear-gradient(135deg, #075e43, #19a36b);
    color: white;
    text-align: center;
    padding: 40px 15px;
}

header h1 {
    font-size: 32px;
    margin-bottom: 12px;
}

header p {
    font-size: 17px;
}

.hero {
    text-align: center;
    padding: 40px 15px;
}

.hero h2 {
    font-size: 29px;
    margin-bottom: 15px;
}

.hero p {
    margin-bottom: 25px;
}

.buttons a {
    display: inline-block;
    background: #08794e;
    color: white;
    text-decoration: none;
    padding: 13px 25px;
    margin: 8px;
    border-radius: 8px;
    font-weight: bold;
    transition: 0.3s;
}

.buttons a:hover {
    background: #034d32;
    transform: translateY(-3px);
}

.section-title {
    text-align: center;
    font-size: 27px;
    color: #075e43;
    margin: 20px 0;
}

.container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 22px;
    padding: 25px;
    max-width: 1250px;
    margin: auto;
}

.card {
    background: white;
    border-radius: 15px;
    text-align: center;
    padding: 15px;
    box-shadow: 0 4px 15px #0002;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-7px);
    box-shadow: 0 8px 20px #0003;
}

.card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 12px;
}

.card h3 {
    color: #08794e;
    margin: 15px 0 10px;
    font-size: 19px;
}

.card p {
    font-size: 14px;
    line-height: 1.6;
    color: #555;
}

footer {
    background: #075e43;
    color: white;
    text-align: center;
    padding: 20px;
    margin-top: 30px;
    line-height: 1.8;
}

@media(max-width: 550px) {
    header h1 {
        font-size: 25px;
    }

    .hero h2 {
        font-size: 23px;
    }
}
</style>
</head>

<body>

<header>
    <h1>♻ Smart Waste Management</h1>
    <p>Smart Waste Management & Recycling Portal</p>
</header>

<section class="hero">

    <h2>Welcome to Our Website 🌿</h2>

    <p>Keep Our Environment Clean and Green.</p>

    <div class="buttons">
        <a href="register.html">User Registration</a>
        <a href="login.html">User Login</a>
        <a href="admin_login.html">Admin Login</a>
    </div>

</section>

<h2 class="section-title">Our Waste Categories ♻</h2>

<div class="container">

    <div class="card">
        <img src="images/wet_waste.jpeg" alt="Wet Waste">
        <h3>🍃 Wet Waste</h3>
        <p>Separate food waste and vegetable peels for composting.</p>
    </div>

    <div class="card">
        <img src="images/dry_waste.jpeg" alt="Dry Waste">
        <h3>📦 Dry Waste</h3>
        <p>Recycle cardboard, paper and other dry materials.</p>
    </div>

    <div class="card">
        <img src="images/plastic_waste.jpeg" alt="Plastic Waste">
        <h3>🥤 Plastic Waste</h3>
        <p>Collect and recycle plastic bottles and containers.</p>
    </div>

    <div class="card">
        <img src="images/E_waste.jpeg" alt="E-Waste">
        <h3>💻 E-Waste</h3>
        <p>Manage old electronic items responsibly.</p>
    </div>

    <div class="card">
        <img src="images/paper_waste.jpeg" alt="Paper Waste">
        <h3>📄 Paper Waste</h3>
        <p>Collect and recycle newspapers, cardboard and used paper.</p>
    </div>

</div>

<footer>
    <p>© 2026 Smart Waste Management & Recycling Portal</p>
    <p>Keep Your City Clean and Green 🌍</p>
</footer>

</body>
</html>