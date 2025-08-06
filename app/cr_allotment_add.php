<?php
session_start();
include("../inc/db_conn.php");

$myid = $_SESSION['userid'];
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');

// Get current month and year
$current_month = date('m');
$current_year_last_two = date('y');

// Retrieve form inputs
$client_id = $_POST['client'];
$branch_id = $_POST['branch'];
$ship_no = $_POST['ship_no'];
$dealer_name = $_POST['dealer_name'];
$dealer_location = $_POST['dealer_location'];
$delivery_point_id = $_POST['delivery_point'];
$chassis_no = $_POST['chassis_no'];
$invoice_no = $_POST['invoice_no'];
$invoice_date = $_POST['invoice_date'];
$engine_no = $_POST['engine_no'];
$model_id = $_POST['model'];
$lr_no = $_POST['lr_no'];
$allotment_date = $_POST['allotment_date'];

$clientQuery = "SELECT UPPER(name) AS name FROM client WHERE id='$client_id'";
$result1 = mysqli_query($conn, $clientQuery);
$row1 = mysqli_fetch_assoc($result1);
$client=$row1['name'];



// Get the last serial_no for the current month
$serialQuery = "SELECT MAX(serial_no) as serial_no FROM cr_allotment
WHERE MONTH(created_date_time) = $current_month
AND YEAR(created_date_time) = YEAR(CURDATE())
AND client_id='$client_id'";
$result = mysqli_query($conn, $serialQuery);
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $serial_no = $row['serial_no'] + 1; // Increment the serial_no
} else {
    $serial_no = 1; // Start from 1 for a new month
}



// Generate full_sl
$full_sl = "{$client}/{$current_month}{$current_year_last_two}/{$serial_no}";

// Set status as "Pending with FR generation"
$status_db = "Pending_with_FR_generation";

// Insert CR Allotment data into the database
$insertQuery = "INSERT INTO cr_allotment (client_id, branch_id, ship_no, dealer_name, dealer_location, delivery_point_id, chassis_no, invoice_no, invoice_date, engine_no, model_id, lr_no, allotment_date, serial_no, full_sl, status, created_by, created_date_time)
                VALUES ('$client_id', '$branch_id', '$ship_no', '$dealer_name', '$dealer_location', '$delivery_point_id', '$chassis_no', '$invoice_no', '$invoice_date', '$engine_no', '$model_id', '$lr_no', '$allotment_date', '$serial_no', '$full_sl', '$status_db', '$myid', '$date')";



// echo $insertQuery;
// exit;

$status_display="Pending with FR generation";

if (mysqli_query($conn, $insertQuery)) {
  // Send response with full_sl and status
  echo json_encode(['statusCode' => 200, 'message' => 'CR Allotment added successfully.', 'full_sl' => $full_sl, 'status' => $status_display]);
} else {
  echo json_encode(['statusCode' => 500, 'message' => 'Failed to add CR Allotment.']);
}

mysqli_close($conn);
?>
