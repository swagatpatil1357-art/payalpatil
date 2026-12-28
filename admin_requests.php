<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

include "db.php";

$message = "";

if (isset($_POST['update_status'])) {
    $request_id = (int)$_POST['request_id'];
    $status = $_POST['status'];

    $allowed = ["Pending", "Approved", "Completed", "Rejected"];

    if (in_array($status, $allowed)) {
        $stmt = $conn->prepare(
            "UPDATE waste_requests SET status=? WHERE request_id=?"
        );
        $stmt->bind_param("si", $status, $request_id);

        if ($stmt->execute()) {
            $message = "Request Status Updated Successfully!";
        } else {
            $message = "Update Failed!";
        }
        $stmt->close();
    }
}

$sql = "SELECT wr.request_id, u.name, wc.category_name,
        wr.quantity, wr.pickup_address, wr.request_date, wr.status
        FROM waste_requests wr
        LEFT JOIN users u ON wr.user_id = u.user_id
        LEFT JOIN waste_categories wc ON wr.category_id = wc.category_id
        ORDER BY wr.request_id DESC";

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
<title>Admin Waste Requests</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #e8f8ef;
    margin: 0;
    padding: 20px;
}

.container {
    max-width: 1250px;
    margin: 20px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px #bbb;
}

h1 {
    text-align: center;
    color: #08783d;
}

.back {
    color: #08783d;
    text-decoration: none;
    font-weight: bold;
}

.message {
    text-align: center;
    color: green;
    font-weight: bold;
}

.table-box {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
    min-width: 950px;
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

select {
    padding: 8px;
    border: 1px solid #aaa;
    border-radius: 5px;
}

button {
    background: #07833e;
    color: white;
    border: none;
    padding: 9px 14px;
    border-radius: 5px;
    cursor: pointer;
}
</style>
</head>

<body>

<div class="container">

<a class="back" href="admin_dashboard.php">
← Back to Dashboard
</a>

<h1>🗑 Manage Waste Requests</h1>

<p class="message">
<?php echo htmlspecialchars($message); ?>
</p>

<div class="table-box">

<table>
<tr>
    <th>Request ID</th>
    <th>User Name</th>
    <th>Waste Category</th>
    <th>Quantity (Kg)</th>
    <th>Pickup Address</th>
    <th>Request Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php if ($result->num_rows > 0) { ?>

<?php while ($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?php echo (int)$row['request_id']; ?></td>

    <td>
        <?php echo htmlspecialchars($row['name'] ?? 'Unknown'); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['category_name'] ?? 'Unknown'); ?>
    </td>

    <td><?php echo htmlspecialchars($row['quantity']); ?></td>

    <td>
        <?php echo htmlspecialchars($row['pickup_address']); ?>
    </td>

    <td><?php echo htmlspecialchars($row['request_date']); ?></td>

    <td><?php echo htmlspecialchars($row['status']); ?></td>

    <td>
        <form method="POST">

            <input type="hidden" name="request_id"
                   value="<?php echo (int)$row['request_id']; ?>">

            <select name="status">
                <?php
                $statuses = ["Pending", "Approved", "Completed", "Rejected"];

                foreach ($statuses as $s) {
                    $selected = ($row['status'] == $s) ? "selected" : "";
                    echo "<option value='" . htmlspecialchars($s) . "' $selected>"
                         . htmlspecialchars($s) . "</option>";
                }
                ?>
            </select>

            <br><br>

            <button type="submit" name="update_status">
                Update
            </button>

        </form>
    </td>
</tr>

<?php } ?>

<?php } else { ?>

<tr>
    <td colspan="8">No Waste Requests Found</td>
</tr>

<?php } ?>

</table>
</div>
</div>

</body>
</html>
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

include "db.php";

$message = "";

// Update Request Status
if (isset($_POST['update_status'])) {

    $request_id = (int)$_POST['request_id'];
    $status = $_POST['status'];

    $allowed = ["Pending", "Approved", "Completed", "Rejected"];

    if (in_array($status, $allowed)) {

        $stmt = $conn->prepare(
            "UPDATE waste_requests SET status=? WHERE request_id=?"
        );

        $stmt->bind_param("si", $status, $request_id);

        if ($stmt->execute()) {
            $message = "Request Status Updated Successfully!";
        } else {
            $message = "Status Update Failed!";
        }

        $stmt->close();
    }
}

// Fetch All Waste Requests
$sql = "SELECT
            wr.request_id,
            u.name,
            wc.category_name,
            wr.quantity,
            wr.pickup_address,
            wr.request_date,
            wr.status
        FROM waste_requests wr
        LEFT JOIN users u ON wr.user_id = u.user_id
        LEFT JOIN waste_categories wc
        ON wr.category_id = wc.category_id
        ORDER BY wr.request_id DESC";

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

<title>Admin Waste Requests</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #e8f8ef;
    margin: 0;
    padding: 20px;
}

.container {
    max-width: 1250px;
    margin: 20px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px #bbb;
}

h1 {
    text-align: center;
    color: #08783e;
}

.back {
    color: #08783e;
    text-decoration: none;
    font-weight: bold;
}

.message {
    text-align: center;
    color: green;
    font-weight: bold;
}

.table-box {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
    min-width: 950px;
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

select {
    padding: 8px;
    border: 1px solid #aaa;
    border-radius: 5px;
}

button {
    background: #07833e;
    color: white;
    border: none;
    padding: 9px 14px;
    border-radius: 5px;
    cursor: pointer;
}
</style>
</head>

<body>

<div class="container">

<a class="back" href="admin_dashboard.php">
← Back to Dashboard
</a>

<h1>🗑 Manage Waste Requests</h1>

<p class="message">
<?php echo htmlspecialchars($message); ?>
</p>

<div class="table-box">

<table>

<tr>
    <th>Request ID</th>
    <th>User Name</th>
    <th>Waste Category</th>
    <th>Quantity (Kg)</th>
    <th>Pickup Address</th>
    <th>Request Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php if ($result->num_rows > 0) { ?>

<?php while ($row = $result->fetch_assoc()) { ?>

<tr>

<td>
<?php echo (int)$row['request_id']; ?>
</td>

<td>
<?php echo htmlspecialchars($row['name'] ?? 'Unknown'); ?>
</td>

<td>
<?php echo htmlspecialchars($row['category_name'] ?? 'Unknown'); ?>
</td>

<td>
<?php echo htmlspecialchars($row['quantity']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['pickup_address']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['request_date']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['status']); ?>
</td>

<td>

<form method="POST">

<input type="hidden" name="request_id"
value="<?php echo (int)$row['request_id']; ?>">

<select name="status">

<?php
$statuses = ["Pending", "Approved", "Completed", "Rejected"];

foreach ($statuses as $s) {
    $selected = ($row['status'] == $s) ? "selected" : "";

    echo "<option value='" . htmlspecialchars($s) .
    "' $selected>" . htmlspecialchars($s) . "</option>";
}
?>

</select>

<br><br>

<button type="submit" name="update_status">
Update
</button>

</form>

</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>
<td colspan="8">No Waste Requests Found</td>
</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>