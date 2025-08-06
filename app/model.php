<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");
$head1 = "employee";
$page = "model";
include("layouts/header.php");
?>

<!-- Content Wrapper -->
<div class="content-wrapper">

  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h2 class="m-0">Masters / Model / View</h2>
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
                  <a href="#" class="btn btn-success btn-sm" data-toggle="modal" data-target="#exampleModal">Add Model</a>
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
              <!-- model Table -->
              <div id="modelTable" class="">i
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
<?php include("layouts/footer.php"); ?>

<!-- model Table Script -->
<script type="text/javascript">
  function loaddata(page, search_query = '') {
    $.ajax({
      url: "model_pagination.php",
      type: "POST",
      data: {
        page_no: page,
        search_query: search_query
      },
      success: function(data) {
        $("#modelTable").html(data); // Update the table data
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

<!-- Add model Modal -->
<div class="modal" id="exampleModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Model</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="modelForm" method="post" autocomplete="off" class="form-horizontal">
        <div class="modal-body">
          <input type="hidden" id="model_id" name="id">

          <!-- Client ID -->
          <div class="form-group">
            <label for="client_id1">Client</label>
            <select name="client_id" id="client_id1" class="form-control" required>
              <option value="">-- Select Client --</option>
              <?php
              $result1 = mysqli_query($conn, "SELECT id,name  FROM client WHERE is_deleted='N' AND status='Active'");
              while ($row1 = mysqli_fetch_assoc($result1)) {
              ?>
                <option value="<?= $row1['id']; ?>"><?= $row1['name']; ?></option>
              <?php
              }
              ?>
            </select>
          </div>


          <!-- Branch  -->

          <div class="form-group">
            <label for="branch_id">Branch</label>
            <select class="form-control" id="branch_id" name="branch_id" required>
              <option value="">-- Select Branch --</option>
            </select>
          </div>

          <!-- Model Description -->
          <div class="form-group">
            <label for="model_description">Model Description</label>
            <textarea name="model_description" id="model_description" class="form-control" placeholder="Enter model description" required></textarea>
          </div>

          <!-- Model Group Code -->
          <div class="form-group">
            <label for="model_code">Model Group Code</label>
            <input type="text" name="model_code" id="model_code" class="form-control" placeholder="Enter model Group code" required>
          </div>

          <!-- Average -->
          <div class="form-group">
            <label for="average">Average</label>
            <input type="number" step="0.01" name="average" id="average" class="form-control" placeholder="Enter average" required>
          </div>

          <!-- Distance ID -->

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="submitBtn">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Add model Script -->
<script>
  $(document).ready(function() {
    // Initialize select2 on the client_id dropdown
    $('#client_id1,#branch_id').select2({
      width: '100%' // Adjust the width as needed
    });

    $('#client_id1').change(function() {
      var clientId = $(this).val();
      if (clientId != '') {
        $.ajax({
          url: "fetch_branch.php",
          method: "POST",
          data: {
            client: clientId
          },
          dataType: "json",
          success: function(data) {
            // Update the Branch dropdown
            $('#branch_id').html(data.branches);

          }
        });
      } else {

        $('#branch_id').html('<option value="">-- Select Branch --</option>');
      }
    });

    // Handle form submission using the submit event
    $('#modelForm').on('submit', function(e) {
      e.preventDefault(); // Prevent the default form submission behavior
      $('#modal-loader').modal('show'); // Show a loading modal if necessary

      $.ajax({
        method: "POST",
        url: "model_add.php",
        data: $(this).serialize(),
        success: function(response) {
          $('#modal-loader').modal('hide');
          $('#exampleModal').modal('hide');
          $('#modelForm').trigger('reset');

          Swal.fire({
            icon: 'success',
            title: 'Model Saved Successfully!',
            text: 'The model has been added to the system.',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
          });

          loaddata();
        },
        error: function(xhr, status, error) {

          // Hide the modal loader
          $('#modal-loader').modal('hide');

          // Show error notification using SweetAlert2
          Swal.fire({
            icon: 'error',
            title: 'Failed to Save Model!',
            text: 'Please try again later.',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
          });
        }
      });
    });


  });
</script>





<!-- Update model Modal -->
<div class="modal" id="modal-update" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Update Model</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="modelUpdateForm" method="post" autocomplete="off" class="form-horizontal">

        <div class="modal-body">
          <input type="hidden" name="id_modal" id="id_modal" class="form-control" required>

          <!-- Client ID -->
          <div class="form-group">
            <label>Client</label>
            <select name="client_id" id="client_id" class="form-control" required>
              <option value="">--Select Client --</option>
              <?php
              $result1 = mysqli_query($conn, "SELECT id,name  FROM client WHERE is_deleted='N' AND status='Active'");
              while ($row1 = mysqli_fetch_assoc($result1)) {
              ?>
                <option value="<?= $row1['id']; ?>"><?= $row1['name']; ?></option>
              <?php
              }
              ?>
            </select>


          </div>
          <!-- Branch  -->

          <div class="form-group">
            <label for="branch_id">Branch</label>
            <select class="form-control" id="branch_id1" name="branch_id" required>
              <option value="">-- Select Branch --</option>
            </select>
          </div>

          <!-- Model Description -->
          <div class="form-group">
            <label>Model Description</label>
            <textarea name="model_description" id="model_description1" class="form-control" placeholder="Enter model description" required></textarea>
          </div>
          <!-- Model Group Code -->
          <div class="form-group">
            <label>Model Group Code</label>
            <input type="text" name="model_code" id="model_code1" class="form-control" placeholder="Enter model Group code" required>
          </div>

          <!-- Average -->
          <div class="form-group">
            <label>Average</label>
            <input type="number" step="0.01" name="average" id="average1" class="form-control" placeholder="Enter average" required>
          </div>

          <!-- Distance ID -->

        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary" id="update_data">Update</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Update model Script -->
<script>
  $(document).ready(function() {

    $('#client_id,#branch_id1').select2({
      width: '100%'
    });
    $(function() {


      $('#client_id').change(function() {
        var clientId = $(this).val();
        if (clientId != '') {
          $.ajax({
            url: "fetch_branch.php",
            method: "POST",
            data: {
              client: clientId
            },
            dataType: "json",
            success: function(data) {
              // Update the Branch dropdown
              $('#branch_id1').html(data.branches);

            }
          });
        } else {
          // Reset both dropdowns if no client is selected
          $('#branch_id1').html('<option value="">-- Select Branch --</option>');
        }
      });

      $('#modal-update').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var modal = $(this);

        // Set the modal fields based on the data attributes from the trigger button
        modal.find('#id_modal').val(button.data('id'));
        modal.find('#client_id').val(button.data('client_id')).trigger('change');
        modal.find('#branch_id1').val(button.data('branch_id')).trigger('change');
        modal.find('#model_description1').val(button.data('model_description'));
        modal.find('#model_code1').val(button.data('model_code'));
        modal.find('#average1').val(button.data('average'));




      });

      $('#update_data').on('click', function() {
        $('#modal-loader').modal('show');

        $.ajax({
          method: "POST",
          url: "model_update.php",
          data: {
            id: $('#id_modal').val(),
            client_id: $('#client_id').val(),
            branch_id: $('#branch_id1').val(),
            model_description: $('#model_description1').val(),
            model_code: $('#model_code1').val(),
            average: $('#average1').val(),
          },
          success: function() {
            $('#modal-loader').modal('hide');
            $('#modal-update').modal('hide');
            loaddata(); // Ensure this function is defined to reload data

            Swal.fire({
              icon: 'success',
              title: 'Model Updated!',
              text: 'The model has been successfully updated.',
              timer: 3000,
              timerProgressBar: true,
              showConfirmButton: false
            });
          },
          error: function() {
            $('#modal-loader').modal('hide');

            Swal.fire({
              icon: 'error',
              title: 'Update Failed!',
              text: 'There was an error updating the model. Please try again.',
              timer: 3000,
              timerProgressBar: true,
              showConfirmButton: false
            });
          }
        });
      });


    });
  });
</script>


<!-- Delete model Script -->
<script>
  $(document).on("click", "#delete", function() {
    var dataId = $(this).attr("data-id");

    // Show confirmation dialog using SweetAlert2
    Swal.fire({
      title: 'Are you sure?',
      text: 'Once deleted, you will not be able to recover this model!',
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
          url: "model_delete.php",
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
                title: 'model Deleted!',
                text: 'The model has been successfully deleted.',
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false
              });
            } else {
              // Show error notification
              Swal.fire({
                icon: 'error',
                title: 'Deletion Failed!',
                text: 'There was an error deleting the model. Please try again.',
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