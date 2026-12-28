<?php

$host = "localhost";
$username = "root";
$password = "root"; 
$database = "smart_waste_management";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

?>