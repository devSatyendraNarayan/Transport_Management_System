<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");

$myid = $_SESSION['userid'];
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');

// Retrieve the POST data
$id = $_POST['id'];
$name = $_POST['name'];
$gst_no = $_POST['gst_no'];
$state = $_POST['state'];
$city = $_POST['city'];
$address = $_POST['address'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$vendor_code = $_POST['vendor'];


// Prepare the SQL query for updating the client record
$sql = "UPDATE `client` SET
        `name` = '$name',
        `GST_number` = '$gst_no',
        `state` = '$state',
        `city` = '$city',
        `address` = '$address',
        `email` = '$email',
        `phone` = '$phone',
        `vendor_code` = '$vendor_code',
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
