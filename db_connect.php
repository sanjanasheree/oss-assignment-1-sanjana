<?php
// db_connect.php
$servername = "localhost";
$username = "root"; // Default XAMPP username
$password = "";     // Default XAMPP password
$dbname = "disaster_relief_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection and handle errors gracefully
if ($conn->connect_error) {
    die("<div class='error-msg'><strong>Database Connection Failed:</strong> " . $conn->connect_error . "</div>");
}
?>