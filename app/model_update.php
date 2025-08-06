<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");

$myid = $_SESSION['userid'];
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');

// Retrieve the POST data
$id = $_POST['id'];
$client_id = $_POST['client_id'];
$branch_id = $_POST['branch_id'];
$model_description = $_POST['model_description'];
$model_code = $_POST['model_code'];
$average = $_POST['average'];

// Prepare the SQL query for updating the model record
$sql = "UPDATE `model` SET
        `client_id` = '$client_id',
         `branch_id` = '$branch_id',
        `model_description` = '$model_description',
        `model_code` = '$model_code',
        `average` = '$average',
        `updated_by` = '$myid',
        `updated_date_time` = '$date'
        WHERE `id` = '$id'";



if (mysqli_query($conn, $sql)) {
    echo json_encode(array("statusCode" => 200));
} else {
    echo json_encode(array("statusCode" => 201));
}

mysqli_close($conn);
?>
