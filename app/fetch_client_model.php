<?php
session_start();
include("../inc/db_conn.php");

if (isset($_POST['client_id']) && isset($_POST['model_id'])) {
    $client_id = mysqli_real_escape_string($conn, $_POST['client_id']);
    $model_id = mysqli_real_escape_string($conn, $_POST['model_id']);

    // Fetch the client name
    $client_sql = "SELECT name FROM client WHERE id = '$client_id' AND is_deleted = 'N';";
    $client_result = mysqli_query($conn, $client_sql);
    $client_row = mysqli_fetch_assoc($client_result);
    $clientName = $client_row['name'];

    // Fetch the model code
    $model_sql = "SELECT model_code FROM model WHERE id = '$model_id' AND is_deleted = 'N';";
    $model_result = mysqli_query($conn, $model_sql);
    $model_row = mysqli_fetch_assoc($model_result);
    $modelCode = $model_row['model_code'];

    // Return JSON response
    echo json_encode(['clientName' => $clientName, 'modelCode' => $modelCode]);
}
?>
