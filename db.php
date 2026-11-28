<?php
// Database configuration
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "pharmacy_db";

// Create connection
$conn = mysqli_connect($host, $user, $pass, $db_name);

// Check if connection is working
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>