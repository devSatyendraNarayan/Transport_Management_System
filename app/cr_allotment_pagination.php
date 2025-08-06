<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");

// Pagination setup
$limit_per_page = 10;
$page = isset($_POST["page_no"]) ? (int)$_POST["page_no"] : 1;
$offset = ($page - 1) * $limit_per_page;

// Status and search query handling
$status = isset($_POST['status']) ? $_POST['status'] : md5('all');
$search_query = isset($_POST['search_query']) ? $_POST['search_query'] : '';

// Base SQL query for fetching data
$sql = "SELECT
            cr_allotment.id,
            cr_allotment.client_id,
            cr_allotment.branch_id,
            cr_allotment.ship_no,
            cr_allotment.dealer_name,
            cr_allotment.dealer_location,
            cr_allotment.delivery_point_id,
            cr_allotment.chassis_no,
            cr_allotment.invoice_no,
            cr_allotment.invoice_date,
            cr_allotment.engine_no,
            cr_allotment.model_id,
            cr_allotment.lr_no,
            cr_allotment.allotment_date,
            cr_allotment.full_sl,
            cr_allotment.status,
            client.name AS client_name,
            branch.branch_name AS branch_name,
            model.model_code AS model_code,
            CONCAT(distance.from_point, ' - ', distance.to_point) AS delivery
        FROM cr_allotment
        INNER JOIN client ON cr_allotment.client_id = client.id
        INNER JOIN branch ON cr_allotment.branch_id = branch.id
        INNER JOIN model ON cr_allotment.model_id = model.id
        INNER JOIN distance ON cr_allotment.delivery_point_id = distance.id
        WHERE client.is_deleted = 'N'
        AND distance.is_deleted = 'N'
        AND model.is_deleted = 'N'";

// Filter by status
if ($status !== md5('all')) {
  $sql .= " AND md5(cr_allotment.status) = '$status'";
}

// Apply filters based on user input
if (!empty($_POST['from']) && !empty($_POST['to'])) {
  $from = mysqli_real_escape_string($conn, $_POST['from']);
  $to = mysqli_real_escape_string($conn, $_POST['to']);
  $sql .= " AND cr_allotment.created_by BETWEEN '$from' AND '$to'";
}

if (!empty($_POST['client_id'])) {
  $client_id = mysqli_real_escape_string($conn, $_POST['client_id']);
  $sql .= " AND cr_allotment.client_id = '$client_id'";
}

if (!empty($_POST['model_id'])) {
  $model_id = mysqli_real_escape_string($conn, $_POST['model_id']);
  $sql .= " AND cr_allotment.model_id = '$model_id'";
}

// Search functionality: only applied after filters
if (!empty($search_query)) {
  $search_query = mysqli_real_escape_string($conn, $search_query);
  $sql .= " AND (
        client.name LIKE '%$search_query%'
        OR model.model_code LIKE '%$search_query%'
        OR cr_allotment.full_sl LIKE '%$search_query%'
        OR branch.branch_name LIKE '%$search_query%'
        OR CONCAT(distance.from_point, ' - ', distance.to_point) LIKE '%$search_query%'
        OR cr_allotment.invoice_date LIKE '%$search_query%'
        OR cr_allotment.allotment_date LIKE '%$search_query%'
        OR cr_allotment.status LIKE '%$search_query%'
    )";
}

// Add pagination and ordering
$sql .= " ORDER BY cr_allotment.id DESC LIMIT {$offset}, {$limit_per_page}";

// Uncomment this line to debug the SQL query
// echo $sql; die();

// Execute the query
$result = mysqli_query($conn, $sql) or die("Query Unsuccessful.");

// Output variable for storing results
$output = "";

