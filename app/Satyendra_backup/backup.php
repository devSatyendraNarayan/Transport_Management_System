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
                  <a href="#" class="btn btn-success btn-sm" data-toggle="modal" data-target="#exampleModal">Add Branch</a>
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
              <!-- Branch Table -->
              <div id="branchTable"></div>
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

<!-- Add Branch Modal -->
<div class="modal" id="exampleModal">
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

          <!-- Client ID -->
          <div class="form-group">
            <label for="client_id">Client ID</label>
            <select name="client_id" id="client_id" class="form-control" required>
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
            <input type="text" name="branch" id="branch" class="form-control" placeholder="Enter branch name" required>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary" id="submitBtn">Submit</button>
          </div>
      </form>
    </div>
  </div>
</div>

<!-- Update Branch Modal -->
<div class="modal fade" id="modal-update">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Update distance</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="distanceUpdateForm" method="post" autocomplete="off" class="form-horizontal">

        <div class="modal-body">
          <input type="hidden" name="id_modal" id="id_modal" class="form-control" required>
          <div class="form-group">
            <label>From Point</label>
            <input type="number" name="from_point" id="from_point" class="form-control" required>
          </div>
          <div class="form-group">
            <label>To Point</label>
            <input type="number" name="to_point" id="to_point" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Distance</label>
            <input type="number" name="distance" id="distance" class="form-control" required step="0.01">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="update_data">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>



<script type="text/javascript">
  function loaddata(page = 1, search_query = '') {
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
  loaddata();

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

<script>
  $(document).on('input', '#branch', function() {
    var input = $(this).val();
    var sanitized = input.replace(/[^A-Za-z]/g, ''); // Remove non-letter characters
    $(this).val(sanitized);

    // Capitalize the first letter
    if (sanitized.length > 0) {
      var capitalized = sanitized.charAt(0).toUpperCase() + sanitized.slice(1);
      $(this).val(capitalized);
    }
  });

  $('#branchForm').on('submit', function(e) {
    e.preventDefault();
    $('#modal-loader').modal('show');

    $.ajax({
      method: "POST",
      url: "branch_add.php",
      data: $(this).serialize(),
      success: function(response) {
        $('#modal-loader').modal('hide');
        $('#exampleModal').modal('hide');
        $('#branchForm').trigger('reset');

        Swal.fire({
          icon: 'success',
          title: 'Branch Saved Successfully!',
          text: 'The branch has been added to the system.',
          timer: 3000,
          timerProgressBar: true,
          showConfirmButton: false
        });

        loaddata(); // Reload data after addition
      },
      error: function() {
        $('#modal-loader').modal('hide');

        Swal.fire({
          icon: 'error',
          title: 'Failed to Save Branch!',
          text: 'Please try again later.',
          timer: 3000,
          timerProgressBar: true,
          showConfirmButton: false
        });
      }
    });
  });

  $('#modal-update').on('show.bs.modal', function(event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var id = button.data('id');
    var client_id = button.data('client_id');
    var branch = button.data('branch');

    var modal = $(this);
    modal.find('#branch_id').val(id);
    modal.find('#client_id').val(client_id);
    modal.find('#branch').val(branch);
  });

  $('#branchUpdateForm').on('submit', function(e) {
    e.preventDefault();
    $('#modal-loader').modal('show');

    $.ajax({
      method: "POST",
      url: "branch_update.php",
      data: $(this).serialize(),
      success: function(response) {
        $('#modal-loader').modal('hide');
        $('#modal-update').modal('hide');

        var data = JSON.parse(response);

        if (data.statusCode == 200) {
          loaddata();
          Swal.fire({
            icon: 'success',
            title: 'Branch Updated!',
            text: 'The branch has been successfully updated.',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Update Failed!',
            text: 'There was an error updating the branch. Please try again.',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
          });
        }
      },
      error: function() {
        $('#modal-loader').modal('hide');

        Swal.fire({
          icon: 'error',
          title: 'Update Failed!',
          text: 'There was an error updating the branch. Please try again.',
          timer: 3000,
          timerProgressBar: true,
          showConfirmButton: false
        });
      }
    });
  });

  $(document).on("click", "#delete", function() {
    var dataId = $(this).attr("data-id");

    Swal.fire({
      title: 'Are you sure?',
      text: 'Once deleted, you will not be able to recover this branch!',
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
          url: "branch_delete.php",
          data: {
            id: dataId
          },
          success: function(response) {
            var dataResult = JSON.parse(response);
            if (dataResult.statusCode == 200) {
              loaddata();
              Swal.fire({
                icon: 'success',
                title: 'Branch Deleted!',
                text: 'The branch has been successfully deleted.',
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false
              });
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Deletion Failed!',
                text: 'There was an error deleting the branch. Please try again.',
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false
              });
            }
          },
          error: function() {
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

<?php include("layouts/footer.php"); ?>
