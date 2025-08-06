<?php
session_start();
include("../inc/db_conn.php");

$myid = $_SESSION['userid'];
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');




$id = $_POST['id'];
$pod_received = $_POST['pod_received'];
$reach_date = $_POST['reach_date'];
$delivery_date = $_POST['delivery_date'];
$pod_date = $_POST['pod_date'];
$pod_remarks = $_POST['pod_remarks'];
$pod_damage_amt = $_POST['pod_damage_amt'];
$pod_for_what = $_POST['pod_for_what'];
$pod_how_much_amt = $_POST['pod_how_much_amt'];
$pod_del_on_time_delay = $_POST['pod_del_on_time_delay'];
$pod_no_of_days = $_POST['pod_no_of_days'];
$add_fr_total_amt = $_POST['add_fr_total_amt'];

$pod_accident = $_POST['pod_accident'];
$pod_acc_date = $_POST['pod_acc_date'];
$pod_acc_remarks = $_POST['pod_acc_remarks'];
$pod_acc_description = $_POST['pod_acc_description'];
$pod_acc_amount= $_POST['pod_acc_amount'];
$pod_acc_close = $_POST['pod_acc_close'];
$pod_acc_close_date = $_POST['pod_acc_close_date'];
$all_fr_total=$_POST['all_fr_total'];



// if($pod_received==="Y")
// {
//   $status_db = "Pending_with_Billing";
// }else{
//   $status_db = "Pending_with_Delivery_&_POD";
// }



if ($pod_received === 'Y') {
  if ($pod_accident === 'N') {
    $status_db = "Pending_with_Billing";
  } elseif ($pod_accident === 'Y') {
    if ($pod_acc_close === 'Y') {
      $status_db = "Pending_with_Billing";
    } else {
      $status_db = "Pending_due_to_accident";
    }
  }
} elseif ($pod_received === 'N') {
  if ($pod_accident === 'N') {
    $status_db = "Pending_with_Delivery_&_POD";
  } elseif ($pod_accident === 'Y') {
    if ($pod_acc_close === 'Y') {
      $status_db = "Pending_with_Delivery_&_POD";
    } else {
      $status_db = "Pending_due_to_accident";
    }
  }
}





$updateQuery = "UPDATE cr_allotment SET
                pod_received = '$pod_received',
                reach_date = '$reach_date',
                delivery_date = '$delivery_date',
                pod_date = '$pod_date',
                pod_remarks = '$pod_remarks',
                pod_damage_amt = '$pod_damage_amt',
                pod_for_what = '$pod_for_what',
                pod_how_much_amt = '$pod_how_much_amt',
                pod_del_on_time_delay = '$pod_del_on_time_delay',
                pod_no_of_days = '$pod_no_of_days',
                add_fr_total_amt='$add_fr_total_amt',

                pod_accident='$pod_accident',
                pod_acc_date='$pod_acc_date',
                pod_acc_remarks='$pod_acc_remarks',
                pod_acc_description='$pod_acc_description',
                pod_acc_amount='$pod_acc_amount',
                pod_acc_close='$pod_acc_close',
                pod_acc_close_date='$pod_acc_close_date',
                all_fr_total='$all_fr_total',
                status='$status_db',
                del_pod_updated_by = '$myid',
                del_pod_updated_date_time = '$date'
                WHERE id = '$id'";



// echo $updateQuery;
// exit;


if ($pod_received === 'Y') {
  if ($pod_accident === 'N') {
    $status_display = 'Pending with Billing';
  } elseif ($pod_accident === 'Y') {
    if ($pod_acc_close === 'Y') {
      $status_display = 'Pending with Billing';
    } else {
      $status_display = 'Pending Due to Accident';
    }
  }
} elseif ($pod_received === 'N') {
  if ($pod_accident === 'N') {
    $status_display = 'Pending with Delivery & POD';
  } elseif ($pod_accident === 'Y') {
    if ($pod_acc_close === 'Y') {
      $status_display = 'Pending with Delivery & POD';
    } else {
      $status_display = 'Pending Due to Accident';
    }
  }
}




// Execute the update query and check for success
if (mysqli_query($conn, $updateQuery)) {
  echo json_encode(['statusCode' => 200, 'message' => 'Delivery & POD updated successfully.', 'status' => $status_display]);
} else {
  echo json_encode(['statusCode' => 500, 'message' => 'Failed to update record.']);
}

mysqli_close($conn);
