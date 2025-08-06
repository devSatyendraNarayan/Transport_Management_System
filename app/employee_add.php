<?php
session_start();
include("../inc/db_conn.php");

$myid = $_SESSION['userid'];
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');

// Retrieve POST data
$name = $_POST['name'];
$DOJ = $_POST['doj'];
$personal_no = $_POST['personal'];

$contact_no = $_POST['phone'];
$aadhar_no = $_POST['aadhar'];
$email_id = $_POST['email'];
$role_id = $_POST['role'];

// Insert employee data into the database
$sql = "INSERT INTO employee (name, DOJ,personal_no, contact_no, aadhar_no, email_id, role, created_by, created_date_time, is_deleted)
                 VALUES ('$name', '$DOJ','$personal_no', '$contact_no', '$aadhar_no', '$email_id', '$role_id', '$myid', '$date', 'N')";



if (mysqli_query($conn, $sql)) {
    echo json_encode(['statusCode' => 200, 'message' => 'Employee added successfully.']);
} else {
    echo json_encode(['statusCode' => 500, 'message' => 'Failed to add employee.']);
}

mysqli_close($conn);
?>
