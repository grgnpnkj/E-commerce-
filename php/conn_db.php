<?php
// Database connection settings from docker-compose.yml
$servername = "db"; // Service name of MySQL container
$username   = "ecommerce_user";
$password   = "ecommerce_pass";
$dbname     = "ecommerce";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
} else {
    // Uncomment the next line for debugging connection success
    // echo "Connected successfully to MySQL database!";
}
?>
