<?php
session_start();
include("../inc/db_conn.php");
$myid = $_SESSION['userid']; // The user ID of the logged-in user

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $table = isset($_POST['table']) ? mysqli_real_escape_string($conn, $_POST['table']) : '';
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $status = isset($_POST['status']) ? mysqli_real_escape_string($conn, $_POST['status']) : '';

    if ($id > 0 && !empty($table) && ($status == 'Active' || $status == 'Inactive')) {
        // Prepare the SQL query
        $sql = "UPDATE {$table}
                SET status = '{$status}',
                    last_status_by = {$myid},
                    last_status_date_time = NOW()
                WHERE id = {$id} AND is_deleted = 'N'";

        // Execute the query
        if (mysqli_query($conn, $sql)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
?>
