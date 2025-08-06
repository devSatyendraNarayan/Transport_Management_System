<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");

$limit_per_page = 10;
$page = isset($_POST["page_no"]) ? intval($_POST["page_no"]) : 1;
$offset = ($page - 1) * $limit_per_page;

$search_query = isset($_POST['search_query']) ? mysqli_real_escape_string($conn, $_POST['search_query']) : '';

// Base SQL query for fetching state tax data
$sql = "SELECT state_tax.id, state_tax.state_id, state_tax.toll, state_tax.tax_amt,
               state_master.state as state_name
        FROM state_tax
        INNER JOIN state_master ON state_tax.state_id = state_master.id
        WHERE state_tax.is_deleted = 'N'";

// Add search condition to include all relevant fields
if (!empty($search_query)) {
    $sql .= " AND (
                    state_master.state LIKE '%$search_query%'
                    OR state_tax.toll LIKE '%$search_query%'
                    OR state_tax.tax_amt LIKE '%$search_query%'
               )";
}

// Add ordering by state_tax.id in descending order to display the latest data first
$sql .= " ORDER BY state_tax.id DESC LIMIT {$offset}, {$limit_per_page}";

// Execute the query
$result = mysqli_query($conn, $sql) or die("Query Unsuccessful.");

$output = "";
if (mysqli_num_rows($result) > 0) {
    $output .= '<div class="table-responsive">
                <table class="table table-hover table-sm mt-3">
                <thead class="thead-dark">
                <tr>
                    <th scope="col">Sl No.</th>
                    <th scope="col">State Name</th>
                    <th scope="col">Toll</th>
                    <th scope="col">Tax Amount</th>
                    <th scope="col">Edit</th>
                    <th scope="col">Delete</th>
                </tr>
            </thead>
            <tbody>';
    $count = $offset + 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $output .= "<tr>
            <th scope='row'>{$count}</th>
            <td>" . htmlspecialchars($row['state_name']) . "</td>
            <td>" . htmlspecialchars($row['toll']) . "</td>
            <td>" . htmlspecialchars($row['tax_amt']) . "</td>
            <td>
            <button type='button' class='btn btn-success btn-sm' data-toggle='modal' data-target='#modal-update'
            data-id='{$row['id']}'
                        data-state_id='" . htmlspecialchars($row['state_id']) . "'
                        data-toll='" . htmlspecialchars($row['toll']) . "'
                        data-tax_amt='" . htmlspecialchars($row['tax_amt']) . "'
                    >Edit
                </button>
            </td>
            <td><button type='button' class='btn btn-danger btn-sm' id='delete' data-id='{$row['id']}'>Delete</button></td>
        </tr>";
        $count++;
    }
    $output .= "</tbody></table></div>";

    // Pagination Logic
    $sql_total = "SELECT COUNT(*) AS total_records FROM state_tax
        INNER JOIN state_master ON state_tax.state_id = state_master.id
        WHERE state_tax.is_deleted = 'N' ";

    // Add search condition to the total records count query
    if (!empty($search_query)) {
        $sql_total .= " AND (
                    state_master.state LIKE '%$search_query%'
                    OR state_tax.toll LIKE '%$search_query%'
                    OR state_tax.tax_amt LIKE '%$search_query%'
               )";
    }

    $records = mysqli_query($conn, $sql_total) or die("Query Unsuccessful.");
    $total_record = mysqli_fetch_assoc($records)['total_records'];
    $total_pages = ceil($total_record / $limit_per_page);

    // Showing range of entries
    $start_entry = $offset + 1;
    $end_entry = min($offset + $limit_per_page, $total_record);
    $output .= "<div class='row'>
                <div class='col-sm-12 col-md-5'>
                  <div class='dataTables_info'>Showing {$start_entry} to {$end_entry} of {$total_record} entries</div>
                </div>
              </div>";

    // Previous and Next buttons
    $output .= '<nav id="pagination" aria-label="Page navigation example">
                <ul class="pagination justify-content-center">';

    // Previous button (disabled if on the first page)
    $prev_class = ($page <= 1) ? "disabled" : "";
    $prev_page = max(1, $page - 1);
    $output .= "<li class='page-item {$prev_class}'><a class='page-link' href='#' id='{$prev_page}'>Previous</a></li>";

    // Numbered page links
    for ($i = 1; $i <= $total_pages; $i++) {
        $class_name = ($i == $page) ? "active" : "";
        $output .= "<li class='page-item {$class_name}'><a class='page-link' id='{$i}' href='#'>{$i}</a></li>";
    }

    // Next button (disabled if on the last page)
    $next_class = ($page >= $total_pages) ? "disabled" : "";
    $next_page = min($total_pages, $page + 1);
    $output .= "<li class='page-item {$next_class}'><a class='page-link' href='#' id='{$next_page}'>Next</a></li>";

    $output .= '</ul></nav>';

    echo $output;
} else {
    echo "<div class='alert alert-danger' role='alert'><h2>No Record Found.</h2></div>";
}

mysqli_close($conn);
?>
