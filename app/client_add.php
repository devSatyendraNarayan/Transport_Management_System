<?php
session_start();
include("../inc/db_conn.php");

$myid = $_SESSION['userid'];
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');

// Retrieve form inputs without applying ucfirst() and trim()
$client_name = $_POST['name'];
$gst_no = $_POST['gst_no'];
$state = $_POST['state'];
$city = $_POST['city'];
$address = $_POST['address'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$vendor_code = $_POST['vendor'];

// Insert client data into the database
$insertQuery = "INSERT INTO client (name, GST_number, state, city, address, email, phone, vendor_code, created_by, created_date_time)
                VALUES ('$client_name', '$gst_no', '$state', '$city', '$address', '$email', '$phone', '$vendor_code', '$myid', '$date')";

// echo $insertQuery;
// exit;

if (mysqli_query($conn, $insertQuery)) {
    echo json_encode(['statusCode' => 200, 'message' => 'Client added successfully.']);
} else {
    echo json_encode(['statusCode' => 500, 'message' => 'Failed to add client.']);
}

mysqli_close($conn);
?>