if (mysqli_num_rows($result) > 0) {
  $output .= '<div class="table-responsive">
                    <table class="table table-hover table-sm mt-3 table-bordered ">
                        <thead class="thead-dark">
                            <tr>
                                <th scope="col">Sl No.</th>
                                <th scope="col">Unique No.</th>
                                <th scope="col">Client</th>
                                <th scope="col">Branch</th>
                                <th scope="col">Delivery Point</th>
                                <th scope="col">Model</th>
                                <th scope="col">Invoice Date</th>
                                <th scope="col">Allotment Date</th>
                                <th scope="col">Status</th>

                            </tr>
                        </thead>
                        <tbody>';

  $count = $offset + 1;
  while ($row = mysqli_fetch_assoc($result)) {
    // Set status and class based on the allotment status
    $statusMapping = [
      'Pending_with_FR_generation' => ['Pending With FR Generation', 'warning'],
      'Pending_with_Dispatch' => ['Pending With Dispatch', 'success'],
      'Pending_with_Delivery_&_POD' => ['Pending With Delivery & POD', 'secondary'],
      'Pending_due_to_accident' => ['Pending Due to Accident', 'danger'],
      'Pending_with_Billing' => ['Pending With Billing', 'info'],
      'Completed' => ['Completed', 'success'],
    ];

    // Default status and class if not found
    $statusText = $row['status'];
    $cl = 'default';

    if (isset($statusMapping[$row['status']])) {
      [$statusText, $cl] = $statusMapping[$row['status']];
    }

    $output .= "<tr class='clickable-row' data-href='view_details.php?id=" . md5($row['id']) . "'>
    <th scope='row'>{$count}</th>
    <td>" . htmlspecialchars($row['full_sl']) . "</td>
    <td>" . htmlspecialchars($row['client_name']) . "</td>
    <td>" . htmlspecialchars($row['branch_name']) . "</td>
    <td>" . htmlspecialchars($row['delivery']) . "</td>
    <td>" . htmlspecialchars($row['model_code']) . "</td>
    <td>" . htmlspecialchars($row['invoice_date']) . "</td>
    <td>" . htmlspecialchars($row['allotment_date']) . "</td>
    <td><span class='badge badge-{$cl}'>{$statusText}</span></td>
</tr>";
    $count++;
  }

  $output .= "</tbody></table>

  <script>
    $(document).ready(function() {
        $('.clickable-row').on('click', function() {
            var url = $(this).data('href');
            window.open(url, '_blank');
        });

         $('.clickable-row').css('cursor', 'pointer');
    });
</script>
  </div>";

  // Base SQL query for total records count
  $sql_total = "SELECT COUNT(*) AS total_records FROM cr_allotment
                  INNER JOIN client ON cr_allotment.client_id = client.id
                  INNER JOIN model ON cr_allotment.model_id = model.id
                  INNER JOIN distance ON cr_allotment.delivery_point_id = distance.id
                  INNER JOIN branch ON cr_allotment.branch_id = branch.id
                  WHERE client.is_deleted = 'N'
                  AND distance.is_deleted = 'N'
                  AND model.is_deleted = 'N'";

  // Add the same filters and search conditions to the total records count query
  if ($status !== md5('all')) {
    $sql_total .= " AND md5(cr_allotment.status) = '$status'";
  }

  if (!empty($_POST['from']) && !empty($_POST['to'])) {
    $sql_total .= " AND cr_allotment.created_by BETWEEN '$from' AND '$to'";
  }

  if (!empty($_POST['client_id'])) {
    $sql_total .= " AND cr_allotment.client_id = '$client_id'";
  }

  if (!empty($_POST['model_id'])) {
    $sql_total .= " AND cr_allotment.model_id = '$model_id'";
  }

  // Only include search in total records count if a search query exists
  if (!empty($search_query)) {
    $sql_total .= " AND (
        client.name LIKE '%$search_query%'
        OR model.model_code LIKE '%$search_query%'
        OR cr_allotment.full_sl LIKE '%$search_query%'
        OR branch.branch_name LIKE '%$search_query%'
        OR CONCAT(distance.from_point, ' - ', distance.to_point) LIKE '%$search_query%'
        OR cr_allotment.invoice_no LIKE '%$search_query%'
        OR cr_allotment.status LIKE '%$search_query%'
    )";
  }

  // Uncomment this line to debug the total records SQL query
  // echo $sql_total; die();

  // Execute total records count query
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
