

<?php
// Suppress default error reporting.
error_reporting(0);


// Set the default timezone.
date_default_timezone_set('Asia/Kolkata');

// Database credentials.
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'ggr';

// Attempt to establish a database connection.
$conn = mysqli_connect($host, $username, $password, $database);

// Check if the connection was successful.
if (!$conn) {
    // Display a detailed error message for debugging purposes.
    die("Connection failed: " . mysqli_connect_error());
}

?>
