<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");
$head1 = "employee";
$page = "employee";
include("layouts/header.php");
?>

<!-- Content Wrapper -->
<div class="content-wrapper">

  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h3 class="m-0">Masters / Employee / View</h3>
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
                  <a href="#" class="btn btn-success btn-sm" data-toggle="modal" data-target="#exampleModal">Add Employee</a>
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
              <!-- User Table -->
              <div id="employeeTable" class="">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>




<!-- employee Table Script -->
<script type="text/javascript">
  function loaddata(page, search_query = '') {
    $.ajax({
      url: "employee_pagination.php",
      type: "POST",
      data: {
        page_no: page,
        search_query: search_query
      },
      success: function(data) {
        $("#employeeTable").html(data); // Update the table data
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

<!-- Add employee Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Employee</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="employeeForm" method="post" autocomplete="off" class="form-horizontal">
        <div class="modal-body">
          <input type="hidden" id="employee_id" name="id">

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="Enter employee name" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="email">Email id</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="Enter email id" required>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="personal">P no.</label>
                <input type="text" name="personal" id="personal" class="form-control" placeholder="Enter personal no." required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="phone">Contact no.</label>
                <input type="text" name="phone" id="phone" class="form-control" placeholder="Enter contact no." required>
                <span id="phoneErrorMsg" style="display:none; color:red;">Please enter exactly 10 digits.</span>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="aadhar">Aadhar no.</label>
                <input type="text" name="aadhar" id="aadhar" class="form-control" placeholder="Enter aadhar no." required>
                <span id="aadharErrorMsg" style="display:none; color:red;">Please enter exactly 12 digits.</span>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label for="doj">Date of Joining</label>
                <input type="text" name="doj" id="doj" class="form-control datepicker" placeholder="Enter date of joining" required>
                <small>Date format should be (DD-MM-YYYY)</small>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label for="role">Role</label>
                <select name="role" id="role" class="form-control" required>
                  <option value="">-- Select Role --</option>
                  <option value="0">Super Admin</option>
                  <option value="1">Admin</option>
                </select>
              </div>
            </div>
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


<!-- Add employee Script -->
<script>
  $('.datepicker').datepicker({
    format: 'dd-mm-yyyy',
    autoclose: true,
    todayHighlight: true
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
  $('#doj').on('input', function() {
    var value = $(this).val().replace(/[^0-9]/g, ''); // Remove non-digit characters

    $(this).val(value); // Update input value


  });
  $('#aadhar').on('input', function() {
    var value = $(this).val().replace(/[^0-9]/g, ''); // Remove non-digit characters
    if (value.length > 12) {
      value = value.slice(0, 12); // Limit to 10 digits
    }
    $(this).val(value); // Update input value

    // Show or hide error message based on length
    if (value.length === 12) {
      $('#aadharErrorMsg').hide();
    } else {
      $('#aadharErrorMsg').show();
    }
  });
  // Restrict input to letters only
  $(document).on('input', '#name', function() {
    var input = $(this).val();
    var sanitized = input.replace(/[^A-Za-z]/g, ''); // Remove non-letter characters
    $(this).val(sanitized);

    // Capitalize the first letter
    if (sanitized.length > 0) {
      var capitalized = sanitized.charAt(0).toUpperCase() + sanitized.slice(1);
      $(this).val(capitalized);
    }
  });







  $(document).on('submit', '#employeeForm', function(e) {
    $('#modal-loader').modal('show');
    e.preventDefault();

    $.ajax({
      method: "POST",
      url: "employee_add.php",
      data: $(this).serialize(),
      success: function(response) {
        $('#modal-loader').modal('hide');
        $('#exampleModal').modal('hide');
        $('#employeeForm').trigger('reset');

        // Show success notification using SweetAlert2
        Swal.fire({
          icon: 'success',
          title: 'employee Saved Successfully!',
          text: 'The employee has been added to the system.',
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
          title: 'Failed to Save employee!',
          text: 'Please try again later.',
          timer: 3000,
          timerProgressBar: true,
          showConfirmButton: false
        });
      }

    });

  });
</script>



<!-- Update employee Modal -->
<div class="modal fade" id="modal-update" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Update Employee</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="employeeUpdateForm" method="post" autocomplete="off" class="form-horizontal">
        <div class="modal-body">
          <input type="hidden" id="id_modal" name="id_modal">

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="name1">Name</label>
                <input type="text" name="name" id="name1" class="form-control" placeholder="Enter employee name" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="email1">Email id</label>
                <input type="email" name="email" id="email1" class="form-control" placeholder="Enter email id" required>
              </div>
            </div>

          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="personal1">P no.</label>
                <input type="text" name="personal" id="personal1" class="form-control" placeholder="Enter personal no." required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="phone1">Contact no.</label>
                <input type="text" name="phone" id="phone1" class="form-control" placeholder="Enter contact no." required>
                <span id="phoneErrorMsg" style="display:none; color:red;">Please enter exactly 10 digits.</span>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="aadhar1">Aadhar no.</label>
                <input type="text" name="aadhar" id="aadhar1" class="form-control" placeholder="Enter aadhar no." required>
                <span id="aadharErrorMsg" style="display:none; color:red;">Please enter exactly 12 digits.</span>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label for="doj1">Date of Joining</label>
                <input type="text" name="doj" id="doj1" class="form-control datepicker" placeholder="Enter date of joining" required>
                <small>Date format should be (DD-MM-YYYY)</small>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label for="role">Role</label>
                <select name="role" id="role" class="form-control" required>
                  <option value="">-- Select Role --</option>
                  <option value="0">Super Admin</option>
                  <option value="1">Admin</option>
                </select>
              </div>
            </div>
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



<!-- Update employee Script -->
<script>
  $('.datepicker').datepicker({
    format: 'dd-mm-yyyy',
    autoclose: true,
    todayHighlight: true
  });






  $('#phone1').on('input', function() {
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
  $('#doj1').on('input', function() {
    var value = $(this).val().replace(/[^0-9]/g, ''); // Remove non-digit characters

    $(this).val(value); // Update input value


  });
  $('#aadhar1').on('input', function() {
    var value = $(this).val().replace(/[^0-9]/g, ''); // Remove non-digit characters
    if (value.length > 12) {
      value = value.slice(0, 12); // Limit to 10 digits
    }
    $(this).val(value); // Update input value

    // Show or hide error message based on length
    if (value.length === 12) {
      $('#aadharErrorMsg').hide();
    } else {
      $('#aadharErrorMsg').show();
    }
  });
  $(function() {

    // Restrict input to letters only
    $(document).on('input', '#name1', function() {
      var input = $(this).val();
      var sanitized = input.replace(/[^A-Za-z]/g, ''); // Remove non-letter characters
      $(this).val(sanitized);

      // Capitalize the first letter
      if (sanitized.length > 0) {
        var capitalized = sanitized.charAt(0).toUpperCase() + sanitized.slice(1);
        $(this).val(capitalized);
      }
    });

    $('#modal-update').on('show.bs.modal', function(event) {
      var button = $(event.relatedTarget);
      var id = button.data('id');
      var name = button.data('name');
      var doj = button.data('doj');
      var personal = button.data('personal');
      var phone = button.data('phone');
      var aadhar = button.data('aadhar');
      var email = button.data('email');
      var role = button.data('role');

      var modal = $(this);
      modal.find('#id_modal').val(id);
      modal.find('#name1').val(name);
      modal.find('#doj1').val(doj);
      modal.find('#personal1').val(personal);
      modal.find('#phone1').val(phone);
      modal.find('#aadhar1').val(aadhar);

      modal.find('#email1').val(email);
      modal.find('#role').val(role);

    });

    $('#update_data').on('click', function() {
      $('#modal-loader').modal('show');
      $.ajax({
        method: "POST",
        url: "employee_update.php",
        data: {


          id: $('#id_modal').val(),
          name: $('#name1').val(),
          doj: $('#doj1').val(),
          personal: $('#personal1').val(),
          phone: $('#phone1').val(),
          aadhar: $('#aadhar1').val(),
          email: $('#email1').val(),
          role: $('#role').val(),

        },

        success: function() {
          $('#modal-loader').modal('hide');
          $('#modal-update').modal('hide');
          loaddata();
          Swal.fire({
            icon: 'success',
            title: 'Employee Updated!',
            text: 'The employee has been successfully updated.',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
          });
        },
        error: function() {
          $('#modal-loader').modal('hide');

          // Show error notification using SweetAlert2
          Swal.fire({
            icon: 'error',
            title: 'Update Failed!',
            text: 'There was an error updating the employee. Please try again.',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
          });
        }
      });
    });
  });
</script>

<!-- Delete employee Script -->
<script>
  $(document).on("click", "#delete", function() {
    var dataId = $(this).attr("data-id");


    Swal.fire({
      title: 'Are you sure?',
      text: 'Once deleted, you will not be able to recover this employee!',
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
          url: "employee_delete.php",
          data: {
            id: dataId
          },
          success: function(response) {
            var dataResult = JSON.parse(response);
            if (dataResult.statusCode == 200) {
              loaddata();

              Swal.fire({
                icon: 'success',
                title: 'employee Deleted!',
                text: 'The employee has been successfully deleted.',
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false
              });
            } else {

              Swal.fire({
                icon: 'error',
                title: 'Deletion Failed!',
                text: 'There was an error deleting the employee. Please try again.',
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