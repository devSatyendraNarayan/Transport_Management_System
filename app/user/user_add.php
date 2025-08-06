<?php
session_start();

include("../inc/db_conn.php");
$myid = $_SESSION['userid'];
$userType=$_SESSION['userType'];
date_default_timezone_set("Asia/Kolkata");   //India time (GMT+5:30)
$date = date('Y-m-d H:i:s');
$user_name   = $_POST['user_name'];
$email       = $_POST['email'];
$phone      = $_POST['phone'];
$role      = $_POST['role'];
$unit = $_POST['unit'];
$pwd = rand(0000, 9999);

if($unit){
	$unit = $unit;
}else{
	$unit ='0';
}

/*$EXE   = sqlsrv_query($conn, "INSERT INTO user SET user_name = '$user_name' $a, email='$email',password='$pwd',role='$role',
          phone = '$phone', created_by='$myid',created_date_time='$date',unit_id='$unit'");*/
		 
		 
									
	$EXE =sqlsrv_query($conn,"Insert INTO [user] (user_name,email,password,role,phone,created_by,created_date_time,unit_id,updated_by,updated_date_time,deleted_by,deleted_date_time) 
                            VALUES ('$user_name','$email','$pwd','$role','$phone','$myid','$date','$unit','0','1970-01-01','0','1970-01-01')");
		
		  
if ($EXE) {

    //send email sms
    include "email_message_send.php";
    email_sms($email, $phone, $user_name, $pwd);
	echo json_encode(array("statusCode"=>200));
}
?>