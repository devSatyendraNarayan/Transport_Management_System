<?php
include("../inc/db_conn.php");

if (isset($_POST['state_id'])) {
    $state_id = $_POST['state_id'];

    $query = "SELECT id, city FROM city_master WHERE state = '$state_id' ORDER BY city";
    $result = mysqli_query($conn, $query);

    $output = '<option value="">-- Select City --</option>';
    while ($row = mysqli_fetch_assoc($result)) {
        $output .= '<option value="' . $row['id'] . '">' . $row['city'] . '</option>';
    }

    echo $output;
}

?>
