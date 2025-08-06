<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");

$limit_per_page = 10;
$page = isset($_POST["page_no"]) ? $_POST["page_no"] : 1;
$offset = ($page - 1) * $limit_per_page;

$search_query = isset($_POST['search_query']) ? $_POST['search_query'] : '';

// Base SQL query for fetching rate data
$sql = "SELECT rate_chart.id, rate_chart.client_id, rate_chart.location_id, rate_chart.model_id, rate_chart.basic, rate_chart.enrollment,
               rate_chart.enrollment_toll, rate_chart.enrollment_tax, rate_chart.status, client.name AS client_name, distance.distance AS distance, model.model_code AS model_code,
               CONCAT(distance.from_point, ' - ', distance.to_point) AS delivery
        FROM rate_chart
        INNER JOIN client ON rate_chart.client_id = client.id
        INNER JOIN distance ON rate_chart.location_id = distance.id
        INNER JOIN model ON rate_chart.model_id = model.id
        WHERE rate_chart.is_deleted = 'N' AND client.is_deleted = 'N' AND distance.is_deleted = 'N' AND model.is_deleted = 'N'";

// Add search condition to include all relevant fields
if (!empty($search_query)) {
    $search_query = mysqli_real_escape_string($conn, $search_query); // Escape user input
    $sql .= " AND (
                    client.name LIKE '%$search_query%'
                    OR CONCAT(distance.from_point, ' - ', distance.to_point) LIKE '%$search_query%'
                    OR model.model_code LIKE '%$search_query%'
                    OR rate_chart.basic LIKE '%$search_query%'
                    OR rate_chart.enrollment LIKE '%$search_query%'
                    OR rate_chart.enrollment_toll LIKE '%$search_query%'
                    OR rate_chart.enrollment_tax LIKE '%$search_query%'
               )";
}

// Add ordering by rate_chart.id in descending order to display the latest data first
$sql .= " ORDER BY rate_chart.id DESC LIMIT {$offset}, {$limit_per_page}";

// Execute the query
$result = mysqli_query($conn, $sql) or die("Query Unsuccessful.");

