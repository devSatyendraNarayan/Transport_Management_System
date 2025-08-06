<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");
$head1 = "employee";
$page = "state_tax";
include("layouts/header.php");
?>

<!-- Content Wrapper -->
<div class="content-wrapper">

  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h3 class="m-0">Masters / State Tax / View</h3>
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
                  <input type="text" id="search" class="form-control" placeholder="Search..."
                    style="width: 30vw;">
                </div>
                <div>
                  <a href="#" class="btn btn-success btn-sm" data-toggle="modal"
                    data-target="#exampleModal">Add State Tax</a>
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
              <!-- state_tax Table -->
              <div id="state_Table" class="">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
<?php include("layouts/footer.php"); ?>

<!-- state_tax Table Script -->
<script type="text/javascript">
  function loaddata(page, search_query = '') {
    $.ajax({
      url: "state_tax_pagination.php",
      type: "POST",
      data: {
        page_no: page,
        search_query: search_query
      },
      success: function(data) {
        $("#state_Table").html(data); // Update the table data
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

<!-- Add state_tax Modal -->
<div class="modal state_tax_add_modal" id="exampleModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add state tax</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="state_taxForm" method="post" autocomplete="off" class="form-horizontal">
        <div class="modal-body">
          <input type="hidden" id="state_tax_id" name="id">

          <!-- state_tax_chart ID -->
          <div class="form-group">
            <label for="state_tax_id">State Tax</label>
            <select name="state_id" id="state_id" class="form-control" required>
              <option value="">-- Select State --</option>
              <?php
              $result1 = mysqli_query($conn, "SELECT id,state  FROM state_master order by state");
              while ($row1 = mysqli_fetch_assoc($result1)) {
              ?>
                <option value="<?= $row1['id']; ?>"><?= $row1['state']; ?></option>
              <?php
              }
              ?>
            </select>

          </div>

          <div class="form-group">
            <label for="model_id ">Model</label>
            <select name="model_id" id="model_id1" class="form-control" required>
              <option value="">-- Select Model --</option>
              <?php
              $result2 = mysqli_query($conn, "SELECT id, model_code
FROM model
WHERE is_deleted = 'N' AND status = 'Active'
ORDER BY id DESC;
");
              while ($row2 = mysqli_fetch_assoc($result2)) {
              ?>
                <option value="<?= $row2['id']; ?>"><?= $row2['model_code']; ?></option>
              <?php
              }
              ?>
            </select>

          </div>
          <!-- Toll -->
          <div class="form-group">
            <label>Toll</label>
            <input type="number" name="toll" id="toll" class="form-control" placeholder="Enter Toll"
              required>
          </div>
          <!-- Tax amount -->
          <div class="form-group">
            <label>Tax amount</label>
            <input type="number" name="tax_amt" id="tax_amt" class="form-control"
              placeholder="Enter Tax amount" required>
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

<!-- Add state_tax Script -->
<script>
  // Form Validation


  $('#state_id').select2({
    width: '100%' // Adjust the width as needed
  });

  $('#model_id1').select2({
    width: '100%' // Adjust the width as needed
  });

  $(document).on('submit', '#state_taxForm', function(e) {
    $('#modal-loader').modal('show');
    e.preventDefault();

    $.ajax({
      method: "POST",
      url: "state_tax_add.php",
      data: $(this).serialize(),
      success: function(response) {
        $('#modal-loader').modal('hide');

        // $('#state_taxForm').trigger('reset');

        // Show success notification using SweetAlert2
        Swal.fire({
          icon: 'success',
          title: 'state_tax Saved Successfully!',
          text: 'The state_tax has been added to the system.',
          timer: 3000,
          timerProgressBar: true,
          showConfirmButton: false
        });
        $('.modal').modal('hide');
        loaddata(); // Reload data after addition
      },
      error: function(xhr, status, error) {
        $('#modal-loader').modal('hide');

        // Show error notification using SweetAlert2
        Swal.fire({
          icon: 'error',
          title: 'Failed to Save state_tax!',
          text: 'Please try again later.',
          timer: 3000,
          timerProgressBar: true,
          showConfirmButton: false
        });
      }

    });

  });
</script>



<!-- Update state_tax Modal -->
<div class="modal fade" id="modal-update" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Update state tax</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="state_taxUpdateForm" method="post" autocomplete="off" class="form-horizontal">
        <div class="modal-body">
          <input type="hidden" id="state_tax_id" name="id">

          <!-- state_tax_chart ID -->
          <div class="form-group">
            <label for="state_id">State Tax</label>
            <select name="state_id" id="state_id1" class="form-control" required>
              <option value="">-- Select State --</option>
              <?php
              $result1 = mysqli_query($conn, "SELECT id,state  FROM state_master order by state ");
              while ($row1 = mysqli_fetch_assoc($result1)) {
              ?>
                <option value="<?= $row1['id']; ?>"><?= $row1['state']; ?></option>
              <?php
              }
              ?>
            </select>
          </div>

          <div class="form-group">
            <label for="model_id ">Model</label>
            <select name="model_id" id="model_id" class="form-control" required>
              <option value="">-- Select Model --</option>
              <?php
              $result2 = mysqli_query($conn, "SELECT id, model_code
FROM model
WHERE is_deleted = 'N' AND status = 'Active'
ORDER BY id DESC;
");
              while ($row2 = mysqli_fetch_assoc($result2)) {
              ?>
                <option value="<?= $row2['id']; ?>"><?= $row2['model_code']; ?></option>
              <?php
              }
              ?>
            </select>

          </div>
          <!-- Toll -->
          <div class="form-group">
            <label>Toll</label>
            <input type="number" name="toll" id="toll" class="form-control" placeholder="Enter Toll"
              required>
          </div>
          <!-- Tax amount -->
          <div class="form-group">
            <label>Tax amount</label>
            <input type="number" name="tax_amt" id="tax_amt" class="form-control"
              placeholder="Enter Tax amount" required>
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

<!-- Update state_tax Script -->
<script>
  $(function() {
    $('#state_id1,#model_id').select2({
      width: '100%' // Adjust the width as needed
    });


    $('#modal-update').on('show.bs.modal', function(event) {
      var button = $(event.relatedTarget); // Button that triggered the modal
      var modal = $(this);

      // Retrieve and set values
      modal.find('#state_tax_id').val(button.data('id'));
      modal.find('#state_id1').val(button.data('state_id')).trigger('change');
      modal.find('#model_id').val(button.data('model_id')).trigger('change');
      modal.find('#toll').val(button.data('toll'));
      modal.find('#tax_amt').val(button.data('tax_amt'));
    });




    // Submit the form via AJAX
    $('#state_taxUpdateForm').on('submit', function(e) {
      e.preventDefault(); // Prevent normal form submission
      $('#modal-loader').modal('show'); // Show loader

      $.ajax({
        method: "POST",
        url: "state_tax_update.php", // Ensure the URL is correct
        data: $(this).serialize(), // Serialize form data

        success: function(response) {
          $('#modal-loader').modal('hide'); // Hide loader
          $('#modal-update').modal('hide'); // Hide modal
          loaddata(); // Reload data (function to reload the table)

          Swal.fire({
            icon: 'success',
            title: 'state_tax Updated!',
            text: 'The state_tax has been successfully updated.',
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
            text: 'There was an error updating the state_tax. Please try again.',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
          });
        }
      });
    });
  });
</script>


<!-- Delete state_tax Script -->
<script>
  $(document).on("click", "#delete", function() {
    var dataId = $(this).attr("data-id");

    // Show confirmation dialog using SweetAlert2
    Swal.fire({
      title: 'Are you sure?',
      text: 'Once deleted, you will not be able to recover this state_tax!',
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
          url: "state_tax_delete.php",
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
                title: 'state_tax Deleted!',
                text: 'The state_tax has been successfully deleted.',
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false
              });
            } else {
              // Show error notification
              Swal.fire({
                icon: 'error',
                title: 'Deletion Failed!',
                text: 'There was an error deleting the state_tax. Please try again.',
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