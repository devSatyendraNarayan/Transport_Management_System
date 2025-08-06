<?php
session_start();
include("../inc/check_login.php"); // Include login check
include("../inc/db_conn.php"); // Include database connection

$myid = $_SESSION['userid']; // Get current user's ID from session
$userType = $_SESSION['userType']; // Get user type from session
date_default_timezone_set("Asia/Kolkata"); // Set timezone
$date = date('Y-m-d H:i:s'); // Current date and time

// Get data from POST request
$id = $_POST['id'];
$client_id = $_POST['client_id'];
$location_id = $_POST['location_id'];
$model_id = $_POST['model_id'];
$basic = $_POST['basic'];
$enrollment = $_POST['enrollment'];
$enrollment_toll = $_POST['enrollment_toll'];
$enrollment_tax = $_POST['enrollment_tax'];

// Prepare the SQL query for updating the rate record
$sql = "UPDATE `rate_chart` SET
        `client_id` = '$client_id',
        `location_id` = '$location_id',
        `model_id` = '$model_id',
        `basic` = '$basic',
        `enrollment` = '$enrollment',
        `enrollment_toll` = '$enrollment_toll',
        `enrollment_tax` = '$enrollment_tax',
        updated_by = '$myid',
        updated_date_time = '$date'
        WHERE `id` = '$id'";



// Execute the SQL query and return appropriate response
if (mysqli_query($conn, $sql)) {
    echo json_encode(array("statusCode" => 200, "message" => "Rate updated successfully"));
} else {
    echo json_encode(array("statusCode" => 201, "message" => "Error updating rate: " . mysqli_error($conn)));
}

// Close the database connection
mysqli_close($conn);
?>
