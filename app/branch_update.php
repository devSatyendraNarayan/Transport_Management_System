<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");

$myid = $_SESSION['userid']; // The user ID of the logged-in user
$userType = $_SESSION['userType'];
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');

// Retrieve POST data
$id = $_POST['id'];
$client_id = $_POST['client_id'];
$branch_name = $_POST['branch'];

// Prepare the SQL query for updating the branch record
$sql = "UPDATE `branch` SET
        `client_id` = '$client_id',
        `branch_name` = '$branch_name',
        updated_by = '$myid',
        updated_date_time = '$date'
        WHERE `id` = '$id'";


// Execute the query and check for success
if (mysqli_query($conn, $sql)) {
    echo json_encode(array("statusCode" => 200, 'message' => 'Branch updated successfully.'));
} else {
    echo json_encode(array("statusCode" => 500, 'message' => 'Failed to update branch.'));
}

mysqli_close($conn);
?>
