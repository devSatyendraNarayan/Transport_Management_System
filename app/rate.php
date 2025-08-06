<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");
$head1 = "employee";
$page = "rate";
include("layouts/header.php");
?>

<!-- Content Wrapper -->
<div class="content-wrapper">

  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h3 class="m-0">Masters / Rate / View</h3>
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
            <div class="card-header border-0">
              <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                  <input type="text" id="search" class="form-control" placeholder="Search..." style="width: 30vw;">
                </div>
                <div>
                  <a href="#" class="btn btn-success btn-sm" data-toggle="modal" data-target="#exampleModal">Add Rate Chart</a>
                </div>
              </div>
            </div>
            <!-- Card Body -->
            <div class="card-body">
              <!-- Success Alert -->
              <div class="alert alert-success alert-dismissible" id="success" style="display:none;">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">×</button>
                Success message!
              </div>
              <!-- Rate Table -->
              <div id="rateTable" class="">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
<?php include("layouts/footer.php"); ?>

<!-- rate Table Script -->
<script type="text/javascript">
  function loaddata(page, search_query = '') {
    $.ajax({
      url: "rate_pagination.php",
      type: "POST",
      data: {
        page_no: page,
        search_query: search_query
      },
      success: function(data) {
        $("#rateTable").html(data); // Update the table data
      }
    });
  }

  // Initial load
  loaddata(1);

  // Pagination click event
  $(document).on("click", "#pagination a", function(e) {
    e.preventDefault();
    var page_id = $(this).attr("id"); // Get page number
    var search_query = $("#search").val(); // Get search input value
    loaddata(page_id, search_query); // Load data based on the page and search query
  });

  // Search event
  $("#search").on("keyup", function() {
    var search_query = $(this).val(); // Get the search query
    loaddata(1, search_query); // Reload table with search results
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

<!-- Add rate Modal -->
<div class="modal" id="exampleModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add rate chart</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="rateForm" method="post" autocomplete="off" class="form-horizontal">
        <div class="modal-body">
          <input type="hidden" id="rate_id" name="id">

          <!-- rate_chart ID -->
          <div class="form-group">
            <label for="client_id">Client ID</label>
            <select name="client_id" id="client_id" class="form-control" required>
              <option value="">-- Select Client --</option>
              <?php
              $result1 = mysqli_query($conn, "SELECT id,name  FROM client WHERE is_deleted='N' AND status='Active'  ORDER BY id DESC");
              while ($row1 = mysqli_fetch_assoc($result1)) {
              ?>
                <option value="<?= $row1['id']; ?>"><?= $row1['name']; ?></option>
              <?php
              }
              ?>
            </select>
          </div>

          <!-- <div class="form-group">
            <label for="distance_id">Location</label>
            <select name="location_id" id="location_id" class="form-control" required>
              <option value="">-- Select Location --</option>
              <?php
              $result1 = mysqli_query($conn, "SELECT id,distance  FROM distance WHERE is_deleted='N' AND status='Active'  ORDER BY id DESC");
              while ($row1 = mysqli_fetch_assoc($result1)) {
              ?>
                <option value="<?= $row1['id']; ?>"><?= $row1['distance']; ?></option>
              <?php
              }
              ?>
            </select>
          </div> -->

          <div class="form-group">
            <label for="location_id">Location</label>
            <select class="form-control" id="location_id" name="location_id" required>
              <option value="">-- Select Location --</option>
              <?php
              $result1 = mysqli_query($conn, "SELECT id, from_point, to_point FROM distance WHERE is_deleted='N' AND status='Active'");
              while ($row1 = mysqli_fetch_assoc($result1)) {
              ?>
                <option value="<?= $row1['id']; ?>">
                  <?= $row1['from_point'] . ' - ' . $row1['to_point']; ?>
                </option>
              <?php
              }
              ?>
            </select>
          </div>


          <div class="form-group">
            <label for="model_id">Model</label>
            <select name="model_id" id="model_id" class="form-control" required>
              <option value="">-- Select Model --</option>

            </select>
          </div>
          <div class="form-group">
            <label>Basic</label>
            <input type="number" name="basic" class="form-control" placeholder="Enter Basic" required>
          </div>
          <div class="form-group">
            <label>Enroutement</label>
            <input type="number" name="enrollment" class="form-control" placeholder="Enter Enroutement" required>
          </div>
          <div class="form-group">
            <label>Enroutement toll</label>
            <input type="number" name="enrollment_toll" class="form-control" placeholder="Enter Enroutement Toll" required>
          </div>
          <div class="form-group">
            <label>Enroutement tax</label>
            <input type="number" name="enrollment_tax" class="form-control" placeholder="Enter Enroutement Tax" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="submitBtn">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Add rate Script -->
<script>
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

  $('#client_id').select2({
    width: '100%' // Adjust the width as needed
  });

  $('#location_id').select2({
    width: '100%' // Adjust the width as needed
  });

  $('#model_id').select2({
    width: '100%' // Adjust the width as needed
  });
  // Form Validation

  $(document).on('submit', '#rateForm', function(e) {
    $('#modal-loader').modal('show');
    e.preventDefault();

    $.ajax({
      method: "POST",
      url: "rate_add.php",
      data: $(this).serialize(),
      success: function(response) {
        $('#modal-loader').modal('hide');
        $('#exampleModal').modal('hide');
        $('#rateForm').trigger('reset');

        // Show success notification using SweetAlert2
        Swal.fire({
          icon: 'success',
          title: 'rate Saved Successfully!',
          text: 'The rate has been added to the system.',
          timer: 3000,
          timerProgressBar: true,
          showConfirmButton: false
        });

        loaddata(); // Reload data after addition
      },
      error: function(xhr, status, error) {
        $('#modal-loader').modal('hide');

        // Show error notification using SweetAlert2
        Swal.fire({
          icon: 'error',
          title: 'Failed to Save rate!',
          text: 'Please try again later.',
          timer: 3000,
          timerProgressBar: true,
          showConfirmButton: false
        });
      }

    });

  });
</script>



<!-- Update rate Modal -->
<div class="modal fade" id="modal-update" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Update rate</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="rateUpdateForm" method="post" autocomplete="off" class="form-horizontal">
        <div class="modal-body">
          <input type="hidden" id="rate_id" name="id">

          <!-- rate_chart ID -->
          <div class="form-group">
            <label for="client_id">Client ID</label>
            <select name="client_id" id="client_id1" class="form-control" required>
              <option value="">-- Select client --</option>
              <?php
              $result1 = mysqli_query($conn, "SELECT id,name  FROM client WHERE is_deleted='N'  ORDER BY id DESC");
              while ($row1 = mysqli_fetch_assoc($result1)) {
              ?>
                <option value="<?= $row1['id']; ?>"><?= $row1['name']; ?></option>
              <?php
              }
              ?>
            </select>
          </div>

          <!-- <div class="form-group">
            <label for="location_id">Location</label>
            <select name="location_id" id="location_id1" class="form-control" required>
              <option value="">-- Select location --</option>
              <?php
              $result1 = mysqli_query($conn, "SELECT id,distance  FROM distance WHERE is_deleted='N'  ORDER BY id DESC");
              while ($row1 = mysqli_fetch_assoc($result1)) {
              ?>
                <option value="<?= $row1['id']; ?>"><?= $row1['distance']; ?></option>
              <?php
              }
              ?>
            </select>
          </div> -->

          <div class="form-group">
            <label for="location_id">Location</label>
            <select class="form-control" id="location_id1" name="location_id" required>
              <option value="">-- Select Location --</option>
              <?php
              $result1 = mysqli_query($conn, "SELECT id, from_point, to_point FROM distance WHERE is_deleted='N' AND status='Active'");
              while ($row1 = mysqli_fetch_assoc($result1)) {
              ?>
                <option value="<?= $row1['id']; ?>">
                  <?= $row1['from_point'] . ' - ' . $row1['to_point']; ?>
                </option>
              <?php
              }
              ?>
            </select>
          </div>


          <div class="form-group">
            <label for="model_id">Model</label>
            <select name="model_id" id="model_id1" class="form-control" required>
              <option value="">-- Select Model --</option>

            </select>
          </div>

          <div class="form-group">
            <label>Basic</label>
            <input type="number" name="basic" id="basic" class="form-control" placeholder="Enter Basic" required>
          </div>
          <div class="form-group">
            <label>Enroutement</label>
            <input type="number" name="enrollment" id="enrollment" class="form-control" placeholder="Enter Enroutement" required>
          </div>
          <div class="form-group">
            <label>Enroutement toll</label>
            <input type="number" name="enrollment_toll" id="enrollment_toll" class="form-control" placeholder="Enter Enroutement Toll" required>
          </div>
          <div class="form-group">
            <label>Enroutement tax</label>
            <input type="number" name="enrollment_tax" id="enrollment_tax" class="form-control" placeholder="Enter Enroutement Tax" step="0.01" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="submitBtn">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Update rate Script -->
<!-- Update rate Script -->
<script>
  $(function() {
    // Initialize Select2 for dropdowns
    $('#client_id1').select2({
      width: '100%'
    });
    $('#location_id1').select2({
      width: '100%'
    });
    $('#model_id1').select2({
      width: '100%'
    });

    // Trigger modal show and populate fields with current data
    $('#modal-update').on('show.bs.modal', function(event) {
      var button = $(event.relatedTarget); // Button that triggered the modal
      var modal = $(this);

      // Retrieve and set values
      modal.find('#rate_id').val(button.data('id'));
      modal.find('#client_id1').val(button.data('client_id')).trigger('change');
      modal.find('#location_id1').val(button.data('location_id')).trigger('change');
      modal.find('#model_id1').val(button.data('model_id')).trigger('change');
      modal.find('#basic').val(button.data('basic'));
      modal.find('#enrollment').val(button.data('enrollment'));
      modal.find('#enrollment_toll').val(button.data('enrollment_toll'));
      modal.find('#enrollment_tax').val(button.data('enrollment_tax'));

    });




    // Fetch and update Model dropdown based on selected Client
    $('#client_id1').change(function() {
      var clientId = $(this).val();

      if (clientId) {
        $.ajax({
          url: "fetch_branch-model.php",
          method: "POST",
          data: {
            client: clientId
          },
          dataType: "json", // Expecting JSON response
          success: function(data) {
            $('#model_id1').html(data.models);
          },
          error: function() {
            $('#model_id1').html('<option value="">-- Select Model --</option>');
          }
        });
      } else {
        $('#model_id1').html('<option value="">-- Select Model --</option>');
      }
    });

    // Handle form submission via AJAX
    $('#rateUpdateForm').on('submit', function(e) {
      e.preventDefault(); // Prevent normal form submission
      $('#modal-loader').modal('show'); // Show loader

      $.ajax({
        method: "POST",
        url: "rate_update.php", // Ensure the URL is correct
        data: $(this).serialize(), // Serialize form data
        success: function(response) {
          $('#modal-loader').modal('hide'); // Hide loader
          $('#modal-update').modal('hide'); // Hide modal
          loaddata(); // Reload data (function to reload the table)

          Swal.fire({
            icon: 'success',
            title: 'Rate Updated!',
            text: 'The rate has been successfully updated.',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
          });
        },
        error: function() {
          $('#modal-loader').modal('hide'); // Hide loader

          Swal.fire({
            icon: 'error',
            title: 'Update Failed!',
            text: 'There was an error updating the rate. Please try again.',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
          });
        }
      });
    });
  });
</script>



<!-- Delete rate Script -->
<script>
  $(document).on("click", "#delete", function() {
    var dataId = $(this).attr("data-id");

    // Show confirmation dialog using SweetAlert2
    Swal.fire({
      title: 'Are you sure?',
      text: 'Once deleted, you will not be able to recover this rate!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!',
      cancelButtonText: 'Cancel'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          method: "POST",
          url: "rate_delete.php",
          data: {
            id: dataId
          },
          success: function(response) {
            var dataResult = JSON.parse(response);
            if (dataResult.statusCode == 200) {
              loaddata();
              // Show success notification
              Swal.fire({
                icon: 'success',
                title: 'rate Deleted!',
                text: 'The rate has been successfully deleted.',
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false
              });
            } else {
              // Show error notification
              Swal.fire({
                icon: 'error',
                title: 'Deletion Failed!',
                text: 'There was an error deleting the rate. Please try again.',
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false
              });
            }
          },
          error: function() {
            // Show error notification
            Swal.fire({
              icon: 'error',
              title: 'An Error Occurred!',
              text: 'There was an issue with the server. Please try again.',
              timer: 3000,
              timerProgressBar: true,
              showConfirmButton: false
            });
          }
        });
      } else {
        // Show cancel notification
        Swal.fire({
          icon: 'info',
          title: 'Delete Canceled',
          text: 'The delete action has been canceled.',
          timer: 3000,
          timerProgressBar: true,
          showConfirmButton: false
        });
      }
    });
  });
</script>