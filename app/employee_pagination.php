<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");

$limit_per_page = 10;
$page = isset($_POST["page_no"]) ? $_POST["page_no"] : 1;
$offset = ($page - 1) * $limit_per_page;

$search_query = isset($_POST['search_query']) ? $_POST['search_query'] : '';

// Modify SQL query to include search functionality
$sql = "SELECT employee.id, employee.name, employee.DOJ,employee.personal_no, employee.contact_no, employee.aadhar_no, employee.email_id, employee.role, employee.status
        FROM employee
        WHERE employee.is_deleted = 'N'";

// Add search condition for name, email, or phone
if (!empty($search_query)) {
  $search_query = mysqli_real_escape_string($conn, $search_query); // Escape user input
  $sql .= " AND (employee.name LIKE '%$search_query%'
                   OR employee.email_id LIKE '%$search_query%'
                   OR employee.DOJ LIKE '%$search_query%'
                   OR employee.contact_no LIKE '%$search_query%'
                   OR employee.personal_no LIKE '%$search_query%'
                   OR employee.aadhar_no LIKE '%$search_query%'
                   OR employee.role LIKE '%$search_query%')";
}

$sql .= " ORDER BY employee.id DESC LIMIT {$offset}, {$limit_per_page}";

// Execute the query
$result = mysqli_query($conn, $sql) or die("Query Unsuccessful.");

$output = "";
if (mysqli_num_rows($result) > 0) {
  $output .= '<div class="table-responsive">
                <table class="table table-hover table-sm mt-3">
                  <thead class="thead-dark">
                    <tr>
                      <th scope="col">Sl No.</th>
                      <th scope="col">Name</th>
                      <th scope="col">DOJ</th>
                      <th scope="col">P no.</th>

                      <th scope="col">Contact</th>
                      <th scope="col">Aadhaar</th>
                      <th scope="col">Email</th>
                      <th scope="col">Role</th>
                      <th scope="col">Status</th>
                      <th scope="col">Edit</th>
                      <th scope="col">Delete</th>
                    </tr>
                  </thead>
                  <tbody>';
  $count = $offset + 1;

  // Populate table rows with employee details and actions
  while ($row = mysqli_fetch_assoc($result)) {
    // Fetch role name (if role references a separate role table)
    // For now, we're directly showing the role in the table
    $roleName = htmlspecialchars($row['role']);

    $output .= "<tr>
                      <th scope='row'>{$count}</th>
                      <td>" . htmlspecialchars($row['name']) . "</td>
                      <td>" . htmlspecialchars($row['DOJ']) . "</td>
                      <td>" . htmlspecialchars($row['personal_no']) . "</td>

                      <td>" . htmlspecialchars($row['contact_no']) . "</td>
                      <td>" . htmlspecialchars($row['aadhar_no']) . "</td>
                      <td>" . htmlspecialchars($row['email_id']) . "</td>
                      <td>" . htmlspecialchars($roleName) . "</td>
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
                                  data-name='" . htmlspecialchars($row['name']) . "'
                                  data-doj='" . htmlspecialchars($row['DOJ']) . "'
                                  data-personal='" . htmlspecialchars($row['personal_no']) . "'
                                  data-phone='" . htmlspecialchars($row['contact_no']) . "'
                                  data-aadhar='" . htmlspecialchars($row['aadhar_no']) . "'
                                  data-email='" . htmlspecialchars($row['email_id']) . "'
                                  data-status='" . htmlspecialchars($row['status']) . "'
                                  data-role='" . htmlspecialchars($roleName) . "'>
                              Edit
                          </button>
                      </td>
                      <td><button type='button' class='btn btn-danger btn-sm' id='delete' data-id='{$row['id']}'>Delete</button></td>
                    </tr>


                    ";


    $count++;
  }

  $output .= "</tbody></table></div> <!-- Closing table wrapper -->

<script>
$(document).ready(function() {
    $('.dropdown-item').click(function(event) {
        event.preventDefault(); // Prevent default anchor click behavior

        // Get the selected status and the Table ID from the dropdown-item
        var newStatus = $(this).data('status'); // Status the user clicked (new status)
        var TableId = $(this).data('id');    // Employee ID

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
            text: 'Do you want to change the status from ' + newStatus + '?',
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
                        table: 'employee', // Specify the table name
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
  $sql_total = "SELECT COUNT(*) AS total_records FROM employee WHERE is_deleted = 'N'";

  // Apply the same search condition to the pagination query
  if (!empty($search_query)) {
    $sql_total .= " AND (employee.name LIKE '%$search_query%'
                          OR employee.email_id LIKE '%$search_query%'
                   OR employee.DOJ LIKE '%$search_query%'
                   OR employee.contact_no LIKE '%$search_query%'
                   OR employee.personal_no LIKE '%$search_query%'
                   OR employee.aadhar_no LIKE '%$search_query%'
                   OR employee.role LIKE '%$search_query%')";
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