$output = "";
if (mysqli_num_rows($result) > 0) {

    $output .= '<div class="table-responsive">
                <table class="table table-hover table-sm mt-3">
                <thead class="thead-dark">
                <tr>
                    <th scope="col">Sl No.</th>
                    <th scope="col">Client Name</th>
                    <th scope="col">Location</th>
                    <th scope="col">Model</th>
                    <th scope="col">Basic</th>
                    <th scope="col">Enroutement</th>
                    <th scope="col">Enroutement Toll</th>
                    <th scope="col">Enroutement Tax</th>
                    <th scope="col">Status</th>
                    <th scope="col">Edit</th>
                    <th scope="col">Delete</th>
                </tr>
            </thead>
            <tbody>';
    $count = $offset + 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $output .= "<tr>
            <th scope='row'>{$count}</th>
            <td>" . htmlspecialchars($row['client_name']) . "</td>
            <td>" . htmlspecialchars($row['delivery']) . "</td>
            <td>" . htmlspecialchars($row['model_code']) . "</td>
            <td>" . htmlspecialchars($row['basic']) . "</td>
            <td>" . htmlspecialchars($row['enrollment']) . "</td>
            <td>" . htmlspecialchars($row['enrollment_toll']) . "</td>
            <td>" . htmlspecialchars($row['enrollment_tax']) . "</td>
            <td>
            <div class='dropdown'>
                <button class='btn " . ($row['status'] == 'Active' ? 'btn-success' : 'btn-danger') . " dropdown-toggle' type='button' id='dropdownMenuButton{$row['id']}' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                    " . htmlspecialchars($row['status']) . "
                </button>
                <div class='dropdown-menu' aria-labelledby='dropdownMenuButton{$row['id']}'>
                    <a class='dropdown-item' href='#' data-status='Active' data-id='{$row['id']}' style='background-color: #28a745; color: white;'>
                        Active
                    </a>
                    <a class='dropdown-item' href='#' data-status='Inactive' data-id='{$row['id']}' style='background-color: #dc3545; color: white;'>
                        Inactive
                    </a>
                </div>
            </div>
        </td>
            <td>
                <button type='button' class='btn btn-success btn-sm' data-toggle='modal' data-target='#modal-update'
                        data-id='{$row['id']}'
                        data-client_id='" . htmlspecialchars($row['client_id']) . "'
                        data-location_id='" . htmlspecialchars($row['location_id']) . "'
                        data-model_id='" . htmlspecialchars($row['model_id']) . "'
                        data-basic='" . htmlspecialchars($row['basic']) . "'
                        data-enrollment='" . htmlspecialchars($row['enrollment']) . "'
                        data-enrollment_toll='" . htmlspecialchars($row['enrollment_toll']) . "'
                        data-enrollment_tax='" . htmlspecialchars($row['enrollment_tax']) . "'>
                    Edit
                </button>
            </td>
            <td><button type='button' class='btn btn-danger btn-sm' id='delete' data-id='{$row['id']}'>Delete</button></td>
        </tr>";
        $count++;
    }
    $output .= "</tbody></table></div> <!-- Closing table wrapper -->

    <script>
    $(document).ready(function() {
        $('.dropdown-item').click(function(event) {
            event.preventDefault(); // Prevent default anchor click behavior

            // Get the selected status and the Table ID from the dropdown-item
            var newStatus = $(this).data('status'); // Status the user clicked (new status)
            var TableId = $(this).data('id');    // Table ID

            // Get the current status from the button text
            var currentStatus = $('#dropdownMenuButton' + TableId).text().trim();

            // Check if the new status is the same as the current status
            if (currentStatus === newStatus) {
                Swal.fire({
                    icon: 'info',
                    title: 'No Change Needed',
                    text: 'You are already on ' + newStatus + ' status.',
                });
                return; // Exit if there's no status change
            }

            // SweetAlert2 confirmation dialog with proper status messaging
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to change the status from '+ newStatus + '?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, change it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with AJAX call to update the status
                    $.ajax({
                        url: 'update_status.php',
                        method: 'POST',
                        data: {
                            table: 'rate_chart', // Specify the table name
                            id: TableId,
                            status: newStatus // Send the new status to update
                        },
                        success: function(response) {
                            var res = JSON.parse(response); // Parse the JSON response
                            if (res.success) {
                                // Update the button and its class based on the new status
                                $('#dropdownMenuButton' + TableId)
                                    .removeClass('btn-success btn-danger')
                                    .addClass(newStatus === 'Active' ? 'btn-success' : 'btn-danger')
                                    .text(newStatus); // Set the new status in the button

                                // Show success message
                                Swal.fire(
                                    'Updated!',
                                    'The status has been changed to ' + newStatus + '.',
                                    'success'
                                );
                            } else {
                                console.error('Error updating status:', res.error);
                                Swal.fire(
                                    'Error!',
                                    'There was an issue updating the status.',
                                    'error'
                                );
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error updating status:', error);
                            Swal.fire(
                                'Error!',
                                'There was an issue updating the status.',
                                'error'
                            );
                        }
                    });
                }
            });
        });
    });
    </script>";
    // Pagination Logic
    $sql_total = "SELECT COUNT(*) AS total_records FROM rate_chart
                  INNER JOIN client ON rate_chart.client_id = client.id
                  INNER JOIN distance ON rate_chart.location_id = distance.id
                  INNER JOIN model ON rate_chart.model_id = model.id
                  WHERE rate_chart.is_deleted = 'N' AND client.is_deleted = 'N' AND distance.is_deleted = 'N' AND model.is_deleted = 'N'";

    // Add search condition to the total records count query
    if (!empty($search_query)) {
        $sql_total .= " AND (
                         client.name LIKE '%$search_query%'
                         OR distance.distance LIKE '%$search_query%'
                         OR model.model_code LIKE '%$search_query%'
                         OR rate_chart.basic LIKE '%$search_query%'
                         OR rate_chart.enrollment LIKE '%$search_query%'
                         OR rate_chart.enrollment_toll LIKE '%$search_query%'
                         OR rate_chart.enrollment_tax LIKE '%$search_query%'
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
?>
