<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT 
            wr.request_id,
            wc.category_name,
            wr.quantity,
            wr.pickup_address,
            wr.request_date,
            wr.status
        FROM waste_requests wr
        INNER JOIN waste_categories wc
        ON wr.category_id = wc.category_id
        WHERE wr.user_id = ?
        ORDER BY wr.request_id DESC";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Query Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Waste Requests</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #e8f8ef;
    margin: 0;
    padding: 20px;
}

.container {
    max-width: 1100px;
    margin: 30px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px #bbb;
}

h1 {
    text-align: center;
    color: #08783d;
}

.table-box {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
}

th, td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: center;
}

th {
    background: #07833e;
    color: white;
}

tr:nth-child(even) {
    background: #f0fff5;
}

.status {
    color: #b87900;
    font-weight: bold;
}

.back {
    display: inline-block;
    margin-top: 20px;
    color: #08783d;
    text-decoration: none;
    font-weight: bold;
}
</style>
</head>

<body>

<div class="container">

<h1>♻ My Waste Requests</h1>

<div class="table-box">
<table>

<tr>
    <th>Request ID</th>
    <th>Waste Category</th>
    <th>Quantity (Kg)</th>
    <th>Pickup Address</th>
    <th>Request Date</th>
    <th>Status</th>
</tr>

<?php
if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
?>

<tr>
    <td><?php echo htmlspecialchars($row['request_id']); ?></td>

    <td><?php echo htmlspecialchars($row['category_name']); ?></td>

    <td><?php echo htmlspecialchars($row['quantity']); ?></td>

    <td><?php echo htmlspecialchars($row['pickup_address']); ?></td>

    <td><?php echo htmlspecialchars($row['request_date']); ?></td>

    <td class="status"><?php echo htmlspecialchars($row['status']); ?></td>
</tr>

<?php
    }

} else {
    echo "<tr><td colspan='6'>No Waste Requests Found</td></tr>";
}
?>

</table>
</div>

<a class="back" href="user_dashboard.php">
← Back to Dashboard
</a>

</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>