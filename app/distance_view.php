<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php"); // This initializes $conn

// Check if $conn is initialized
if (!$conn) {
  die("Database connection failed.");
}

// Read DataTables parameters
$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 0;
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;

// Capture the search value from DataTables
$searchValue = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';

// Total records query (without filtering)
$total_records_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM distance WHERE is_deleted = 'N'");
if (!$total_records_query) {
  error_log("Total records query failed: " . mysqli_error($conn));
  die("Total records query failed: " . mysqli_error($conn));
}
$total_records = mysqli_fetch_assoc($total_records_query)['total'];

// Build the query to fetch data for the current page with search functionality
$query = "SELECT *
FROM distance
WHERE is_deleted = 'N'
ORDER BY id DESC";

// If there's a search value, add it to the WHERE clause
if (!empty($searchValue)) {
  $query .= " AND (from_point LIKE '%$searchValue%' OR to_point LIKE '%$searchValue%' OR distance LIKE '%$searchValue%' OR status LIKE '%$searchValue%')";
}

// Add LIMIT clause for pagination
$query .= " LIMIT $start, $length"; // Fetch records based on pagination

// Execute the query
$result = mysqli_query($conn, $query);
if (!$result) {
  error_log("Data query failed: " . mysqli_error($conn));
  die("Data query failed: " . mysqli_error($conn));
}

// Prepare the data for the response
$data = [];
$index = $start + 1;
while ($row = mysqli_fetch_assoc($result)) {
  $row['DT_RowIndex'] = $index++;
  $data[] = $row; // Add the row to the data array
}

// Total records after filtering (for the search)
$recordsFiltered = $total_records; // Initial filtered records count
if (!empty($searchValue)) {
  // Recount total records based on search
  $searchCountQuery = "SELECT COUNT(*) AS total FROM distance WHERE is_deleted = 'N' AND (from_point LIKE '%$searchValue%' OR to_point LIKE '%$searchValue%' OR distance LIKE '%$searchValue%' OR status LIKE '%$searchValue%')";
  $searchCountResult = mysqli_query($conn, $searchCountQuery);
  if ($searchCountResult) {
    $recordsFiltered = mysqli_fetch_assoc($searchCountResult)['total'];
  } else {
    error_log("Search count query failed: " . mysqli_error($conn));
    die("Search count query failed: " . mysqli_error($conn));
  }
}

// Prepare the JSON response
$response = [
  "draw" => $draw,
  "recordsTotal" => $total_records, // Total records in the database
  "recordsFiltered" => $recordsFiltered, // Total records after filtering
  "data" => $data // Data for the current page
];

// Return the JSON response
header('Content-Type: application/json');
echo json_encode($response);

// Close the connection
mysqli_close($conn);
