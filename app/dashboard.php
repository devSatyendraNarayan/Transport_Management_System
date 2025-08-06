<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");
// $head1 = "employee";
// $head == "dashboard";
$page = "dashboard";
include("layouts/header.php");

// Fetch Masters
 $emp_sql = "SELECT COUNT(*) AS emp_total FROM employee where is_deleted='N' AND status='Active'"; // Assuming 'employees' is your table name
 $emp_result = mysqli_query($conn, $emp_sql);
 $emp_row = mysqli_fetch_assoc($emp_result);

// $emp_sql1 = "SELECT COUNT(*) AS emp_total FROM role_master where is_deleted='N' AND status='Active'"; // Assuming 'employees' is your table name
// $emp_result1 = mysqli_query($conn, $emp_sql1);
// $emp_row1 = mysqli_fetch_assoc($emp_result1);

$emp_sql2 = "SELECT COUNT(*) AS emp_total FROM distance where is_deleted='N' AND status='Active'"; // Assuming 'employees' is your table name
$emp_result2 = mysqli_query($conn, $emp_sql2);
$emp_row2 = mysqli_fetch_assoc($emp_result2);

$emp_sql3 = "SELECT COUNT(*) AS emp_total FROM client where is_deleted='N' AND status='Active'"; // Assuming 'employees' is your table name
$emp_result3 = mysqli_query($conn, $emp_sql3);
$emp_row3 = mysqli_fetch_assoc($emp_result3);

$emp_sql4 = "SELECT COUNT(*) AS emp_total FROM model where is_deleted='N' AND status='Active'"; // Assuming 'employees' is your table name
$emp_result4 = mysqli_query($conn, $emp_sql4);
$emp_row4 = mysqli_fetch_assoc($emp_result4);

$emp_sql5 = "SELECT COUNT(*) AS emp_total FROM rate_chart where is_deleted='N' AND status='Active'"; // Assuming 'employees' is your table name
$emp_result5 = mysqli_query($conn, $emp_sql5);
$emp_row5 = mysqli_fetch_assoc($emp_result5);

$emp_sql6 = "SELECT COUNT(*) AS emp_total FROM branch where is_deleted='N' AND status='Active'"; // Assuming 'employees' is your table name
$emp_result6 = mysqli_query($conn, $emp_sql6);
$emp_row6 = mysqli_fetch_assoc($emp_result6);


$emp_sql6 = "SELECT
                COUNT(*) AS emp_total,
                branch.id,
                branch.client_id,
                branch.branch_name,
                client.name AS client_name
             FROM
                branch
             INNER JOIN
                client ON branch.client_id = client.id
             WHERE
                branch.is_deleted = 'N'
                AND client.is_deleted = 'N'
                AND branch.status = 'Active'
             GROUP BY
                branch.id";

$emp_result6 = mysqli_query($conn, $emp_sql6);
$branches = [];

// Fetching all active branches into an array
while ($row = mysqli_fetch_assoc($emp_result6)) {
  // Get allot_total for each client_id
  $client_id = $row['client_id'];
  $emp_sql8 = "SELECT COUNT(*) AS allot_total FROM cr_allotment WHERE cr_allotment.client_id='$client_id'";
  $emp_result8 = mysqli_query($conn, $emp_sql8);
  $emp_row8 = mysqli_fetch_assoc($emp_result8);

  // Add allot_total to the branch data
  $row['allot_total'] = $emp_row8['allot_total'];
  $branches[] = $row;
}

$emp_sql7 = "SELECT COUNT(*) AS emp_total FROM state_tax where is_deleted='N' AND status='Active'"; // Assuming 'employees' is your table name
$emp_result7 = mysqli_query($conn, $emp_sql7);
$emp_row7 = mysqli_fetch_assoc($emp_result7);


?>

