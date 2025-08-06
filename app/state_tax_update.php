<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");

$myid = $_SESSION['userid']; // The user ID of the logged-in user
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');

// Retrieve POST data
$id = $_POST['id'];
$state_id = $_POST['state_id'];
$model_id = $_POST['model_id'];


$toll = $_POST['toll'];
$tax_amt = $_POST['tax_amt'];

// Prepare the SQL query for updating the state tax record
$sql = "UPDATE state_tax SET
        state_id = '$state_id',
        model_id = '$model_id',
        toll = '$toll',
        tax_amt = '$tax_amt',
        updated_by = '$myid',
        updated_date_time = '$date'
        WHERE id = '$id'";



// Execute the query and check for success
if (mysqli_query($conn, $sql)) {
    echo json_encode(array("statusCode" => 200, 'message' => 'State tax updated successfully.'));
} else {
    echo json_encode(array("statusCode" => 500, 'message' => 'Failed to update state tax.'));
}

mysqli_close($conn);
?>
