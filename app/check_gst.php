<?php
include("../inc/db_conn.php");

if (isset($_POST['gst_no'])) {
    $gst_no = $_POST['gst_no'];

    // Prepare and execute the query safely
    $query = "SELECT id, GST_number FROM client WHERE GST_number = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $gst_no); // "s" specifies the type as string
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if GST number exists
    if ($result->num_rows > 0) {
        echo 'exists'; // GST number exists
    } else {
        echo 'available'; // GST number does not exist
    }

    // Close statement
    $stmt->close();
}
?>
