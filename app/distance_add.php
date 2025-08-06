<?php
session_start();
include("../inc/db_conn.php");

$myid = $_SESSION['userid'];
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');

// Retrieve POST data
$from_point = $_POST['from_point'];
$to_point = $_POST['to_point'];
$distance = $_POST['distance'];

// Insert distance data into the database
$insertQuery = "INSERT INTO distance (from_point, to_point, distance, created_by, created_date_time, is_deleted)
                 VALUES ('$from_point', '$to_point', '$distance', '$myid', '$date','N')";


// echo $insertQuery;
// exit;

if (mysqli_query($conn, $insertQuery)) {
    echo json_encode(['statusCode' => 200, 'message' => 'Distance added successfully.']);
} else {
    echo json_encode(['statusCode' => 500, 'message' => 'Failed to add distance.']);
}

mysqli_close($conn);
?>
