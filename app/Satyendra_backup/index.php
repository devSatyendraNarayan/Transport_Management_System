<?php
session_start();
include("inc/db_conn.php");

if($_POST['B1']){
    if ($_POST["vercode"] != $_SESSION["vercode"] OR $_SESSION["vercode"]=='')  {
        echo "<script>alert('Incorrect Verification Code!!!');</script>" ;
    }
	else{
        $user = $_POST['username'];
        $pass = $_POST['password'];
        $fin_year = $_POST['fyear'];
        $password =  md5($pass);

        $qw   = mysqli_query($conn,"select * from user where user_name='$user' and password = '$pass' AND is_deleted='N'");

        if(mysqli_num_rows($qw) > 0)
        {
            $data = mysqli_fetch_assoc($qw);
            $_SESSION['userid']  = $data['id'];
            $_SESSION['role']    = $data['role'];
            $_SESSION['username'] = $data['user_name'];
            $_SESSION['is_authenticated']= 1;
            $_SESSION['active_fin_year']=  $fin_year;
            $_SESSION['password']=$data['password'];
            $_SESSION['change_password']=$data['force_pwd'];
            $_SESSION['userType']=@$data['type_of_user'];
            $_SESSION['job_caregory_check']='7';                   //electrical or Civil
            // $role1 = $_SESSION['role'];
            // $getrole = "SELECT * FROM role_master WHERE id='$role1'";
            // $run   =  mysqli_query($conn,$getrole);
            // $role  = mysqli_fetch_assoc($run);
            // $roleid  = $role['id'];
            // $_SESSION['role']    = $role['rolename'];
            // $allowed_file=array();
            // $getaccess = mysqli_query($conn,"SELECT permission_master.file_name FROM role_permission INNER JOIN permission_master ON role_permission.permission_master_id = permission_master.id WHERE role_master_id='$roleid'");
            // while($row =  mysqli_fetch_assoc($getaccess)){
            //     $allowed_file[]=$row['file_name'];

            // }
            $allowed_file[]="dashboard.php";
            $allowed_file[]="change-password.php";
            $_SESSION['allowed_file']=$allowed_file;
        echo '<script>window.location="app/dashboard.php";</script>';
        }
        else
        {
            $_SESSION['is_authenticated']=0;
            echo '<script>alert("Invalid Login Credentials"); window.location="index.php";</script>';
        }
    }
}

if($_POST['B2']){
    if ($_POST["vercode"] != $_SESSION["vercode"] OR $_SESSION["vercode"]=='')  {
        echo "<script>alert('Incorrect Verification Code!!!');</script>" ;
    }
	else{
        $user = $_POST['username'];
        $pwd=rand(0000,9999);
        $sql = mysqli_query($conn,"UPDATE  `user` SET `password`='$pwd',force_pwd='Y' WHERE user_name='$user'");
        $id=mysqli_insert_id($conn);
        $userList= mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM user WHERE user_name='$user'"));
        $email=$userList['email'];
        $mobile=$userList['phone'];
        $name=$userList['user_name'];
        //send email sms
		include "app/email_message_send.php";
       // email_sms($email,$mobile,$name,$pwd);

        echo "<script>alert('Password has been sent to the Registered Email ID.');</script>" ;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<!-- BEGIN: Head -->
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="TSUISL Car Pool">
<meta name="keywords" content="TSUISL Car Pool">
<meta name="author" content="Anmoul Infomatics Pvt. Ltd.">
<title>GGR_TRANSPORT | Login</title>
<link rel="shortcut icon" href="dist/images/favicon.png" type="image/x-icon">
<link rel="icon" href="dist/images/favicon.png" type="image/x-icon">
<!-- BEGIN: CSS Assets-->
<link rel="stylesheet" href="dist/css/app.css" />
<!-- END: CSS Assets-->
</head>
    <!-- END: Head -->
    <body class="login">
        <div class="container sm:px-10">
            <div class="block xl:grid grid-cols-2 gap-4">
                <!-- BEGIN: Login Info -->
                <div class="hidden xl:flex flex-col min-h-screen">
                    <a href="" class="-intro-x flex items-center pt-5">
                    </a>
                    <div class="my-auto">
                        <!-- <img alt="" class="-intro-x w-1/1 -mt-16" src="dist/images/side1.png"> -->
                    </div>
                </div>
                <!-- END: Login Info -->
                <!-- BEGIN: Login Form -->
                <div class="h-screen xl:h-auto flex py-5 xl:py-0 my-10 xl:my-0">
                    <div class="my-auto mx-auto xl:ml-20 bg-white xl:bg-transparent px-5 sm:px-8 py-8 xl:p-0 rounded-md shadow-md xl:shadow-none w-full sm:w-3/4 lg:w-2/4 xl:w-auto">
                        <h2 class="intro-x font-bold text-2xl xl:text-3xl text-center xl:text-left">
                        Login
                        </h2>
					<form method="POST" action="index.php">
                        <div class="intro-x mt-8">
                            <input type="text" class="intro-x login__input input input--lg border border-gray-300 block" placeholder="User Name" name="username" autocomplete="off" required>
                            <input type="password" class="intro-x login__input input input--lg border border-gray-300 block mt-4" placeholder="Password" name="password">

                            <img src="captcha.php" style="display:block;position: absolute;z-index: 9999999;margin-left: 10px;margin-top: 22px;"><input type="text" name="vercode" class="intro-x login__input input input--lg border border-gray-300 block mt-4" placeholder="Enter Verfication Code" required="required" autocomplete="off" style="text-align: right;">
                        </div>
                        <div class="intro-x flex text-gray-700 dark:text-gray-600 text-xs sm:text-sm mt-4">
                        </div>
                        <div class="intro-x mt-5 xl:mt-8 text-center xl:text-left">
                            <input class="button button--lg w-full xl:w-32 text-white bg-theme-1 xl:mr-3" type="Submit" name="B1" value="Login">
                            <input class="button button--lg w-full xl:w-40 text-gray-700 border border-gray-300 dark:border-dark-5 dark:text-gray-300 mt-3 xl:mt-0" name="B2" type="submit" value="Forgot Password?">

                        </div>
                    </form>
                    </div>
                </div>
                <!-- END: Login Form -->
            </div>
        </div>
        <!-- BEGIN: JS Assets-->
        <script src="dist/js/app.js"></script>
        <!-- END: JS Assets-->
    </body>
</html>