<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");
$myid=$_SESSION['userid'];
$userType=$_SESSION['userType'];
date_default_timezone_set("Asia/Kolkata");   //India time (GMT+5:30)
$date = date('Y-m-d H:i:s');
	$id=$_POST['id'];
  $name=$_POST['name'];
	$doj=$_POST['doj'];
	$personal=$_POST['personal'];

  $phone=$_POST['phone'];
  $aadhar=$_POST['aadhar'];
	$email=$_POST['email'];
	$role=$_POST['role'];


	$sql = "UPDATE `employee` SET `name`='$name',`DOJ`='$doj',`personal_no`='$personal',`contact_no`='$phone',`aadhar_no`='$aadhar',`email_id`='$email' ,`role`='$role',
	 updated_by='$myid',updated_date_time='$date' WHERE `id`='$id'";



	if (mysqli_query($conn, $sql)) {
		echo json_encode(array("statusCode"=>200));
	}
	else {
		echo json_encode(array("statusCode"=>201));
	}
	mysqli_close($conn);
?>
