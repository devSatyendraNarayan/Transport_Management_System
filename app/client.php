<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");
$head1 = "employee";
$page = "client";
include("layouts/header.php");
?>

<!-- Content Wrapper -->
<div class="content-wrapper">

  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h2 class="m-0">Masters / Client / View</h2>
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
                  <a href="#" class="btn btn-success btn-sm" data-toggle="modal" data-target="#exampleModal">Add Client</a>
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
              <!-- client Table -->
              <div id="clientTable" class="">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
<?php include("layouts/footer.php"); ?>

<!-- client Table Script -->
<script type="text/javascript">
  function loaddata(page, search_query = '') {
    $.ajax({
      url: "client_pagination.php",
      type: "POST",
      data: {
        page_no: page,
        search_query: search_query
      },
      success: function(data) {
        $("#clientTable").html(data); // Update the table data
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

<!-- Add client Modal -->
<div class="modal" id="exampleModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Client</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="clientForm" method="post" autocomplete="off" class="form-horizontal">
        <div class="modal-body">
          <input type="hidden" id="client_id" name="id">
          <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" id="name" class="form-control capitalize" placeholder="Enter client name" required>
          </div>
          <div class="form-group">
            <label>GST Number</label>

            <input type="text" name="gst_no" id="gst_no" class="form-control" placeholder="Enter GST number"
              pattern="^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$"
              title="Please enter a valid GST number" maxlength="15" required>
            <span id="gstErrorMsg" style="display:none; color:red;">Valid GST number in the format: 12ABCD3456E1Z5.</span>


          </div>

          <div class="form-group">
            <label for="state_id">State</label>
            <select name="state" id="state_id" class="form-control" required>
              <option value="">-- Select State --</option>
              <?php
              $result1 = mysqli_query($conn, "SELECT id, state FROM state_master ORDER BY state");
              while ($row1 = mysqli_fetch_assoc($result1)) {
              ?>
                <option value="<?= $row1['id']; ?>"><?= $row1['state']; ?></option>
              <?php
              }
              ?>
            </select>
          </div>

          <div class="form-group">
            <label for="city_id">City</label>
            <select name="city" id="city_id" class="form-control" required>
              <option value="">-- Select City --</option>
            </select>
          </div>



          <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" class="form-control" placeholder="Enter Address" required>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
          </div>
          <div class="form-group">
            <label for="phone">Contact number</label>
            <input type="number" id="phone" name="phone" class="form-control" placeholder="Enter Contact number" required>
            <span id="phoneErrorMsg" style="display:none; color:red;">Please enter exactly 10 digits.</span>

          </div>

          <div class="form-group">
            <label>Vendor Code</label>
            <input type="text" name="vendor" class="form-control" placeholder="Enter Vendor code" required>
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

<!-- Add client Script -->
<script>
  $('.capitalize').on('input', function() {
    $(this).val($(this).val().toUpperCase()); // Convert input to uppercase
  });

  $('#state_id').change(function() {
    var stateId = $(this).val();
    if (stateId != '') {
      $.ajax({
        url: "fetch_cities.php",
        method: "POST",
        data: {
          state_id: stateId
        },
        success: function(data) {
          $('#city_id').html(data);
        }
      });
    } else {
      $('#city_id').html('<option value="">-- Select City --</option>');
    }
  });


  $('#state_id').select2({
    width: '100%' // Adjust the width as needed
  });
  $('#city_id').select2({
    width: '100%' // Adjust the width as needed
  });
  $('#phone').on('input', function() {
    var value = $(this).val().replace(/[^0-9]/g, ''); // Remove non-digit characters
    if (value.length > 10) {
      value = value.slice(0, 10); // Limit to 10 digits
    }
    $(this).val(value); // Update input value

    // Show or hide error message based on length
    if (value.length === 10) {
      $('#phoneErrorMsg').hide();
    } else {
      $('#phoneErrorMsg').show();
    }
  });
  // Validate GST number input
  $('#gst_no').on('input', function() {
    var value = $(this).val();

    // Restrict input to 15 characters
    if (value.length > 15) {
      value = value.slice(0, 15); // Limit to 15 characters
      $(this).val(value); // Update input value
    }

    // Define GST number pattern
    const gstPattern = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/;

    // Show or hide error message based on pattern match
    if (gstPattern.test(value)) {
      $('#gstErrorMsg').hide();
    } else {
      $('#gstErrorMsg').show();
    }
  });



  // Form submission
  $(document).on('submit', '#clientForm', function(e) {
    e.preventDefault(); // Prevent the default form submission

    // Get the GST number value
    var gst_no = $('#gst_no').val();
    // Show the loader modal
    $('#modal-loader').modal('show');

    // Check if the GST number is a duplicate before submitting
    $.ajax({
      url: 'check_gst.php',
      type: 'POST',
      data: {
        gst_no: gst_no
      },
      success: function(response1) {
        if (response1.trim() === 'exists') {

          $('#modal-loader').modal('hide');
          Swal.fire({
            icon: 'error',
            title: 'Duplicate GST Number!',
            text: 'This GST number is already registered. Please enter a different one.',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
          });
        } else {
          // GST number is not a duplicate, proceed with form submission
          $.ajax({
            method: "POST",
            url: "client_add.php",
            data: $('#clientForm').serialize(),
            success: function(response) {
              $('#modal-loader').modal('hide');
              $('#exampleModal').modal('hide');
              $('#clientForm').trigger('reset');

              // Show success notification using SweetAlert2
              Swal.fire({
                icon: 'success',
                title: 'Client Saved Successfully!',
                text: 'The client has been added to the system.',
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
                title: 'Failed to Save Client!',
                text: 'Please try again later.',
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false
              });
            }
          });
        }
      },
      error: function(xhr, status, error) {
        // Hide the loader modal
        $('#modal-loader').modal('hide');

        // Show SweetAlert2 error for validation AJAX error
        Swal.fire({
          icon: 'error',
          title: 'Validation Failed!',
          text: 'Could not verify GST number. Please try again later.',
          timer: 3000,
          timerProgressBar: true,
          showConfirmButton: false
        });
      }
    });
  });
</script>



<!-- Update Client Modal -->
<div class="modal" id="modal_update" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Update Client</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="clientForm" method="post" autocomplete="off" class="form-horizontal">
        <div class="modal-body">
          <input type="hidden" name="id_modal" id="id_modal" class="form-control" required>
          <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" id="name1" class="form-control capitalize" placeholder="Enter client name" required>
          </div>
          <div class="form-group">
            <label>GST Number</label>
            <input type="text" name="gst_no" id="gst_no1" class="form-control" placeholder="Enter GST number" pattern="^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$" title="Please enter a valid GST number" maxlength="15" required>
            <span id="gstErrorMsg" style="display:none; color:red;">Valid GST number in the format: 12ABCD3456E1Z5.</span>
          </div>


          <div class="form-group">
            <label for="state_id">State</label>
            <select name="state_id" id="state_id1" class="form-control" required>
              <option value="">-- Select State --</option>
              <?php
              $result1 = mysqli_query($conn, "SELECT id, state FROM state_master ORDER BY state");
              while ($row1 = mysqli_fetch_assoc($result1)) {
              ?>
                <option value="<?= $row1['id']; ?>"><?= $row1['state']; ?></option>
              <?php
              }
              ?>
            </select>
          </div>


          <div class="form-group">
            <label>City</label>
            <select name="city" id="city_id1" class="form-control" required>
              <option value="">-- Select City --</option>
            </select>
          </div>


          <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" id="address" class="form-control" placeholder="Enter Address" required>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="Enter Email" required>
          </div>
          <div class="form-group">
            <label>Contact number</label>
            <input type="text" name="phone" id="phone1" class="form-control" placeholder="Enter Contact number" maxlength="10" required>
            <span id="phoneErrorMsg" style="display:none; color:red;">Please enter exactly 10 digits.</span>
          </div>
          <div class="form-group">
            <label>Vendor Code</label>
            <input type="text" name="vendor" id="vendor" class="form-control" placeholder="Enter Vendor Code" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id="update_data">Update</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Update Client Script -->
<script>
  // Restrict contact number input to 10 digits
  $(document).on('input', '#phone1', function() {
    var input = $(this).val();
    if (input.length > 10) {
      $(this).val(input.slice(0, 10));
    }
  });
  $('.capitalize').on('input', function() {
    $(this).val($(this).val().toUpperCase()); // Convert input to uppercase
  });



  $(function() {
    // Populate modal with data when shown
    $('#modal_update').on('show.bs.modal', function(event) {
      var button = $(event.relatedTarget);
      var modal = $(this);

      // Set client data into the modal fields
      modal.find('#id_modal').val(button.data('id'));
      modal.find('#name1').val(button.data('name'));
      modal.find('#email').val(button.data('email'));
      modal.find('#phone1').val(button.data('phone'));
      modal.find('#gst_no1').val(button.data('gst_no'));
      modal.find('#address').val(button.data('address'));
      modal.find('#vendor').val(button.data('vendor_code'));

      // Set the state in the dropdown and fetch cities
      var stateId = button.data('state_id');
      var cityId = button.data('city'); // Get the city ID from the button

      modal.find('#state_id1').val(stateId);


      $('#state_id1').select2({
        width: '100%' // Adjust the width as needed
      });
      $('#city_id1').select2({
        width: '100%' // Adjust the width as needed
      });


      // Fetch cities based on the state ID
      if (stateId != '') {
        $.ajax({
          url: "fetch_cities.php",
          method: "POST",
          data: {
            state_id: stateId
          },
          success: function(data) {
            modal.find('#city_id1').html(data);
            modal.find('#city_id1').val(cityId); // Set the city in the dropdown
          }
        });
      }

      // Handle state change event
      modal.find('#state_id1').change(function() {
        var newStateId = $(this).val();
        if (newStateId != '') {
          $.ajax({
            url: "fetch_cities.php",
            method: "POST",
            data: {
              state_id: newStateId
            },
            success: function(data) {
              modal.find('#city_id1').html(data);
            }
          });
        } else {
          modal.find('#city_id1').html('<option value="">-- Select City --</option>');
        }
      });
    });

    // Handle update button click
    $('#update_data').on('click', function() {
      $.ajax({
        method: "POST",
        url: "client_update.php",
        data: {
          id: $('#id_modal').val(),
          name: $('#name1').val(),
          email: $('#email').val(),
          phone: $('#phone1').val(),
          gst_no: $('#gst_no1').val(),
          state: $('#state_id1').val(),
          city: $('#city_id1').val(),
          address: $('#address').val(),
          vendor: $('#vendor').val()
        },
        success: function() {
          $('#modal-loader').modal('hide');
          $('#modal_update').modal('hide');
          loaddata(); // Make sure this function reloads the updated data
          Swal.fire({
            icon: 'success',
            title: 'Client Updated!',
            text: 'The client has been successfully updated.',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
          });
        },
        error: function() {
          Swal.fire({
            icon: 'error',
            title: 'Update Failed!',
            text: 'There was an error updating the client. Please try again.',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
          });
        }
      });
    });
  });
</script>




<!-- Delete client Script -->
<script>
  $(document).on("click", "#delete", function() {
    var dataId = $(this).attr("data-id");

    // Show confirmation dialog using SweetAlert2
    Swal.fire({
      title: 'Are you sure?',
      text: 'Once deleted, you will not be able to recover this client!',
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
          url: "client_delete.php",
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
                title: 'Client Deleted!',
                text: 'The client has been successfully deleted.',
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false
              });
            } else {
              // Show error notification
              Swal.fire({
                icon: 'error',
                title: 'Deletion Failed!',
                text: 'There was an error deleting the client. Please try again.',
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