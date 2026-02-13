<?php
$servername = "localhost";  // Your MySQL server (usually 'localhost')
$username = "root";         // Your MySQL username (usually 'root')
$password = "";             // Your MySQL password (leave empty if you don't have one)
$dbname = "A4U_WORLD";      // The new database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
