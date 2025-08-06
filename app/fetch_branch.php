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


    // Return as JSON to allow easy frontend handling
    $output = [
        'branches' => $branchOptions,

    ];

    echo json_encode($output);
}
?>
