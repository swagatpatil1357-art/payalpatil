<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

$message = "";

// INSERT DATA
if (isset($_POST['add'])) {
    $name = $_POST['center_name'];
    $address = $_POST['address'];
    $contact = $_POST['contact_number'];
    $type = $_POST['waste_type'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO recycling_centers
        (center_name, address, contact_number, waste_type)
        VALUES (?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "ssss",
        $name, $address, $contact, $type);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: admin_recycling_centers.php");
        exit();
    } else {
        $message = "Insert Failed!";
    }
}

// UPDATE DATA
if (isset($_POST['update'])) {
    $id = (int)$_POST['center_id'];
    $name = $_POST['center_name'];
    $address = $_POST['address'];
    $contact = $_POST['contact_number'];
    $type = $_POST['waste_type'];

    $stmt = mysqli_prepare($conn,
        "UPDATE recycling_centers
        SET center_name=?, address=?, contact_number=?, waste_type=?
        WHERE center_id=?");

    mysqli_stmt_bind_param($stmt, "ssssi",
        $name, $address, $contact, $type, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: admin_recycling_centers.php");
        exit();
    } else {
        $message = "Update Failed!";
    }
}

// DELETE DATA
if (isset($_POST['delete'])) {
    $id = (int)$_POST['center_id'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM recycling_centers WHERE center_id=?");

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: admin_recycling_centers.php");
        exit();
    } else {
        $message = "Delete Failed!";
    }
}

// EDIT DATA
$edit_data = null;

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM recycling_centers WHERE center_id=?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result_edit = mysqli_stmt_get_result($stmt);
    $edit_data = mysqli_fetch_assoc($result_edit);
}

// DISPLAY DATA
$result = mysqli_query($conn,
    "SELECT * FROM recycling_centers ORDER BY center_id ASC");

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Recycling Centers</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #eef7f0;
    margin: 0;
    padding: 20px;
}

header {
    background: #08783e;
    color: white;
    text-align: center;
    padding: 25px;
    border-radius: 12px;
}

.container {
    width: 95%;
    margin: 25px auto;
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 3px 12px #ccc;
    overflow-x: auto;
}

h2 {
    color: #08783e;
    text-align: center;
}

form.add-form {
    max-width: 500px;
    margin: 20px auto;
}

input, select {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
}

button {
    background: #08783e;
    color: white;
    padding: 10px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

.delete-btn {
    background: #d62828;
}

.edit-btn {
    background: #e69b13;
    color: white;
    padding: 8px 12px;
    text-decoration: none;
    border-radius: 5px;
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
    <h2>Manage Recycling Centers</h2>
</header>

<div class="container">

<h2>
<?php echo $edit_data ? "Update Recycling Center" : "Add New Recycling Center"; ?>
</h2>

<form method="POST" class="add-form">

<?php if ($edit_data) { ?>
    <input type="hidden" name="center_id"
    value="<?php echo (int)$edit_data['center_id']; ?>">
<?php } ?>

<input type="text" name="center_name"
placeholder="Center Name" required
value="<?php echo htmlspecialchars($edit_data['center_name'] ?? ''); ?>">

<input type="text" name="address"
placeholder="Address" required
value="<?php echo htmlspecialchars($edit_data['address'] ?? ''); ?>">

<input type="text" name="contact_number"
placeholder="Contact Number" required
value="<?php echo htmlspecialchars($edit_data['contact_number'] ?? ''); ?>">

<select name="waste_type" required>
    <option value="">Select Waste Type</option>
    <?php
    $types = ['Plastic', 'Paper', 'Electronic', 'Wet Waste'];
    foreach ($types as $type) {
        $selected = (($edit_data['waste_type'] ?? '') == $type)
            ? 'selected' : '';
        echo "<option value='" . htmlspecialchars($type) . "' $selected>" .
             htmlspecialchars($type) . "</option>";
    }
    ?>
</select>

<?php if ($edit_data) { ?>
    <button type="submit" name="update">Update Center</button>
    <a href="admin_recycling_centers.php">Cancel</a>
<?php } else { ?>
    <button type="submit" name="add">Add Center</button>
<?php } ?>

</form>

<h2>Recycling Centers List</h2>

<table>
<tr>
    <th>Center ID</th>
    <th>Center Name</th>
    <th>Address</th>
    <th>Contact Number</th>
    <th>Waste Type</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo (int)$row['center_id']; ?></td>
    <td><?php echo htmlspecialchars($row['center_name']); ?></td>
    <td><?php echo htmlspecialchars($row['address']); ?></td>
    <td><?php echo htmlspecialchars($row['contact_number']); ?></td>
    <td><?php echo htmlspecialchars($row['waste_type']); ?></td>

    <td>
        <a class="edit-btn"
        href="admin_recycling_centers.php?edit=<?php echo (int)$row['center_id']; ?>">
        Edit</a>

        <form method="POST" style="display:inline;"
        onsubmit="return confirm('Are you sure you want to delete this center?');">

            <input type="hidden" name="center_id"
            value="<?php echo (int)$row['center_id']; ?>">

            <button type="submit" name="delete"
            class="delete-btn">Delete</button>
        </form>
    </td>
</tr>
<?php } ?>

</table>

<a href="admin_dashboard.php" class="back-btn">
    ← Back to Admin Dashboard
</a>

</div>

</body>
</html>