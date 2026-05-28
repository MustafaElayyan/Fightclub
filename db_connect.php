<?php
// ============================================================
//  db_connect.php — shared database connection
//  Include this at the top of every PHP page that needs MySQL
// ============================================================

$servername = "localhost";
$username   = "root";   // change to your MySQL username
$password   = "";       // change to your MySQL password
$dbname     = "campusconnect_db";

// Connect using the mysqli object (as required by curriculum)
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
