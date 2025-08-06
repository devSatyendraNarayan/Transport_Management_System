<?php
include("../inc/db_conn.php");
$myid = $_SESSION['userid']; 
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
$date = date('Y-m-d H:i:s');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the data from the POST request
    $id = $_POST['id']; // Get the MD5 hash of the entry ID
    $pod_for_what = $_POST['pod_for_what'];
    $pod_how_much_amt = $_POST['pod_how_much_amt'];

    // Fetch the current values from the database based on ID
    $query = "SELECT pod_for_what, pod_how_much_amt FROM cr_allotment WHERE md5(cr_allotment.id) = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $id); // Bind the ID as a string since it's a hash
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) { // Check if a row was returned
        // Split the current values into arrays
        $current_forWhat = explode(',', $row['pod_for_what']);
        $current_howMuch = explode(',', $row['pod_how_much_amt']);

        // Remove the selected values from the arrays
        $updated_forWhat = array_diff($current_forWhat, [$pod_for_what]);
        $updated_howMuch = array_diff($current_howMuch, [$pod_how_much_amt]);

        // Convert the arrays back to strings
        $new_forWhat = implode(',', $updated_forWhat);
        $new_howMuch = implode(',', $updated_howMuch);

        // Update the database with the new values
        $update_query = "UPDATE cr_allotment SET pod_for_what = ?, pod_how_much_amt = ?, add_fr_updated_by = ?, add_fr_updated_date_time = ? WHERE md5(id) = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("sssss", $new_forWhat, $new_howMuch, $myid, $date, $id); // Bind parameters in the correct order
        $success = $stmt->execute();

        // Return a success response
        echo json_encode(['success' => $success]);
    } else {
        // Handle the case where the row is not found
        echo json_encode(['success' => false, 'message' => 'Record not found']);
    }
} else {
    // Handle invalid request methods
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
