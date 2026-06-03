<?php
// Configuration credentials for your local MySQL server
$server = "localhost";
$username = "root";
$password = ""; // XAMPP default password is empty/blank
$database = "portfolio_db";

// Attempt to establish a link with MySQL
$conn = mysqli_connect($server, $username, $password, $database);

// Verify if the connection succeeded
if (!$conn) {
    die("Database Link Failed: " . mysqli_connect_error());
}
?>