<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

include "db.php";

$user_id = (int)$_SESSION['user_id'];

$sql = "SELECT 
            ps.schedule_id,
            ps.request_id,
            ps.pickup_date,
            ps.pickup_time,
            ps.staff_name,
            ps.status
        FROM pickup_schedules ps
        INNER JOIN waste_requests wr
        ON ps.request_id = wr.request_id
        WHERE wr.user_id = ?
        ORDER BY ps.pickup_date DESC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database Error: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Pickup Schedules</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #eaf7ed;
    padding: 20px;
}

.container {
    max-width: 1100px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}

h1 {
    text-align: center;
    color: #08783e;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
    min-width: 750px;
}

th {
    background: #08783e !important;
    color: white !important;
    padding: 15px 10px;
    border: 1px solid #ddd;
    text-align: center;
    font-size: 15px;
    font-weight: bold;
    white-space: nowrap;
}

td {
    padding: 13px 10px;
    border: 1px solid #ddd;
    text-align: center;
    color: #222;
    font-size: 14px;
}

tr:nth-child(even) {
    background: #f1faf3;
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

.message {
    text-align: center;
    color: #555;
}

@media(max-width: 600px) {
    .container {
        padding: 12px;
    }

    h1 {
        font-size: 22px;
    }
}
</style>
</head>

<body>

<div class="container">

<h1>♻ My Pickup Schedules</h1>

<div style="overflow-x:auto;">

<table>

<thead>
<tr>
<th>Schedule ID</th>
<th>Request ID</th>
<th>Pickup Date</th>
<th>Pickup Time</th>
<th>Staff Name</th>
<th>Status</th>
</tr>
</thead>

<tbody>

<?php if ($result->num_rows > 0) { ?>

<?php while ($row = $result->fetch_assoc()) { ?>

<tr>
<td><?php echo htmlspecialchars($row['schedule_id']); ?></td>
<td><?php echo htmlspecialchars($row['request_id']); ?></td>
<td><?php echo htmlspecialchars($row['pickup_date']); ?></td>
<td><?php echo htmlspecialchars($row['pickup_time']); ?></td>
<td><?php echo htmlspecialchars($row['staff_name']); ?></td>
<td><?php echo htmlspecialchars($row['status']); ?></td>
</tr>

<?php } ?>

<?php } else { ?>

<tr>
<td colspan="6">No Pickup Schedules Found</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>

<a href="user_dashboard.php" class="back-btn">
← Back to User Dashboard
</a>

</div>

</body>
</html>