<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");
$myid = $_SESSION['userid'];
$userType = $_SESSION['userType'];
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');

// Get POST data from AJAX
$from = $_POST['from'];
$to = $_POST['to'];
$client_id = $_POST['client_id'];
$model_id = $_POST['model_id'];

// Prepare and execute the query to get the count of allotted vehicles based on filter criteria
// $query = "SELECT COUNT(*) AS total, client_id, model_id FROM cr_allotment
//           WHERE status = 'Pending_with_FR_generation'
//           AND client_id = '$client_id'
//           OR model_id = '$model_id'
//           AND created_by BETWEEN '$from' AND '$to'";

$query = "SELECT COUNT(*) AS total, client_id, model_id FROM cr_allotment
          WHERE (
              (status = 'Pending_with_FR_generation' AND client_id = '$client_id')
              OR (model_id = '$model_id')
              OR (created_by BETWEEN '$from' AND '$to')
              OR (created_by = '$from')
              OR (created_by = '$to')
          )";


// Perform the query
$result = mysqli_query($conn, $query);

if ($result) {
    $row = mysqli_fetch_assoc($result);

    // Create a response array
    $response = array(
        'total' => (int)$row['total'], // Ensure total is an integer
        'client_id' => $row['client_id'],
        'model_id' => $row['model_id']
    );

    // Return the response as JSON
    echo json_encode($response);
} else {
    // Return an error response as JSON
    echo json_encode(array('total' => 0, 'client_id' => null, 'model_id' => null));
}
?>
