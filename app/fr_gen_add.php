<?php
session_start();
// header('Content-Type: application/json');
include("../inc/db_conn.php");

$myid = $_SESSION['userid'];
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');




$id = $_POST['id'];
$fr_km = $_POST['fr_km'];
$fr_average = $_POST['fr_average'];
$fr_fuel = $_POST['fr_fuel'];
$fr_fuel_price = $_POST['fr_fuel_price'];
$fr_fuel_amt = $_POST['fr_fuel_amt'];
$fr_in_hand_diesel = $_POST['fr_in_hand_diesel'];
$fr_in_hand_diesel_rate = $_POST['fr_in_hand_diesel_rate'];
$fr_in_hand_diesel_total_price = $_POST['fr_in_hand_diesel_total_price'];
$fr_pump_diesel = $_POST['fr_pump_diesel'];
$fr_pump_rate = $_POST['fr_pump_rate'];
$fr_driver_payment = $_POST['fr_driver_payment'];
$fr_sml_pf = $_POST['fr_sml_pf'];
$fr_esic = $_POST['fr_esic'];
$fr_pump_total = $_POST['fr_pump_total'];
$fr_toll = $_POST['fr_toll'];
$fr_tax = $_POST['fr_tax'];
$fr_tr_amt = $_POST['fr_tr_amt'];
$fr_return_fare = $_POST['fr_return_fare'];
$fr_fastag_amt = $_POST['fr_fastag_amt'];
$fr_toll_slip_amt = $_POST['fr_toll_slip_amt'];
$driver_inc_remark = $_POST['driver_inc_remark'];
$fr_driver_inc = $_POST['fr_driver_inc'];
$fr_ali_expense = $_POST['fr_ali_expense'];
$fr_misc = $_POST['fr_misc'];
$fr_total = $_POST['fr_total'];

$status_db = "Pending_with_Dispatch";

// Update the new columns in the cr_allotment table for the given ID
$updateQuery = "UPDATE cr_allotment SET
                fr_km = '$fr_km',
                fr_average = '$fr_average',
                fr_fuel = '$fr_fuel',
                fr_fuel_price = '$fr_fuel_price',
                fr_fuel_amt = '$fr_fuel_amt',
                fr_in_hand_diesel = '$fr_in_hand_diesel',
fr_in_hand_diesel_rate = '$fr_in_hand_diesel_rate',
fr_in_hand_diesel_total_price = '$fr_in_hand_diesel_total_price',
                fr_pump_diesel = '$fr_pump_diesel',
                fr_pump_rate = '$fr_pump_rate',
                fr_driver_payment = '$fr_driver_payment',
                fr_sml_pf = '$fr_sml_pf',
                fr_esic= '$fr_esic',
                fr_pump_total = '$fr_pump_total',
                fr_toll = '$fr_toll',
                fr_tax = '$fr_tax',
                fr_tr_amt = '$fr_tr_amt',
fr_fastag_amt = '$fr_fastag_amt',
fr_toll_slip_amt = '$fr_toll_slip_amt',
                fr_return_fare = '$fr_return_fare',
                driver_inc_remark= '$driver_inc_remark',
                fr_driver_inc = '$fr_driver_inc',
                fr_ali_expense= '$fr_ali_expense',
                fr_misc = '$fr_misc',
                fr_total = '$fr_total',
                fr_updated_by = '$myid',
                fr_updated_date_time = '$date',
                status='$status_db'
                WHERE id = '$id'";

// echo $updateQuery;
// exit;

$status_display = "Pending with Dispatch";


// Execute the update query and check for success
if (mysqli_query($conn, $updateQuery)) {
  echo json_encode(['statusCode' => 200, 'message' => 'FR Generation updated successfully.', 'status' => $status_display]);
} else {
  echo json_encode(['statusCode' => 500, 'message' => 'Failed to update record.']);
}
// Close the database connection
mysqli_close($conn);
