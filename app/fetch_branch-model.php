<?php
include("../inc/db_conn.php");

if (isset($_POST['client'])) {
    $client = $_POST['client'];

    // Fetch Branches
    $branchQuery = "SELECT id, branch_name FROM branch WHERE client_id = '$client' AND status='Active' AND is_deleted = 'N' ORDER BY branch_name";
    $branchResult = mysqli_query($conn, $branchQuery);

    $branchOptions = '<option value="">-- Select Branch --</option>';
    while ($row = mysqli_fetch_assoc($branchResult)) {
        $branchOptions .= '<option value="' . $row['id'] . '">' . $row['branch_name'] . '</option>';
    }

    // Fetch Models
    $modelQuery = "SELECT id, model_code FROM model WHERE client_id = '$client' AND status='Active' AND is_deleted = 'N' ORDER BY model_code";
    $modelResult = mysqli_query($conn, $modelQuery);

    $modelOptions = '<option value="">-- Select Model --</option>';
    while ($row = mysqli_fetch_assoc($modelResult)) {
        $modelOptions .= '<option value="' . $row['id'] . '">' . $row['model_code'] . '</option>';
    }

    // Return as JSON to allow easy frontend handling
    $output = [
        'branches' => $branchOptions,
        'models' => $modelOptions
    ];

    echo json_encode($output);
}
?>
