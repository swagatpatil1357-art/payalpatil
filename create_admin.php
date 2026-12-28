<?php
include 'db.php';

$admin_name = "Administrator";
$username = "admin";
$password = password_hash("Admin@12345", PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn,
    "SELECT admin_id FROM admin WHERE username = ?");

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {

    $row = mysqli_fetch_assoc($result);

    $update = mysqli_prepare($conn,
        "UPDATE admin SET admin_name = ?, password = ? WHERE admin_id = ?");

    mysqli_stmt_bind_param(
        $update, "ssi", $admin_name, $password, $row['admin_id']
    );

    mysqli_stmt_execute($update);

    echo "Admin Account Updated Successfully!";

} else {

    $insert = mysqli_prepare($conn,
        "INSERT INTO admin (admin_name, username, password)
         VALUES (?, ?, ?)");

    mysqli_stmt_bind_param(
        $insert, "sss", $admin_name, $username, $password
    );

    mysqli_stmt_execute($insert);

    echo "Admin Account Created Successfully!";
}
?>