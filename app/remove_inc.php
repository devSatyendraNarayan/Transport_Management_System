<?php
include("../inc/db_conn.php"); // Include the database connection file
$myid = $_SESSION['userid'];
date_default_timezone_set("Asia/Kolkata"); // Set the timezone to India time (GMT+5:30)
$date = date('Y-m-d H:i:s');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the data from the POST request
    $id = $_POST['id']; // Get the MD5 hash of the entry ID
    $pod_for_what = $_POST['pod_for_what']; // Correct variable names to match POST data
    $pod_how_much_amt = $_POST['pod_how_much_amt']; // Correct variable names to match POST data

    // Fetch the current values from the database based on the hashed ID
    $query = "SELECT driver_inc_remark, fr_driver_inc FROM cr_allotment WHERE md5(id) = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $id); // Bind the ID as a string since it's a hash
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) { // Check if a row was returned
        // Split the current values into arrays
        $current_forWhat = explode(',', $row['driver_inc_remark']);
        $current_howMuch = explode(',', $row['fr_driver_inc']);

        // Remove the selected values from the arrays
        $updated_forWhat = array_diff($current_forWhat, [$pod_for_what]);
        $updated_howMuch = array_diff($current_howMuch, [$pod_how_much_amt]);

        // Convert the arrays back to strings
        $new_forWhat = implode(',', $updated_forWhat);
        $new_howMuch = implode(',', $updated_howMuch);

        // Update the database with the new values
        $update_query = "UPDATE cr_allotment SET driver_inc_remark = ?, fr_driver_inc = ? WHERE md5(id) = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("sss", $new_forWhat, $new_howMuch, $id); // Correct parameter count and order
        $success = $stmt->execute();

        // Return a success response
        echo json_encode(['success' => $success]);
    } else {
        // Handle the case where the row is not found
        echo json_encode(['success' => false, 'message' => 'Record not found']);
    }
} else {
    // Handle invalid request methods
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
