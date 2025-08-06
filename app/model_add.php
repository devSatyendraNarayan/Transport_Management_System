<?php
session_start();
include("../inc/db_conn.php");

$myid = $_SESSION['userid'];
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');

// Retrieve POST data
$client_id = $_POST['client_id'];
$branch_id = $_POST['branch_id'];
$model_description = $_POST['model_description'];
$model_code = $_POST['model_code'];
$average = $_POST['average'];

// Insert model data into the database
$insertQuery = "INSERT INTO model (client_id,branch_id, model_description, model_code, average, created_by, created_date_time, is_deleted)
                 VALUES ('$client_id','$branch_id', '$model_description', '$model_code', '$average', '$myid', '$date', 'N')";

                // echo $insertQuery;
                // exit;


if (mysqli_query($conn, $insertQuery)) {
    echo json_encode(['statusCode' => 200, 'message' => 'Model added successfully.']);
} else {
    echo json_encode(['statusCode' => 500, 'message' => 'Failed to add model.']);
}

mysqli_close($conn);
?>