<!-- Content Wrapper -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Dashboard</h1>
        </div>
        <div class="col-sm-6">
          <h1 class="text-right">Operational</h1>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row align-items-stretch">
        <!-- Input fields for From, To, Client ID, and Model -->
        <div class="col-lg-6 col-12"> <!-- Equal width -->
          <div class="card h-100"> <!-- Full height -->
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-filter"></i> Filter Options</h3>
            </div>
            <div class="card-body">
              <form id="filterForm" method="POST" action="" autocomplete="off">
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="from">From</label>
                    <input type="text" id="from" name="from" class="form-control datepicker">
                  </div>
                  <div class="form-group col-md-6">
                    <label for="to">To</label>
                    <input type="text" id="to" name="to" class="form-control datepicker">
                  </div>
                </div>
                <div class="form-group">
                  <label for="client_id">Client ID</label>
                  <select name="client_id" id="client_id" class="form-control">
                    <option value="">--Select Client--</option>
                    <?php
                    $result1 = mysqli_query($conn, "SELECT id, name FROM client WHERE is_deleted='N' AND status='Active' ORDER BY id DESC");
                    while ($row1 = mysqli_fetch_assoc($result1)) {
                    ?>
                      <option value="<?= $row1['id']; ?>"><?= htmlspecialchars($row1['name']); ?></option>
                    <?php
                    }
                    ?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="model_id">Model</label>
                  <select name="model_id" id="model_id" class="form-control">
                    <option value="">-- Select Model --</option>
                  </select>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Go</button>
              </form>
            </div>
          </div>
        </div>

        <!-- Display Results -->
        <div class="col-lg-6 col-12"> <!-- Equal width -->
          <div role="button" class="small-box bg-primary h-100 d-flex flex-column justify-content-between" id="alloted_vehicle" data-from="" data-to="" data-client_id="" data-model_id="">
            <div class="inner">
              <p class="text-center mb-1 text-xl">No. of Allotted Vehicles</p>
              <h3 id="vehicleCount" class="text-center" style="font-size: 15rem; margin: 0;">0</h3> <!-- Placeholder value -->
            </div>
            <div class="icon mt-auto text-center">
              <i class="fas fa-truck fa-3x"></i>
            </div>
            <a href="#" class="small-box-footer text-center">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

      </div>
      <!-- /.row -->
    </div><!-- /.container-fluid -->
  </section>

  <!-- Masters content -->
  <section class="content mt-5">
    <div class="container-fluid">
      <div class="col">
        <h1 class="text-left">Masters</h1>
      </div>
      <!-- Cards Row -->
      <div class="row">
        <!-- Card 1 -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-info" id="employee">
            <div class="inner">
              <h3><?php echo $emp_row['emp_total'] ?></h3>
              <p>Employees</p>
            </div>
            <div class="icon">
              <i class="fas fa-user nav-icon"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Card 2 -->
        <!-- <div class="col-lg-3 col-6">
          <div class="small-box bg-success" id="role">
            <div class="inner">
            <h3><?php echo $emp_row1['emp_total'] ?></h3>
              <p>Role</p>
            </div>
            <div class="icon">
            <i class="fas fa-user-shield nav-icon"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div> -->

        <!-- Card 3 -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-warning" id="distance">
            <div class="inner">
              <h3><?php echo $emp_row2['emp_total'] ?></h3>
              <p>Distance</p>
            </div>
            <div class="icon">
              <i class="fas fa-road nav-icon"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-danger" id="client">
            <div class="inner">
              <h3><?php echo $emp_row3['emp_total'] ?></h3>
              <p>Client</p>
            </div>
            <div class="icon">
              <i class="fas fa-user-tie nav-icon"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-primary" id="model">
            <div class="inner">
              <h3><?php echo $emp_row4['emp_total'] ?></h3>
              <p>Model</p>
            </div>
            <div class="icon">
              <i class="fas fa-car nav-icon"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>


      </div>

      <!-- Second Row of Cards -->
      <div class="row">
        <!-- Card 5 -->

        <!-- Card 6 -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-secondary" id="rate">
            <div class="inner">
              <h3><?php echo $emp_row5['emp_total'] ?></h3>
              <p>Rate</p>
            </div>
            <div class="icon">
              <i class="fas fa-dollar-sign nav-icon"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Card 7 -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-light" id="branch">
            <div class="inner">
              <h3><?php echo $emp_row6['emp_total'] ?></h3>
              <p>Branch</p>
            </div>
            <div class="icon">
              <i class="fas fa-building nav-icon"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Card 8 -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-dark" id="state_tax">
            <div class="inner">
              <h3><?php echo $emp_row7['emp_total'] ?></h3>
              <p>State Tax</p>
            </div>
            <div class="icon">
              <i class="fas fa-receipt nav-icon"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->


  <section class="content mt-5">
    <div class="container-fluid">
      <div class="col">
        <h1 class="text-left">Branch</h1>
      </div>
      <!-- Cards Row -->
      <div class="row" id="branch-cards">
        <!-- Cards will be populated here by jQuery -->
      </div>
    </div>
  </section>

