<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");
$head1 = "employee";
$page = "branch";
include("layouts/header.php");
?>

<!-- Content Wrapper -->
<div class="content-wrapper">

  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h3 class="m-0">Masters / Branch / View</h3>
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
                  <a href="#" class="btn btn-success btn-sm" data-toggle="modal" data-target="#exampleModal">Add Branch </a>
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
              <div id="branchTable" class="">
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
      url: "branch_pagination.php",
      type: "POST",
      data: {
        page_no: page,
        search_query: search_query
      },
      success: function(data) {
        $("#branchTable").html(data); // Update the table data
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
        <h5 class="modal-title">Add Branch</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="branchForm" method="post" autocomplete="off" class="form-horizontal">
        <div class="modal-body">
          <input type="hidden" id="branch_id" name="id">

          <div class="form-group">
            <label for="client_id">Client ID</label>
            <select name="client_id" id="client_id" class="form-control" required>
              <option value="">--Select Client--</option>
              <?php
              $result1 = mysqli_query($conn, "SELECT id, name FROM client WHERE is_deleted='N' AND status='Active' ORDER BY id DESC");
              while ($row1 = mysqli_fetch_assoc($result1)) {
              ?>
                <option value="<?= $row1['id']; ?>"><?= $row1['name']; ?></option>
              <?php
              }
              ?>
            </select>
          </div>




          <!-- Branch Name -->
          <div class="form-group">
            <label>Branch Name</label>
            <input type="text" name="branch" id="branch" class="form-control" placeholder="Enter branch name" required>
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

<!-- Add branch Script -->
<script>
  $('#client_id').select2({
    width: '100%' // Adjust the width as needed
  });


  // Restrict input to letters only
  $(document).on('input', '#branch', function() {
    var input = $(this).val();
    $(this).val(input);


    if (sanitized.length > 0) {
      var capitalized = sanitized.charAt(0).toUpperCase() + sanitized.slice(1);
      $(this).val(capitalized);
    }
  });

  $(document).on('submit', '#branchForm', function(e) {
    $('#modal-loader').modal('show');
    e.preventDefault();

    $.ajax({
      method: "POST",
      url: "branch_add.php",
      data: $(this).serialize(),
      success: function(response) {
        $('#modal-loader').modal('hide');
        $('#exampleModal').modal('hide');
        $('#branchForm').trigger('reset');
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
        <h5 class="modal-title">Update branch</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="branchUpdateForm" method="post" autocomplete="off" class="form-horizontal">
        <div class="modal-body">
          <input type="hidden" id="branch_id" name="id">

          <!-- Client ID -->
          <div class="form-group">
            <label for="client_id">Client ID</label>
            <select name="client_id" id="client_id1" class="form-control" required>
              <option value="">--Select Client--</option>
              <?php
              $result1 = mysqli_query($conn, "SELECT id, name FROM client WHERE is_deleted='N' ORDER BY id DESC");
              while ($row1 = mysqli_fetch_assoc($result1)) {
              ?>
                <option value="<?= $row1['id']; ?>"><?= $row1['name']; ?></option>
              <?php
              }
              ?>
            </select>
          </div>



          <!-- Branch Name -->
          <div class="form-group">
            <label>Branch Name</label>
            <input type="text" name="branch" id="branch1" class="form-control" placeholder="Enter branch name" required>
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
<script>
  $(function() {
    $('#client_id1').select2({
      width: '100%' // Adjust the width as needed
    });
    // Trigger modal show and populate fields with current data
    $('#modal-update').on('show.bs.modal', function(event) {
      var button = $(event.relatedTarget); // Button that triggered the modal
      var modal = $(this);

      // Retrieve and set values
      modal.find('#branch_id').val(button.data('id'));
      modal.find('#client_id1').val(button.data('client_id')).trigger('change');
      modal.find('#branch1').val(button.data('branch_name'));
    });




    // Submit the form via AJAX
    $('#branchUpdateForm').on('submit', function(e) {
      e.preventDefault(); // Prevent normal form submission
      $('#modal-loader').modal('show'); // Show loader

      $.ajax({
        method: "POST",
        url: "branch_update.php", // Ensure the URL is correct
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