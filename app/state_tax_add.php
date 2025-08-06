<?php
session_start();
include("../inc/db_conn.php");

$myid = $_SESSION['userid']; // The ID of the user adding the tax entry
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');

// Retrieve POST data
$state_id = $_POST['state_id'];
$model_id = $_POST['model_id'];
$toll = $_POST['toll'];
$tax_amt = $_POST['tax_amt'];

// Insert state tax data into the database
$insertQuery = "INSERT INTO state_tax (state_id,model_id, toll, tax_amt, created_by, updated_by, created_date_time, updated_date_time, is_deleted)
                 VALUES ('$state_id','$model_id', '$toll', '$tax_amt', '$myid', '$myid', '$date', '$date', 'N')";


// echo $insertQuery;
// exit;

if (mysqli_query($conn, $insertQuery)) {
    echo json_encode(['statusCode' => 200, 'message' => 'State tax added successfully.']);
} else {
    echo json_encode(['statusCode' => 500, 'message' => 'Failed to add state tax.']);
}

mysqli_close($conn);
?>
