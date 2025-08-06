<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");

$limit_per_page = 10;
$page = isset($_POST["page_no"]) ? intval($_POST["page_no"]) : 1;
$offset = ($page - 1) * $limit_per_page;



$search_query = isset($_POST['search_query']) ? $_POST['search_query'] : '';

// Modify SQL query to include search functionality
$sql = "SELECT user.id, user.user_name, user.phone, user.email, user.role
        FROM user
        WHERE user.is_deleted = 'N' ";

// Add search condition for name, email, or phone
if (!empty($search_query)) {
    $search_query = mysqli_real_escape_string($conn, $search_query); // Escape user input
    $sql .= " AND (user.user_name LIKE '%$search_query%' OR user.email LIKE '%$search_query%' OR user.phone LIKE '%$search_query%') ORDER BY id desc";
}

// Add pagination
$sql .= " LIMIT {$offset}, {$limit_per_page}";

$result = mysqli_query($conn, $sql) or die("Query Unsuccessful.");

$output = "";
if (mysqli_num_rows($result) > 0) {
  $output .= '<div class="table-responsive">
                <table class="table table-hover  table-sm mt-3">
                  <thead class="thead-dark">
                    <tr>
                      <th scope="col">Sl No.</th>
                      <th scope="col">User Name</th>
                      <th scope="col">Email</th>
                      <th scope="col">Mobile</th>
                      <th scope="col">Role</th>
                      <th scope="col">Reset Password</th>
                      <th scope="col">Edit</th>
                      <th scope="col">Delete</th>
                    </tr>
                  </thead>
                  <tbody>';
  $count = $offset + 1;
  while ($row = mysqli_fetch_assoc($result)) {
    $roleId = $row['role'];
    $roleName = "Unknown";

    // Fetch role name
    if ($roleId) {
      $roleSql = "SELECT rolename FROM role_master WHERE id=? AND is_deleted='N'";
      $stmt = $conn->prepare($roleSql);
      $stmt->bind_param("i", $roleId);
      $stmt->execute();
      $roleResult = $stmt->get_result();

      if ($roleResult->num_rows > 0) {
        $roleRow = $roleResult->fetch_assoc();
        $roleName = htmlspecialchars($roleRow['rolename']);
      }
      $stmt->close();
    } else {
      $roleName = 'Super Admin';
    }

    // Populate table rows with user details and actions
    $output .= "<tr>
                  <th scope='row'>{$count}</th>
                  <td>" . htmlspecialchars($row['user_name']) . "</td>
                  <td>" . htmlspecialchars($row['email']) . "</td>
                  <td>" . htmlspecialchars($row['phone']) . "</td>
                  <td>" . htmlspecialchars($roleName) . "</td>
                  <td><button type='button' class='btn btn-info btn-sm' id='reset_password' data-id='{$row['id']}'>Reset Password</button></td>
                  <td>
                      <button type='button' class='btn btn-success btn-sm' data-toggle='modal' data-target='#modal-update'
                              data-id='{$row['id']}'
                              data-name='" . htmlspecialchars($row['user_name']) . "'
                              data-email='" . htmlspecialchars($row['email']) . "'
                              data-phone='" . htmlspecialchars($row['phone']) . "'
                              data-role='" . htmlspecialchars($row['role']) . "'>
                          Edit
                      </button>
                  </td>
                  <td><button type='button' class='btn btn-danger btn-sm' id='delete' data-id='{$row['id']}'>Delete</button></td>
                 </tr>";
    $count++;
  }
  $output .= "</tbody></table></div>";

  // Pagination Logic
  $sql_total = "SELECT COUNT(*) AS total_records FROM user WHERE is_deleted = 'N'";

  // Apply the same search condition to pagination query
  if (!empty($search_query)) {
      $sql_total .= " AND (user.user_name LIKE '%$search_query%' OR user.email LIKE '%$search_query%' OR user.phone LIKE '%$search_query%')";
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
?>
