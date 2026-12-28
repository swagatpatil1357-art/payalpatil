<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

$sql = "SELECT * FROM complaints";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Complaints</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #eef7f0;
    padding: 20px;
}

header {
    background: #08783e;
    color: white;
    text-align: center;
    padding: 25px;
    border-radius: 10px;
}

.container {
    background: white;
    padding: 20px;
    margin: 30px auto;
    border-radius: 12px;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: center;
}

th {
    background: #08783e;
    color: white;
}

.back-btn {
    display: inline-block;
    background: #08783e;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 7px;
    margin-top: 20px;
}
</style>
</head>

<body>

<header>
    <h1>♻ Smart Waste Management</h1>
    <h2>Manage Complaints</h2>
</header>

<div class="container">

<h2>Complaints List</h2>

<table>
<tr>
<?php
if (mysqli_num_rows($result) > 0) {
    $fields = mysqli_fetch_fields($result);
    foreach ($fields as $field) {
        echo "<th>" . htmlspecialchars($field->name) . "</th>";
    }
?>
</tr>

<?php
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>" . htmlspecialchars((string)($value ?? '')) . "</td>";
        }
        echo "</tr>";
    }
} else {
    echo "<tr><td>No Complaints Found</td></tr>";
}
?>
</table>

<a href="admin_dashboard.php" class="back-btn">
    ← Back to Admin Dashboard
</a>

</div>
</body>
</html>