<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

include "db.php";

$message = "";

// UPDATE USER
if (isset($_POST['update_user'])) {

    $id = (int)$_POST['user_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($password != "") {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "UPDATE users SET name=?, email=?, mobile=?, address=?, username=?, password=? WHERE user_id=?"
        );

        $stmt->bind_param(
            "ssssssi",
            $name, $email, $mobile, $address, $username,
            $hashed_password, $id
        );

    } else {

        $stmt = $conn->prepare(
            "UPDATE users SET name=?, email=?, mobile=?, address=?, username=? WHERE user_id=?"
        );

        $stmt->bind_param(
            "sssssi",
            $name, $email, $mobile, $address, $username, $id
        );
    }

    if ($stmt->execute()) {
        $message = "User Updated Successfully!";
    } else {
        $message = "Update Failed!";
    }
}

// DELETE USER
if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM users WHERE user_id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $message = "User Deleted Successfully!";
    } else {
        $message = "Cannot delete this user.";
    }
}

// EDIT USER
$edit_user = null;

if (isset($_GET['edit'])) {

    $id = (int)$_GET['edit'];

    $stmt = $conn->prepare(
        "SELECT user_id, name, email, mobile, address, username FROM users WHERE user_id=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result_edit = $stmt->get_result();
    $edit_user = $result_edit->fetch_assoc();
}

// DISPLAY USERS
$result = $conn->query(
    "SELECT user_id, name, email, mobile, address, username FROM users ORDER BY user_id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Manage Users</title>

<style>
body {
    font-family: Arial;
    background: #eaf7ed;
    margin: 0;
    padding: 20px;
}

h1 {
    text-align: center;
    color: #176b36;
}

.container {
    max-width: 1100px;
    margin: auto;
    background: white;
    padding: 20px;
    border-radius: 12px;
}

input {
    width: 95%;
    padding: 10px;
    margin: 7px 0;
    border: 1px solid #aaa;
    border-radius: 5px;
}

button {
    background: #198754;
    color: white;
    padding: 10px 18px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: left;
}

th {
    background: #198754;
    color: white;
}

a {
    color: #087b35;
    font-weight: bold;
}

.message {
    color: green;
    font-weight: bold;
}

.back {
    display: inline-block;
    margin-bottom: 15px;
}
</style>
</head>

<body>

<div class="container">

<a class="back" href="admin_dashboard.php">← Back to Dashboard</a>

<h1>👥 Manage Users</h1>

<p class="message">
<?php echo htmlspecialchars($message); ?>
</p>

<h2><?php echo $edit_user ? "Update User" : "Registered Users"; ?></h2>

<?php if ($edit_user) { ?>

<form method="POST">

<input type="hidden" name="user_id"
value="<?php echo (int)$edit_user['user_id']; ?>">

<input type="text" name="name" required
value="<?php echo htmlspecialchars($edit_user['name']); ?>"
placeholder="Full Name">

<input type="email" name="email" required
value="<?php echo htmlspecialchars($edit_user['email']); ?>"
placeholder="Email">

<input type="text" name="mobile" required
value="<?php echo htmlspecialchars($edit_user['mobile']); ?>"
placeholder="Mobile">

<input type="text" name="address" required
value="<?php echo htmlspecialchars($edit_user['address']); ?>"
placeholder="Address">

<input type="text" name="username" required
value="<?php echo htmlspecialchars($edit_user['username']); ?>"
placeholder="Username">

<input type="password" name="password"
placeholder="New Password (leave blank to keep old password)">

<button type="submit" name="update_user">
Update User
</button>

<a href="admin_users.php">Cancel</a>

</form>

<?php } ?>

<h2>Registered Users List</h2>

<div style="overflow-x:auto;">
<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Mobile</th>
<th>Address</th>
<th>Username</th>
<th>Action</th>
</tr>

<?php if ($result && $result->num_rows > 0) { ?>

<?php while ($row = $result->fetch_assoc()) { ?>

<tr>
<td><?php echo (int)$row['user_id']; ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['email']); ?></td>
<td><?php echo htmlspecialchars($row['mobile']); ?></td>
<td><?php echo htmlspecialchars($row['address']); ?></td>
<td><?php echo htmlspecialchars($row['username']); ?></td>

<td>
<a href="admin_users.php?edit=<?php echo (int)$row['user_id']; ?>">Edit</a>
<br><br>

<a href="admin_users.php?delete=<?php echo (int)$row['user_id']; ?>"
onclick="return confirm('Are you sure you want to delete this user?');">
Delete
</a>
</td>
</tr>

<?php } ?>

<?php } else { ?>

<tr>
<td colspan="7">No Users Found</td>
</tr>

<?php } ?>

</table>
</div>

</div>

</body>
</html>