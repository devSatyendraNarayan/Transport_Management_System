<?php
session_start();
include("../inc/db_conn.php");

$myid = $_SESSION['userid'];
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');




$id = $_POST['id'];
$allotment_date = $_POST['allotment_date'];
$collection_date = $_POST['collection_date'];
$marching_date = $_POST['marching_date'];
$exp_date_of_del=$_POST['exp_date_of_del']; //expected date of delivery
$driver_name = $_POST['driver_name'];
$driver_contact = $_POST['driver_contact'];
$driver_dl_no = $_POST['driver_dl_no'];
$driver_dl_validity = $_POST['driver_dl_validity'];
$way_bill_validity = $_POST['way_bill_validity'];
$dis_status = $_POST['dis_status'];


$status_db = "Pending_with_Delivery_&_POD";

// Update the new columns in the cr_allotment table for the given ID
$updateQuery = "UPDATE cr_allotment SET
                allot_date = '$allotment_date',
                coll_date = '$collection_date',
                march_date = '$marching_date',
                exp_date_of_del = '$exp_date_of_del',
                driver_name = '$driver_name',
                driver_contact_no = '$driver_contact',
                driver_dl_no = '$driver_dl_no',
                driver_dl_validity = '$driver_dl_validity',
                way_bill_validity = '$way_bill_validity',
               
                dis_updated_by = '$myid',
                dis_updated_date_time = '$date',
                status='$status_db'
                WHERE id = '$id'";
//  dispatch_status = '$dis_status',
// echo $updateQuery;
// exit;



$status_display = 'Pending with Delivery & POD';


// Execute the update query and check for success
if (mysqli_query($conn, $updateQuery)) {
  echo json_encode(['statusCode' => 200, 'message' => 'Dispatch updated successfully.', 'status' => $status_display]);
} else {
  echo json_encode(['statusCode' => 500, 'message' => 'Failed to update record.']);
}
// Close the database connection
mysqli_close($conn);
