<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");

$limit_per_page = 10;
$page = isset($_POST["page_no"]) ? (int)$_POST["page_no"] : 1;
$offset = ($page - 1) * $limit_per_page;

$search_query = isset($_POST['search_query']) ? $_POST['search_query'] : '';


// Modify SQL query to include search functionality
$sql = "SELECT client.id, client.name, client.phone, client.email, client.GST_number, client.state, client.city, client.address, client.vendor_code,client.status,
  state_master.state as state_name,city_master.city as city_name
        FROM client
        INNER JOIN state_master ON client.state = state_master.id
        INNER JOIN city_master ON client.city = city_master.id

        WHERE client.is_deleted = 'N'";

// Add search condition for all fields
if (!empty($search_query)) {
    $search_query = mysqli_real_escape_string($conn, $search_query); // Escape user input
    $sql .= " AND (client.name LIKE '%$search_query%'
                OR client.email LIKE '%$search_query%'
                OR client.phone LIKE '%$search_query%'
                OR client.GST_number LIKE '%$search_query%'
                OR state_master.state LIKE '%$search_query%'
                OR city_master.city LIKE '%$search_query%'
                OR client.address LIKE '%$search_query%'
                OR client.vendor_code LIKE '%$search_query%') ";
}



// Add ordering by user id in descending order to display the latest data first
$sql .= " ORDER BY client.id DESC LIMIT {$offset}, {$limit_per_page}";



// Add pagination

$result = mysqli_query($conn, $sql) or die("Query Unsuccessful.");


$output = "";
if (mysqli_num_rows($result) > 0) {
    $output .= '<div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm mt-3">
                        <thead class="thead-dark">
                            <tr>
                                <th scope="col">Sl No.</th>
                                <th scope="col">Client Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Mobile</th>
                                <th scope="col">GST Number</th>
                                <th scope="col">State</th>
                                <th scope="col">City</th>
                                <th scope="col">Address</th>
                                <th scope="col">Vendor Code</th>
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
                      <td>" . htmlspecialchars($row['name']) . "</td>
                      <td>" . htmlspecialchars($row['email']) . "</td>
                      <td>" . htmlspecialchars($row['phone']) . "</td>
                      <td>" . htmlspecialchars($row['GST_number']) . "</td>
                      <td>" . htmlspecialchars($row['state_name']) . "</td>
                      <td>" . htmlspecialchars($row['city_name']) . "</td>
                      <td>" . htmlspecialchars($row['address']) . "</td>
                      <td>" . htmlspecialchars($row['vendor_code']) . "</td>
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
                          <button type='button' class='btn btn-success btn-sm' data-toggle='modal' data-target='#modal_update'
                                  data-id='{$row['id']}'
                                  data-name='" . htmlspecialchars($row['name']) . "'
                                  data-email='" . htmlspecialchars($row['email']) . "'
                                  data-phone='" . htmlspecialchars($row['phone']) . "'
                                  data-gst_no='" . htmlspecialchars($row['GST_number']) . "'
                                  data-state_id='" . htmlspecialchars($row['state']) . "'
                                  data-city='" . htmlspecialchars($row['city']) . "'
                                  data-address='" . htmlspecialchars($row['address']) . "'
                                  data-vendor_code='" . htmlspecialchars($row['vendor_code']) . "'>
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
                            table: 'client', // Specify the table name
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
    $sql_total = "SELECT COUNT(*) AS total_records FROM client 
    INNER JOIN state_master ON client.state = state_master.id
    INNER JOIN city_master ON client.city = city_master.id
    WHERE client.is_deleted = 'N'";
    if (!empty($search_query)) {
        $sql_total .= " AND (client.name LIKE '%$search_query%'
              OR client.email LIKE '%$search_query%'
              OR client.phone LIKE '%$search_query%'
              OR client.GST_number LIKE '%$search_query%'
              OR state_master.state LIKE '%$search_query%'
              OR city_master.city LIKE '%$search_query%'
              OR client.address LIKE '%$search_query%'
              OR client.vendor_code LIKE '%$search_query%')";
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

    // Previous button (disabled if on first page)
    $prev_class = ($page <= 1) ? "disabled" : "";
    $prev_page = max(1, $page - 1);
    $output .= "<li class='page-item {$prev_class}'><a class='page-link' href='#' id='{$prev_page}'>Previous</a></li>";

    // Numbered page links
    for ($i = 1; $i <= $total_pages; $i++) {
        $class_name = ($i == $page) ? "active" : "";
        $output .= "<li class='page-item {$class_name}'><a class='page-link' id='{$i}' href='#'>{$i}</a></li>";
    }

    // Next button (disabled if on last page)
    $next_class = ($page >= $total_pages) ? "disabled" : "";
    $next_page = min($total_pages, $page + 1);
    $output .= "<li class='page-item {$next_class}'><a class='page-link' href='#' id='{$next_page}'>Next</a></li>";

    $output .= '</ul></nav>';

    echo $output;
} else {
    echo "<div class='alert alert-danger' role='alert'><h2>No Record Found.</h2></div>";
}
