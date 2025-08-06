<?php
error_reporting(0);
if((!isset($_SESSION['is_authenticated']))  && ($_SESSION['is_authenticated'] != 1))
{
    echo '<script>alert("You Logout,Please Login Again."); window.location="../index.php";</script>';
}
?>