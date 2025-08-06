<?php
session_start();
include("inc/db_conn.php");

if (isset($_POST['B1'])) {
    if ($_POST["vercode"] != $_SESSION["vercode"] or $_SESSION["vercode"] == '') {
        echo "<script>alert('Incorrect Verification Code!!!');</script>";
    } else {
        $user = $_POST['personal_no'];
        $pass = $_POST['password'];
        $password =  md5($pass);

        $qw   = mysqli_query($conn, "select * from employee where personal_no='$user' and password = '$pass' AND is_deleted='N' AND status='Active'");

        if (mysqli_num_rows($qw) > 0) {
            $data = mysqli_fetch_assoc($qw);
            $_SESSION['userid']  = $data['id'];
            $_SESSION['uname']  = $data['name'];
            $_SESSION['role']    = $data['role'];
            $_SESSION['personal'] = $data['personal_no'];
            $_SESSION['is_authenticated'] = 1;
            $_SESSION['password'] = $data['password'];
            $_SESSION['change_password'] = $data['force_pwd'];
            $_SESSION['userType'] = @$data['type_of_user'];


            $allowed_file[] = "dashboard.php";
            $allowed_file[] = "change-password.php";
            $_SESSION['allowed_file'] = $allowed_file;

            echo '<script>window.location="app/dashboard.php";</script>';
        } else {
            $_SESSION['is_authenticated'] = 0;
            echo '<script>alert("Invalid Login Credentials"); window.location="index.php";</script>';
        }
    }
}
include "app/email_message_send.php";

if (isset($_POST['B2'])) {
    if ($_POST["vercode"] != $_SESSION["vercode"] or $_SESSION["vercode"] == '') {
        echo "<script> Swal.fire('Error!', 'Incorrect Verification Code!!!', 'error'); </script>";
    } else {
        $user = $_POST['personal_no'];
        $pwd = rand(1000, 9999);
        $hashedPwd = md5($pwd);
        // $sql = mysqli_query($conn, "UPDATE  `employee` SET `password`='$pwd',force_pwd='Y' WHERE name='$user'");
        $sql = mysqli_query($conn, "UPDATE `employee` SET `password`='$hashedPwd', `force_pwd`='Y' WHERE `personal_no`='$user'");
        if ($sql) {
            // Fetch user details for sending email
            $userList = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM employee WHERE personal_no='$user'"));
            $email = $userList['email_id'];
            $mobile = $userList['contact_no'];
            $name = $userList['name'];


            if (email_sms($email, $mobile, $name, $pwd)) {
                echo "<script> Swal.fire('Success!', 'Password has been sent to the Registered Email ID.', 'success'); </script>";
            } else {
                echo "<script> Swal.fire('Error!', 'Failed to send email. Please try again.', 'error'); </script>";
            }
        } else {
            echo "<script> Swal.fire('Error!', 'Failed to update password. Please try again.', 'error'); </script>";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<!-- BEGIN: Head -->

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="GGR TRANSPORT">
    <meta name="keywords" content="GGR TRANSPORT">
    <meta name="author" content="Anmoul Infomatics Pvt. Ltd.">
    <title>GGR TRANSPORT | Login</title>
    <link rel="shortcut icon" href="dist/images/favicon.png" type="image/x-icon">
    <link rel="icon" href="dist/images/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="dist/css/app.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background-image: url('https://wallpaperaccess.com/full/2316758.jpg');
            background-size: cover;
            background-position: center;
            height: 100vh;
        }
    </style>

</head>
<!-- END: Head -->
<!--
<body class="login"> -->
<!-- <div class="container sm:px-10">
        <div class="block xl:grid grid-cols-2 gap-4">

            <div class="hidden xl:flex flex-col min-h-screen">
                <a href="" class="-intro-x flex items-center pt-5">
                </a>
                <div class="my-auto">

                </div>
            </div>

            <div class="h-screen xl:h-auto flex py-5 xl:py-0 my-10 xl:my-0">
                <div class="my-auto mx-auto xl:ml-20 bg-white xl:bg-transparent px-5 sm:px-8 py-8 xl:p-0 rounded-md shadow-md xl:shadow-none w-full sm:w-3/4 lg:w-2/4 xl:w-auto">
                    <h2 class="intro-x font-bold text-2xl xl:text-3xl text-center xl:text-left">
                        Login
                    </h2>
                    <form method="POST" action="index.php">
                        <div class="intro-x mt-8">
                            <input type="text" class="intro-x login__input input input--lg border border-gray-300 block" placeholder="Personal number " name="personal" autocomplete="off" required>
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

        </div>
    </div> -->

<body class="flex items-center justify-center h-screen bg-no-repeat bg-cover select-none">
    <div class="bg-white bg-opacity-70 backdrop-blur-sm p-8 rounded-lg shadow-lg w-full max-w-md">
        <!-- Title -->
        <h2 class="text-4xl font-bold text-center mb-6 text-gray-900">GGR TRANSPORT</h2>


        <form method="POST" action="index.php" autocomplete="off">
            <div class="mb-6">
                <label for="personal_no" class="block text-gray-700 text-lg font-semibold">Personal No</label>
                <input type="text" id="personal_no" name="personal_no"
                    class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter Personal number" autocomplete="off" required>
            </div>
            <div class="mb-6 relative">
                <label for="password" class="block text-gray-700 text-lg font-semibold">Password</label>
                <input type="password" id="password" name="password"
                    class="mt-2 w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter password" required>

            </div>
            <div class="mb-6 relative">
                <label for="captcha" class="block text-gray-700 text-lg font-semibold">Captcha</label>
                <img src="captcha.php" alt="Captcha"
                    class="absolute left-1 bottom-1 z-10 w-20 h-8 rounded-md shadow-md">
                <input type="number" id="captcha" name="vercode"
                    class="mt-2 w-full pl-24 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter Captcha" required>
            </div>
            <div class="flex items-center justify-between mb-6">
                <button name="B2" type="button" value="Forgot Password?"
                    class="text-blue-700 hover:text-blue-900 transition-colors font-medium focus:outline-none focus:ring-0">
                    Forgot Password?
                </button>
            </div>
            <button type="submit" name="B1" value="Login"
                class="w-full bg-blue-500 text-white py-2 rounded-md font-semibold hover:bg-blue-600 transition-colors">
                Login
            </button>

        </form>
    </div>


    <script src="dist/js/app.js"></script>


</body>

</html>