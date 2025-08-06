<?php
session_start();
include("../inc/db_conn.php");

$myid = $_SESSION['userid'];
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');



  $id = $_POST['id'];
  $bill_company_code = $_POST['bill_company_code'];
  $bill_financial_year = $_POST['bill_financial_year'];
  $bill_invoice_no= $_POST['bill_invoice_no'];
  $bill_chassis_no= $_POST['bill_chassis_no'];
  $bill_vendor_code= $_POST['bill_vendor_code'];
  $bill_bill_no = $_POST['bill_bill_no'];
  $bill_gr_no = $_POST['bill_gr_no'];
  $bill_gr_date = $_POST['bill_gr_date'];
  $bill_from_code = $_POST['bill_from_code'];
  $bill_from_name = $_POST['bill_from_name'];
  $bill_to_code = $_POST['bill_to_code'];
  $bill_to_destination_name = $_POST['bill_to_destination_name'];
  $bill_model_no= $_POST['bill_model_no'];
  $bill_model_description= $_POST['bill_model_description'];
  $bill_freight_amt = $_POST['bill_freight_amt'];
  $bill_total_enroll = $_POST['bill_total_enroll'];
  $bill_total_amt = $_POST['bill_total_amt'];
  $shipment_date = $_POST['shipment_date'];
$bill_billing_rmk = $_POST['bill_billing_rmk'];
$bill_billing_date = $_POST['bill_billing_date'];
$bill_penalty = $_POST['bill_penalty'];
$bill_p_l_amt = $_POST['bill_p_l_amt'];

  $status_db = "Completed";

  // Update the new columns in the cr_allotment table for the given ID
  $updateQuery = "UPDATE cr_allotment SET
                bill_company_code = '$bill_company_code',
                bill_financial_year = '$bill_financial_year',
                bill_invoice_no = '$bill_invoice_no',
                bill_chassis_no = '$bill_chassis_no',
                bill_vendor_code = '$bill_vendor_code',
                bill_bill_no = '$bill_bill_no',
                bill_gr_no = '$bill_gr_no',
                bill_gr_date = '$bill_gr_date',
                bill_from_code = '$bill_from_code',
                bill_from_name = '$bill_from_name',
                bill_to_code = '$bill_to_code',
                bill_to_destination_name = '$bill_to_destination_name',
                bill_model_no = '$bill_model_no',
                bill_model_description = '$bill_model_description',
                bill_freight_amt = '$bill_freight_amt',
                bill_total_enroll = '$bill_total_enroll',
                bill_total_amt = '$bill_total_amt',
                shipment_date = '$shipment_date',
  bill_billing_rmk = '$bill_billing_rmk',
   bill_billing_date = '$bill_billing_date',
    bill_penalty = '$bill_penalty',
     bill_p_l_amt = '$bill_p_l_amt',
                bill_updated_by = '$myid',
                bill_updated_date_time = '$date',
                status='$status_db'
                WHERE id = '$id'";


// echo $updateQuery;
// exit;
  $status_display = 'Completed';


  // Execute the update query and check for success
  if (mysqli_query($conn, $updateQuery)) {
    echo json_encode(['statusCode' => 200, 'message' => 'Billing updated successfully.', 'status' => $status_display]);
  } else {
    echo json_encode(['statusCode' => 500, 'message' => 'Failed to update record.']);
  }
// Close the database connection
mysqli_close($conn);

?>