</div>
<!-- /.content-wrapper -->

<script>
"use strict";

  if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
  }

  $(document).ready(function() {
    // Encoding the PHP array as JSON for use in JavaScript
    var branches = <?php echo json_encode($branches); ?>;

    // Array of colors for the cards
    var colors = ['bg-info', 'bg-success', 'bg-warning', 'bg-danger', 'bg-primary', 'bg-secondary'];

    // Loop through each branch and create a card
    $.each(branches, function(index, branch) {
      // Select a color based on the index
      var colorClass = colors[index % colors.length];

      var cardHtml = `
            <div class="col-lg-3 col-6">
                <div class="small-box ${colorClass}">
                    <div class="inner">
                        <h3>${branch.allot_total}</h3> <!-- Displaying the allot_total -->
                        <p>${branch.client_name}</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user nav-icon"></i>
                    </div>
                    <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>`;
      // Append the card to the row
      $('#branch-cards').append(cardHtml);
    });
  });
  // Datepicker initialization
  $('.datepicker').datepicker({
    format: 'dd-mm-yyyy',
    autoclose: true,
    todayHighlight: true,
    endDate: '0d',
    orientation: 'top auto' // Disables tomorrow and future dates
  });

  $(document).ready(function() {
    // Handle form submission
    $('#filterForm').submit(function(e) {
      e.preventDefault(); // Prevent the default form submission

      // Get form values
      var from = $('#from').val();
      var to = $('#to').val();
      var client_id = $('#client_id').val();
      var model_id = $('#model_id').val();

      // AJAX request
      $.ajax({
        url: 'filter_results.php', // PHP script to process the form
        type: 'POST',
        data: {
          from: from,
          to: to,
          client_id: client_id,
          model_id: model_id
        },
        success: function(response) {
          // Parse the JSON response
          var data = JSON.parse(response);

          // Update the HTML elements with the data
          $('#vehicleCount').text(data.total);

          // Update data attributes in the result card
          $('#alloted_vehicle').data('from', from);
          $('#alloted_vehicle').data('to', to);
          $('#alloted_vehicle').data('client_id', client_id);
          $('#alloted_vehicle').data('model_id', model_id);
        },
        error: function(xhr, status, error) {
          console.error('AJAX Error: ' + status + error);
        }
      });
    });
    const baseURL = window.location.origin; // Gets the base URL dynamically

    // Reusable function for opening a new window
    function openPage(page) {
      const redirectURL = `${baseURL}/ggr_transport/app/${page}.php`;
      window.open(redirectURL, '_blank');
    }

    // Attach click event handlers for each element
    const pages = ['employee', 'distance', 'client', 'model', 'rate', 'branch', 'state_tax'];

    pages.forEach(function(page) {
      $(document).on('click', `#${page}`, function() {
        openPage(page);
      });
    });





    // Click event for the result card
    $(document).on('click', '#alloted_vehicle', function() {
      // Get the data attributes
      var from = $(this).data('from');
      var to = $(this).data('to');
      var client_id = $(this).data('client_id');
      var model_id = $(this).data('model_id');

      // Assuming 'status' is defined somewhere
      var status = 'a181a603769c1f98ad927e7367c7aa51'; // Replace with actual logic to get status

      // Construct the URL dynamically using template literals
      var redirectURL = `${baseURL}/ggr_transport/app/cr_allotment_view.php?from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}&client_id=${encodeURIComponent(client_id)}&model_id=${encodeURIComponent(model_id)}&status=${encodeURIComponent(status)}`;

      // Redirect to the details page
      // window.location.href = redirectURL;
      // Redirect to the details page in a new tab
      window.open(redirectURL, '_blank');
    });


    // Client ID change event to fetch models
    $('#client_id').change(function() {
      var clientId = $(this).val();
      if (clientId != '') {
        $.ajax({
          url: "fetch_branch-model.php",
          method: "POST",
          data: {
            client: clientId
          },
          dataType: "json", // Expecting JSON response
          success: function(data) {
            // Update the Model dropdown
            $('#model_id').html(data.models);
          }
        });
      } else {
        // Reset both dropdowns if no client is selected
        $('#model_id').html('<option value="">-- Select Model --</option>');
      }
    });

    // Select2 initialization for dropdowns
    $('#client_id, #model_id').select2({
      width: '100%' // Adjust the width as needed
    });
  });
</script>

<?php include("layouts/footer.php"); ?>