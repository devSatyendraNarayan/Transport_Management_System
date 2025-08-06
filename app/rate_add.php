<?php
session_start();
include("../inc/db_conn.php");

// Retrieve user ID from session
$myid = $_SESSION['userid'];
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');

// Retrieve POST data
$client_id = $_POST['client_id'];
$distance_id = $_POST['location_id'];
$model_id = $_POST['model_id'];
$basic = $_POST['basic'];
$enrollment = $_POST['enrollment'];
$enrollment_toll = $_POST['enrollment_toll'];
$enrollment_tax = $_POST['enrollment_tax'];

// Prepare SQL query to insert data into rate_chart
$insertQuery = "INSERT INTO rate_chart (client_id, location_id, model_id, basic, enrollment, enrollment_toll, enrollment_tax, created_by, created_date_time, is_deleted)
                 VALUES ('$client_id', '$distance_id', '$model_id', '$basic', '$enrollment', '$enrollment_toll', '$enrollment_tax', '$myid', '$date', 'N')";



// Execute the query and return a JSON response
if (mysqli_query($conn, $insertQuery)) {
    echo json_encode(['statusCode' => 200, 'message' => 'Rate added successfully.']);
} else {
    echo json_encode(['statusCode' => 500, 'message' => 'Failed to add rate.']);
}

// Close the database connection
mysqli_close($conn);
?>
