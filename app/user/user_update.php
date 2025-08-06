<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php"); 
$myid=$_SESSION['userid'];
$userType=$_SESSION['userType'];
date_default_timezone_set("Asia/Kolkata");   //India time (GMT+5:30)
$date = date('Y-m-d H:i:s');	
	$id=$_POST['id'];
	$user_name=$_POST['user_name'];
	$email=$_POST['email'];	
	$phone=$_POST['phone'];
	$role=$_POST['role'];
	$department=$_POST['department'];
	$type_of_user=$_POST['type_of_user'];
	$unit = $_POST['unit'];
	if ($role == '1' || $role == '2' || $role == '3') {
		$a = ",unit_id='$unit'";
	}else {
		$a = ",unit_id='0'";
		
	}
	 if($user_name !='' && $email !='' && $phone!='' && $role!=''){
$sql = "UPDATE [user] SET user_name='$user_name',email='$email',phone='$phone',role='$role',
	 updated_by='$myid',updated_date_time='$date',unit_id='$unit' WHERE id='$id'";

	if (sqlsrv_query($conn, $sql)) {
		echo json_encode(array("statusCode"=>200));
	} 
	else {
		echo json_encode(array("statusCode"=>201));
	 }
	 }elseif($user_name == '' || $email == '' || $phone == '' || $role =='') {
		echo json_encode(array("statusCode"=>202));
	 }
	mysqli_close($conn);
?>