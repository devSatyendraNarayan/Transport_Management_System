<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");
$head1 = "employee";
$status = isset($_GET['status']) ? $_GET['status'] : '';



$page = $status;


// Get the URL parameters using the $_GET array
$from = isset($_GET['from']) ? $_GET['from'] : ''; // Default to empty if not set
$to = isset($_GET['to']) ? $_GET['to'] : '';
$client_id = isset($_GET['client_id']) ? $_GET['client_id'] : '';
$model_id = isset($_GET['model_id']) ? $_GET['model_id'] : '';

include("layouts/header.php");


// Define the mapping of hashes to display status
$dis_status_map = [
  md5("all") => "All",
  md5("Pending_with_FR_generation") => "Pending with FR Generation",
  md5("Pending_with_Dispatch") => "Pending with Dispatch",
  md5("Pending_with_Delivery_&_POD") => "Pending with Delivery & POD",
  md5("Pending_due_to_accident") => "Pending Due to Accident",
  md5("Pending_with_Billing") => "Pending with Billing",
  md5("Completed") => "Completed",
];

$dis_status = isset($dis_status_map[$status]) ? $dis_status_map[$status] : "Unknown Status";
?>
<!-- Content Wrapper -->
<div class="content-wrapper">
  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h3 class="m-0">Operations / View / <?php echo htmlspecialchars($dis_status); ?>

          </h3>
        </div>
      </div>
    </div>
  </div>
  <!-- Main Content -->
  <div class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <!-- Card Header -->

            <div class="card-header">
              <h5 class="mb-0">Search and Filter Options</h5>
            </div>
            <div class="card-body">
              <!-- Filter Form -->
              <form id="filterForm" method="POST" action="" autocomplete="off">
                <div class="row g-3">
                  <div class="col-md-2">
                    <label for="from" class="form-label">From</label>
                    <input type="text" id="from" name="from" class="form-control datepicker" value="<?= htmlspecialchars($from); ?>">
                  </div>
                  <div class="col-md-2">
                    <label for="to" class="form-label">To</label>
                    <input type="text" id="to" name="to" class="form-control datepicker" value="<?= htmlspecialchars($to); ?>">
                  </div>
                  <div class="col-md-3">
                    <label for="client_id" class="form-label">Client ID</label>
                    <select name="client_id" id="client_id" class="form-select">
                      <option value="">-- Select Client --</option>
                      <?php
                      $result1 = mysqli_query($conn, "SELECT id, name FROM client WHERE is_deleted='N' AND status='Active' ORDER BY id DESC");
                      while ($row1 = mysqli_fetch_assoc($result1)) {
                        // Check if this client is selected
                        $selected = ($row1['id'] == $client_id) ? 'selected' : '';
                      ?>
                        <option value="<?= $row1['id']; ?>" <?= $selected; ?>>
                          <?= htmlspecialchars($row1['name']); ?>
                        </option>
                      <?php
                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label for="model_id" class="form-label">Model</label>
                    <select name="model_id" id="model_id" class="form-select">
                      <option value="">-- Select Model --</option>
                      <!-- Options will be populated dynamically based on selected client -->
                    </select>
                  </div>
                  <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Go</button>
                  </div>
                </div>
              </form>
              <div class="mt-4">
                <input type="text" id="search" class="form-control" placeholder="Search..." aria-label="Search">
                <div>
                  <div id="filter_display" class="mt-2"></div>
                </div>
              </div>
              <div class="d-flex justify-content-end mt-3 mb-3">
                <button class="btn btn-success" id="exportButton">
                  <i class="fas fa-file-excel"></i> Export Excel
                </button>
              </div>
              <!-- ALlotment Table -->
              <div id="allotmentTable" class="">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include("layouts/footer.php"); ?>

<script type="text/javascript">
  if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
  }

  $(document).ready(function() {
    $('#exportButton').on('click', function() {
      const filename = 'Allotment.xls'; // Define your custom filename

      // Use AJAX to initiate the export
      $.ajax({
        url: 'excel_export.php?filename=' + filename, // Update the path
        type: 'GET',
        success: function(data) {
          // Create a temporary link to trigger download
          const link = document.createElement('a');
          link.href = 'data:application/vnd.ms-excel;charset=utf-8,' + encodeURIComponent(data);
          link.download = filename;

          // Append link to the body
          document.body.appendChild(link);
          link.click(); // Trigger the download
          document.body.removeChild(link); // Clean up

          // Show success alert
          Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: 'Data exported successfully!',
            showConfirmButton: true,
            timer: 3000 // Optional: Automatically close after 2 seconds
          });
        },
        error: function() {
          // Show error alert if export fails
          Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'Failed to export data. Please try again!',
            showConfirmButton: true
          });
        }
      });
    });
  });
  // Load data function with filter values
  function loaddata(page, search_query = '', status, from = '', to = '', client_id = '', model_id = '') {
    $.ajax({
      url: "cr_allotment_pagination.php",
      type: "POST",
      data: {
        status: status,
        page_no: page,
        search_query: search_query,
        from: from,
        to: to,
        client_id: client_id,
        model_id: model_id
      },
      success: function(data) {
        $("#allotmentTable").html(data); // Update the table data
      },
      error: function(xhr, status, error) {
        console.error("Error loading data: ", error);
      }
    });
  }
  var initialStatus = '<?php echo htmlspecialchars($status); ?>';
  var page_id = 1; // Define page_id here
  var search_query = ''; // Initialize search query
  var from = ''; // Initialize from date
  var to = ''; // Initialize to date
  var client_id = ''; // Initialize client ID
  var model_id = ''; // Initialize model ID
  // Load initial data
  loaddata(page_id, search_query, initialStatus);
  // Handle form submission with filtering
  $('#filterForm').submit(function(e) {
    e.preventDefault(); // Prevent the default form submission
    // Get form values
    const from = $('#from').val();
    const to = $('#to').val();
    const client_id = $('#client_id').val();
    const model_id = $('#model_id').val();
    // Clear any previous messages
    $('#formMessage').remove();

    // Check if any field is filled
    if (!from && !to && !client_id && !model_id) {
      // If all fields are empty, display a message
      const message = $('<div id="formMessage" class="p-2 mb-3 bg-red-100 text-red-700 rounded">Please fill in at least one field before submitting.</div>');
      $('#filterForm').prepend(message); // Insert message at the top of the form
      return false; // Prevent form submission
    }

    // Fetch the client name and model code using AJAX
    $.ajax({
      url: 'fetch_client_model.php', // PHP script to fetch client name and model code
      type: 'POST',
      data: {
        client_id: client_id,
        model_id: model_id
      },
      dataType: 'json',
      success: function(data) {
        // Build the filter display string with conditional values
        let filterDisplay = `<div class="alert alert-primary d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Applied Filters:</h5>
                            <div class="d-flex flex-wrap">`;

        if (from) filterDisplay += `<div class="me-3"><strong>From:</strong> ${from}</div>`;
        if (to) filterDisplay += `<div class="me-3"><strong>To:</strong> ${to}</div>`;
        if (client_id) filterDisplay += `<div class="me-3"><strong>Client:</strong> ${data.clientName}</div>`;
        if (model_id) filterDisplay += `<div class="me-3"><strong>Model:</strong> ${data.modelCode}</div>`;

        // Closing tags for filter display
        filterDisplay += `</div>
                        <button id="clearFilters" class="btn btn-close" aria-label="Close"><i class="fas fa-times text-white"></i></button>
                      </div>`;

        // Update the filter display area with the constructed string
        $('#filter_display').html(filterDisplay);

        // Load data with filters applied
        loaddata(page_id, search_query, initialStatus, from, to, client_id, model_id);
      },
      error: function(xhr, status, error) {
        console.error("Error fetching client and model: ", error);
      }
    });
  });

  // Clear filters when close button is clicked
  $(document).on('click', '#clearFilters', function() {
    // Clear the filter display
    $('#filter_display').empty();

    // Clear the input fields
    $('#from').val('');
    $('#to').val('');
    $('#client_id').val('').trigger('change'); // Reset Select2
    $('#model_id').val('').trigger('change'); // Reset Select2

    // Reset filter variables
    from = '';
    to = '';
    client_id = '';
    model_id = '';

    // Load data without filters to display all results
    loaddata(page_id, '', initialStatus);
  });



  // Function to load models based on selected client
  function loadModels(clientId) {
    if (clientId != '') {
      $.ajax({
        url: "fetch_branch-model.php",
        method: "POST",
        data: {
          client: clientId
        },
        dataType: "json",
        success: function(data) {
          $('#model_id').html(data.models);
          $('#model_id').val('<?= htmlspecialchars($model_id); ?>').trigger('change'); // Set the selected model from URL
        },
        error: function(xhr, status, error) {
          console.error("Error fetching models: ", error);
          $('#model_id').html('<option value="">-- Select Model --</option>');
        }
      });
    } else {
      $('#model_id').html('<option value="">-- Select Model --</option>');
    }
  }

  // On page load, check if client_id is present and load models
  var initialClientId = '<?= htmlspecialchars($client_id); ?>';
  if (initialClientId != '') {
    loadModels(initialClientId);
  }

  // Perform filtering on page load
  var from = '<?= htmlspecialchars($from); ?>';
  var to = '<?= htmlspecialchars($to); ?>';
  var client_id = '<?= htmlspecialchars($client_id); ?>';
  var model_id = '<?= htmlspecialchars($model_id); ?>';

  loaddata(1, '', '<?= htmlspecialchars($status); ?>', from, to, client_id, model_id);

  // Handle client change to load models
  $('#client_id').change(function() {
    var clientId = $(this).val();
    loadModels(clientId);
  });









  // Pagination click event
  $(document).on("click", "#pagination a", function(e) {
    e.preventDefault();
    page_id = $(this).attr("id"); // Get page number
    loaddata(page_id, search_query, initialStatus, from, to, client_id, model_id); // Use the current search query and filters
  });

  // Search event
  $("#search").on("keyup", function() {
    search_query = $(this).val(); // Update the search query
    loaddata(page_id, search_query, initialStatus, from, to, client_id, model_id); // Load data with current search query and filters
  });

  // Datepicker initialization
  $('.datepicker').datepicker({
    format: 'dd-mm-yyyy',
    autoclose: true,
    todayHighlight: true,
    endDate: '0d',
    orientation: 'bottom auto'
  });

  // Initialize Select2
  $('#client_id, #model_id').select2({
    width: '100%'
  });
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
          $('#model_id').html(data.models);
        },
        error: function(xhr, status, error) {
          console.error("Error fetching models: ", error);
        }
      });
    } else {
      $('#model_id').html('<option value="">-- Select Model --</option>');
    }
  });
</script>




</div>

</div>
</div>
</div>
</div>
</div>

</div>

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