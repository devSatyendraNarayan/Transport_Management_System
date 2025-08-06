<?php
session_start();
include("../inc/db_conn.php");

$myid = $_SESSION['userid']; // The ID of the user adding the branch
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');

// Retrieve POST data
$client_id = $_POST['client_id'];
$branch_name = $_POST['branch'];

// Insert branch data into the database
$insertQuery = "INSERT INTO branch (client_id, branch_name, created_by, created_date_time, is_deleted)
                 VALUES ('$client_id', '$branch_name', '$myid', '$date', 'N')";



if (mysqli_query($conn, $insertQuery)) {
    echo json_encode(['statusCode' => 200, 'message' => 'Branch added successfully.']);
} else {
    echo json_encode(['statusCode' => 500, 'message' => 'Failed to add branch.']);
}

mysqli_close($conn);
?>
