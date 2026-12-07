<?php
// filepath: c:\xampp\htdocs\rainbow-funland\db_connection.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "rainbow_funland";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>