<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");

$myid = $_SESSION['userid'];
$userType = $_SESSION['userType'];
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');

$id = $_POST['id'];
$from_point = $_POST['from_point'];
$to_point = $_POST['to_point'];
$distance = $_POST['distance'];

// Prepare the SQL query for updating the distance record
$sql = "UPDATE `distance` SET
        `from_point` = '$from_point',
        `to_point` = '$to_point',
        `distance` = '$distance',
        updated_by = '$myid',
        updated_date_time = '$date'
        WHERE `id` = '$id'";



if (mysqli_query($conn, $sql)) {
    echo json_encode(array("statusCode" => 200));
} else {
    echo json_encode(array("statusCode" => 201));
}

mysqli_close($conn);
?>
