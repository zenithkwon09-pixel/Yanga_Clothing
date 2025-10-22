<?php
$servername = "sql312.infinityfree.com"; // usually 'localhost'
$username = "if0_40229160";        // your MySQL username
$password = "Bz1MLXM7Z60";            // your MySQL password
$dbname = "if0_40229160_db_yanga";    // the database you created

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
