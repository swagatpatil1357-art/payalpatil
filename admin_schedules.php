<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

include "db.php";

$message = "";

// ADD PICKUP SCHEDULE
if (isset($_POST['add_schedule'])) {

    $request_id = (int)$_POST['request_id'];
    $pickup_date = $_POST['pickup_date'];
    $pickup_time = $_POST['pickup_time'];
    $staff_name = trim($_POST['staff_name']);

    if ($request_id > 0 && $pickup_date != "" &&
        $pickup_time != "" && $staff_name != "") {

        // Check whether schedule already exists
        $check = $conn->prepare(
            "SELECT schedule_id FROM pickup_schedules WHERE request_id=?"
        );

        $check->bind_param("i", $request_id);
        $check->execute();
        $check_result = $check->get_result();

        if ($check_result->num_rows > 0) {

            $message = "Schedule already exists for this request!";

        } else {

            $stmt = $conn->prepare(
                "INSERT INTO pickup_schedules
                (request_id, pickup_date, pickup_time, staff_name, status)
                VALUES (?, ?, ?, ?, 'Scheduled')"
            );

            $stmt->bind_param(
                "isss",
                $request_id,
                $pickup_date,
                $pickup_time,
                $staff_name
            );

            if ($stmt->execute()) {
                $message = "Pickup Schedule Added Successfully!";
            } else {
                $message = "Schedule Add Failed: " . $stmt->error;
            }

            $stmt->close();
        }

        $check->close();

    } else {
        $message = "Please fill all fields!";
    }
}

// GET WASTE REQUESTS WITHOUT SCHEDULE
$requests = $conn->query(
    "SELECT wr.request_id, u.name, wc.category_name
     FROM waste_requests wr
     LEFT JOIN users u ON wr.user_id = u.user_id
     LEFT JOIN waste_categories wc ON wr.category_id = wc.category_id
     LEFT JOIN pickup_schedules ps ON wr.request_id = ps.request_id
     WHERE ps.request_id IS NULL
     ORDER BY wr.request_id DESC"
);

if (!$requests) {
    die("Request Error: " . $conn->error);
}

// DISPLAY ALL PICKUP SCHEDULES
$sql = "SELECT
            ps.schedule_id,
            ps.request_id,
            u.name,
            wc.category_name,
            ps.pickup_date,
            ps.pickup_time,
            ps.staff_name,
            ps.status
        FROM pickup_schedules ps
        LEFT JOIN waste_requests wr ON ps.request_id = wr.request_id
        LEFT JOIN users u ON wr.user_id = u.user_id
        LEFT JOIN waste_categories wc ON wr.category_id = wc.category_id
        ORDER BY ps.schedule_id DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Database Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Pickup Schedules</title>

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
    padding: 20px;
    border-radius: 10px;
}

.container {
    background: white;
    padding: 20px;
    margin: 25px auto;
    max-width: 1100px;
    border-radius: 12px;
}

input, select {
    width: 100%;
    padding: 12px;
    margin: 8px 0 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
}

button {
    background: #08783e;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    background: #055c2e;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}

th {
    background: #08783e;
    color: white;
}

.message {
    color: green;
    font-weight: bold;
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
    <h2>Manage Pickup Schedules</h2>
</header>

<div class="container">

<p class="message">
    <?php echo htmlspecialchars($message); ?>
</p>

<h2>➕ Add Pickup Schedule</h2>

<form method="POST">

<label>Select Waste Request</label>

<select name="request_id" required>
    <option value="">-- Select Request --</option>

    <?php while ($req = $requests->fetch_assoc()) { ?>
        <option value="<?php echo (int)$req['request_id']; ?>">
            <?php
            echo "Request #" . (int)$req['request_id']
                . " - " . htmlspecialchars($req['name'] ?? 'Unknown User')
                . " - " . htmlspecialchars($req['category_name'] ?? 'Unknown Category');
            ?>
        </option>
    <?php } ?>

</select>

<label>Pickup Date</label>
<input type="date" name="pickup_date" required>

<label>Pickup Time</label>
<input type="time" name="pickup_time" required>

<label>Staff Name</label>
<input type="text" name="staff_name"
placeholder="Enter Staff Name" required>

<button type="submit" name="add_schedule">
    Add Pickup Schedule
</button>

</form>

<h2>📅 Pickup Schedules List</h2>

<div style="overflow-x:auto;">

<table>

<tr>
<th>Schedule ID</th>
<th>Request ID</th>
<th>User Name</th>
<th>Category</th>
<th>Pickup Date</th>
<th>Pickup Time</th>
<th>Staff Name</th>
<th>Status</th>
</tr>

<?php if ($result->num_rows > 0) { ?>

<?php while ($row = $result->fetch_assoc()) { ?>

<tr>
<td><?php echo (int)$row['schedule_id']; ?></td>
<td><?php echo (int)$row['request_id']; ?></td>
<td><?php echo htmlspecialchars($row['name'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($row['category_name'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($row['pickup_date']); ?></td>
<td><?php echo htmlspecialchars($row['pickup_time']); ?></td>
<td><?php echo htmlspecialchars($row['staff_name']); ?></td>
<td><?php echo htmlspecialchars($row['status']); ?></td>
</tr>

<?php } ?>

<?php } else { ?>

<tr>
<td colspan="8">No Pickup Schedules Found</td>
</tr>

<?php } ?>

</table>

</div>

<a href="admin_dashboard.php" class="back-btn">
    ← Back to Admin Dashboard
</a>

</div>

</body>
</html>