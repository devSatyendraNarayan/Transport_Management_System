<?php
session_start();
session_destroy();
$_SESSION['is_authenticated']=0;
echo '<script>window.location="index.php";</script>';
?>