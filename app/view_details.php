<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");

// Page Metadata
$head1 = "employee";
$page = "view_details";
include("layouts/header.php");

// Fetch the ID from the URL
if (isset($_GET['id'])) {
  $id = $_GET['id'];

  // SQL query to fetch all details for the selected ID
  $sql = "
    SELECT
      cr_allotment.*,
      client.name AS client_name,
      client.id AS client_id_no,
      client.client_identity_no AS client_identity,
      client.vendor_code AS vendor_code,
      branch.branch_name AS branch_name,
      model.model_code AS model_code,
      model.model_description AS model_description,
      model.average AS average,
      distance.distance AS distance,
      CONCAT(distance.from_point, ' - ', distance.to_point) AS delivery
    FROM cr_allotment
    INNER JOIN client ON cr_allotment.client_id = client.id
    INNER JOIN branch ON cr_allotment.branch_id = branch.id
    INNER JOIN model ON cr_allotment.model_id = model.id
    INNER JOIN distance ON cr_allotment.delivery_point_id = distance.id
    WHERE md5(cr_allotment.id) = '$id'
  ";

  $result = mysqli_query($conn, $sql);

  // Check if any record found
  if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    // Fetch names of the employees associated with different stages of the allotment
    $emp_sql = "SELECT id, name FROM employee WHERE id = '{$row['created_by']}'";
    $emp_result = mysqli_query($conn, $emp_sql);
    $emp_row = mysqli_fetch_assoc($emp_result);

    $emp_sql1 = "SELECT id, name FROM employee WHERE id = '{$row['fr_updated_by']}'";
    $emp_result1 = mysqli_query($conn, $emp_sql1);
    $emp_row1 = mysqli_fetch_assoc($emp_result1);

    $emp_sql2 = "SELECT id, name FROM employee WHERE id = '{$row['dis_updated_by']}'";
    $emp_result2 = mysqli_query($conn, $emp_sql2);
    $emp_row2 = mysqli_fetch_assoc($emp_result2);

    $emp_sql3 = "SELECT id, name FROM employee WHERE id = '{$row['del_pod_updated_by']}'";
    $emp_result3 = mysqli_query($conn, $emp_sql3);
    $emp_row3 = mysqli_fetch_assoc($emp_result3);

    $emp_sql4 = "SELECT id, name FROM employee WHERE id = '{$row['bill_updated_by']}'";
    $emp_result4 = mysqli_query($conn, $emp_sql4);
    $emp_row4 = mysqli_fetch_assoc($emp_result4);
?>

    <!-- Content Wrapper -->
    <div class="content-wrapper">

      <!-- Modal Loader -->
      <div class="modal" id="modal-loader" style="z-index:1000000000">
        <div class="modal-dialog modal-sm modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-body">
              <img class="mx-auto d-block" src="dist/img/loader.gif" />
              <p class="text-center">Please Wait</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Content -->
      <div class="content mt-3">
        <div class="container-fluid">
          <div class="row">
            <div class="col-lg-12">
              <div class="card">
                <div class="card-body">
                  <!-- Display Allotment Details Based on Status -->
                  <div class="card-header p-3">


                    <?php
                    if ($row['status'] == 'Pending_with_FR_generation') {
                      $cl = 'warning';
                      $status = "Pending with FR Generation";
                    } else if ($row['status'] == 'Pending_with_Dispatch') {
                      $cl = 'info';
                      $status = "Pending with Dispatch";
                    } else if ($row['status'] == 'Pending_with_Delivery_&_POD') {
                      $cl = 'secondary';
                      $status = "Pending with Delivery & POD";
                    } else if ($row['status'] == 'Pending_due_to_accident') {
                      $cl = 'danger';
                      $status = "Pending Due To Accident";
                    } else if ($row['status'] == 'Pending_with_Billing') {
                      $cl = 'warning';
                      $status = "Pending with Billing";
                    } else if ($row['status'] == 'Completed') {
                      $cl = 'success';
                      $status = "Completed";
                    }
                    ?>
                    <button class="btn btn-primary btn-block text-left collapsed" data-toggle="collapse" data-target="#AllotcollapseDetails" aria-expanded="false" aria-controls="collapseDetails">
                      <h5 class="mb-0 d-flex flex-row align-items-center justify-content-between">
                        <!-- Unique Number -->
                        <span class="mr-2 font-weight-bold">Unique No: <?php echo htmlspecialchars($row['full_sl']); ?></span>
                        <div class="d-flex align-items-center">

                          <!-- Status Badge -->
                          <span class="badge badge-<?php echo $cl; ?> mr-2">
                            <?php echo $status; ?>
                          </span>

                          <!-- Print Button -->
                          <span class="btn btn-sm btn-outline-light" onclick="handlePrint()" data-toggle="tooltip" data-placement="top" title="Print Page" aria-label="Print Page">
                            <i class="fa fa-print"></i>
                          </span>

                          <!-- Expand Button -->
                          <span class="btn btn-sm btn-outline-light ml-1" onclick="expandAll()" data-toggle="tooltip" data-placement="top" title="Expand All Sections" aria-label="Expand All Sections">
                            <i class="fa fa-plus-circle"></i>
                          </span>

                          <!-- Collapse Button -->
                          <span class="btn btn-sm btn-outline-light ml-1" onclick="collapseAll()" data-toggle="tooltip" data-placement="top" title="Collapse All Sections" aria-label="Collapse All Sections">
                            <i class="fa fa-minus-circle"></i>
                          </span>

                        </div>
                      </h5>
                    </button>




                    <script>
                      // Function to expand all sections and then print
                      function handlePrint() {
                        expandAll(); // Show all collapsible sections before printing
                        setTimeout(() => {
                          window.print(); // Print after the sections have expanded
                        }, 500); // Slight delay to ensure all sections are visible
                      }

                      // Function to expand all collapsible sections
                      function expandAll() {
                        $('.collapse').collapse('show');
                      }

                      // Function to collapse all sections
                      function collapseAll() {
                        $('.collapse').collapse('hide');
                      }

                      // Initialize Bootstrap tooltips
                      $(document).ready(function() {
                        $('[data-toggle="tooltip"]').tooltip();
                      });
                    </script>






                    <div id="AllotcollapseDetails" class="collapse">
                      <div class="card-body">
                        <!-- Form for Viewing Details -->
                        <form class="form-horizontal">
                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Client</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['client_name']); ?>" readonly>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Branch</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['branch_name']); ?>" readonly>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Ship No</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['ship_no']); ?>" readonly>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Dealer Name</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['dealer_name']); ?>" readonly>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Dealer Location / Point</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['dealer_location']); ?>" readonly>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Delivery Point</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['delivery']); ?>" readonly>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Chassis No</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['chassis_no']); ?>" readonly>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Invoice No / STN Number</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['invoice_no']); ?>" readonly>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Invoice Date / STN Date</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['invoice_date']); ?>" readonly>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Engine No</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['dealer_location']); ?>" readonly>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Model</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['model_code']); ?>" readonly>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">LR No</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['lr_no']); ?>" readonly>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Allotment Date</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['allotment_date']); ?>" readonly>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Created By</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" value="<?php echo htmlspecialchars($emp_row['name']); ?>" readonly>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Created Date & Time</label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['created_date_time']); ?>" readonly>
                            </div>
                          </div>
                        </form>
                      </div>
                    </div>

                    <?php
                    if ($row['status'] == 'Pending_with_FR_generation') {
                      $cl = 'warning';
                      $status = "Pending with FR Generation";
                      $button_color = 'warning';
                      include 'allot_fr_generation.php';
                    }
                    ?>

                    <!-- Pending with Dispatch Status -->
                    <?php
                    if ($row['fr_km'] != '' && $row['fr_average'] != '' && $row['status'] == 'Pending_with_Dispatch') {
                      $cl = 'warning';
                      $status = "Pending with Dispatch";
                      $button_color = 'primary';
                      include 'allot_dispatch.php';
                    }
                    ?>

                    <!-- Pending with Delivery & POD or Accident -->
                    <?php
                    if ($row['status'] == 'Pending_with_Delivery_&_POD' || $row['status'] == 'Pending_due_to_accident') {
                      $cl = ($row['status'] == 'Pending_with_Delivery_&_POD') ? 'secondary' : 'danger';
                      $status = ($row['status'] == 'Pending_with_Delivery_&_POD') ? "Pending with Delivery & POD" : "Pending due to Accident";
                      $button_color = 'primary';
                      include 'allot_del_pod.php';
                    }
                    ?>

                    <!-- Pending with Billing Status -->
                    <?php
                    if ($row['status'] == 'Pending_with_Billing') {
                      $cl = 'warning';
                      $status = "Pending with Billing";
                      $button_color = 'primary';
                      include 'allot_billing.php';
                    }
                    ?>

                    <!-- Completed Status -->
                    <?php
                    if ($row['status'] == 'Completed') {
                      $cl = 'success';
                      $status = "Completed";
                      $button_color = 'primary';
                      include 'allot_completed.php';
                    }
                    ?>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

<?php
  } else {
    // Display alert message if no record found
    echo "<div class='alert alert-danger'>No record found with ID: {$id}</div>";
  }
} else {
  // Display alert message for invalid ID
  echo "<div class='alert alert-danger'>Invalid ID</div>";
}

// Close the database connection
mysqli_close($conn);
include("layouts/footer.php");
?>