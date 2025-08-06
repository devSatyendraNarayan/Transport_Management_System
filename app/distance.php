<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");
$head1 = "employee";
$page = "distance";
include("layouts/header.php");
?>

<!-- Content Wrapper -->
<div class="content-wrapper">

  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h3 class="m-0">Masters / Distance / View</h3>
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
              <div class="d-flex justify-content-between align-items-center float-right">
                <a href="#" class="btn btn-success btn-sm" data-toggle="modal" data-target="#exampleModal">Add Distance</a>
              </div>
            </div>

            <div class="card-body">
              <!-- Success Alert -->
              <div class="alert alert-success alert-dismissible" id="success" style="display:none;">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">×</button>
                Success message!
              </div>


              <div class="table-responsive">
                <table class="table  table-hover table-sm" id="distanceTable">
                  <thead class="thead-dark">
                    <tr>
                      <th scope="col">Sl No.</th>
                      <th scope="col">From Point</th>
                      <th scope="col">To Point</th>
                      <th scope="col">Distance</th>
                      <th scope="col">Status</th>
                      <th scope="col">Edit</th>
                      <th scope="col">Delete</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
<?php include("layouts/footer.php"); ?>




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

<!-- Add distance Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add distance</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="distanceForm" method="post" autocomplete="off" class="form-horizontal">
        <div class="modal-body">
          <input type="hidden" id="distance_id" name="id">
          <div class="form-group">
            <label>From Point</label>
            <input type="text" name="from_point" class="form-control capitalize" placeholder="Enter From point" required>
          </div>
          <div class="form-group">
            <label>To Point</label>
            <input type="text" name="to_point" class="form-control capitalize" placeholder="Enter To point" required>
          </div>
          <div class="form-group">
            <label>Distance</label>
            <input type="number" name="distance" class="form-control" placeholder="Enter Distance" step="0.01" required>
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





<!-- Update distance Modal -->
<div class="modal fade" id="modal-update" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-md">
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
            <input type="text" name="from_point" id="from_point" class="form-control capitalize" required>
          </div>
          <div class="form-group">
            <label>To Point</label>
            <input type="text" name="to_point" id="to_point" class="form-control capitalize" required>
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

<script>
  $(document).ready(function() {
    var table;
    table = $('#distanceTable').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        method: "POST",
        url: "distance_view.php",
        dataSrc: 'data'
      },
      scrollY: false,
      scrollX: false,
      dom: '<"top"f>rt<"bottom"ip>',
      order: [
        [0, 'desc']
      ],
      columns: [{
          data: 'DT_RowIndex'
        },
        {
          data: 'from_point'
        },
        {
          data: 'to_point'
        },
        {
          data: 'distance'
        },
        {
          data: 'status',
          render: function(data, type, row) {
            return `
                        <div class='dropdown'>
                            <button class='btn ${data === 'Active' ? 'btn-success' : 'btn-danger'} dropdown-toggle' type='button' id='dropdownMenuButton${row.id}' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                ${data}
                            </button>
                            <div class='dropdown-menu' aria-labelledby='dropdownMenuButton${row.id}'>
                                <a class='dropdown-item' href='#' data-status='Active' data-id='${row.id}' style='background-color: #28a745; color: white;'>
                                    Active
                                </a>
                                <a class='dropdown-item' href='#' data-status='Inactive' data-id='${row.id}' style='background-color: #dc3545; color: white;'>
                                    Inactive
                                </a>
                            </div>
                        </div>`;
          }
        },
        {
          data: null,
          render: function(data, type, row) {
            return `<button type='button' class='btn btn-warning btn-sm' data-toggle='modal' data-target='#modal-update'
                              data-id='${row.id}'
                              data-from_point='${row.from_point.replace(/'/g, "&apos;")}'
                              data-to_point='${row.to_point.replace(/'/g, "&apos;")}'
                              data-distance='${row.distance.replace(/'/g, "&apos;")}'>
                          Edit
                      </button>`;
          }
        },
        {
          data: null, // Use null for custom rendering
          render: function(data, type, row) {
            return `<button type='button' class='btn btn-danger btn-sm' id='delete' data-id='${row.id}'>Delete</button>`;
          }
        }
      ],
      columnDefs: [{
        targets: 0,
        orderable: false,
        searchable: false,
        render: function(data, type, row, meta) {
          return meta.row + meta.settings._iDisplayStart + 1;
        }
      }],
      initComplete: function() {
        // Remove the label and set the placeholder
        $('.dataTables_filter label').contents().filter(function() {
          return this.nodeType === 3; // Remove text nodes (label text)
        }).remove();

        $('.dataTables_filter input').attr('placeholder', 'Search...'); // Add a placeholder

        // Optionally, change the width
        $('.dataTables_filter input').css({
          'width': '400px', // Adjust width
          'padding': '10px',
          'font-size': '15px'
        });
      }
    });

    $(document).on('click', '.dropdown-item', function(event) {
      event.preventDefault();
      var newStatus = $(this).data('status');
      var TableId = $(this).data('id');
      var currentStatus = $('#dropdownMenuButton' + TableId).text().trim();
      if (currentStatus === newStatus) {
        Swal.fire({
          icon: 'info',
          title: 'No Change Needed',
          text: 'You are already on ' + newStatus + ' status.',
        });
        return;
      }
      Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to change the status from ' + currentStatus + ' to ' + newStatus + '?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, change it!'
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: 'update_status.php',
            method: 'POST',
            data: {
              table: 'distance',
              id: TableId,
              status: newStatus
            },
            success: function(response) {
              var res = JSON.parse(response);
              if (res.success) {
                $('#dropdownMenuButton' + TableId)
                  .removeClass('btn-success btn-danger')
                  .addClass(newStatus === 'Active' ? 'btn-success' : 'btn-danger')
                  .text(newStatus);
                Swal.fire(
                  'Updated!',
                  'The status has been changed to ' + newStatus + '.',
                  'success'
                );
                table.ajax.reload();
              } else {
                console.error('Error updating status:', res.error);
                Swal.fire(
                  'Error!',
                  'There was an issue updating the status.',
                  'error'
                );
              }
            },
            error: function(xhr, status, error) {
              console.error('Error updating status:', error);
              Swal.fire(
                'Error!',
                'There was an issue updating the status.',
                'error'
              );
            }
          });
        }
      });
    });


    $('.capitalize').on('input', function() {
      $(this).val($(this).val().toUpperCase()); // Convert input to uppercase
    });
    $('#distanceForm').submit(function(e) {
      // $(document).on('submit', '#distanceForm', function(e) {
      $('#modal-loader').modal('show');
      e.preventDefault();

      $.ajax({
        method: "POST",
        url: "distance_add.php",
        data: $(this).serialize(),
        success: function(response) {
          $('#modal-loader').modal('hide');
          $('#exampleModal').modal('hide');
          $('#distanceForm').trigger('reset');
          table.ajax.reload();
          // Show success notification using SweetAlert2
          Swal.fire({
            icon: 'success',
            title: 'distance Saved Successfully!',
            text: 'The distance has been added to the system.',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
          });


        },
        error: function(xhr, status, error) {
          $('#modal-loader').modal('hide');

          // Show error notification using SweetAlert2
          Swal.fire({
            icon: 'error',
            title: 'Failed to Save distance!',
            text: 'Please try again later.',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
          });
        }

      });

    });

    $(function() {
      $('#modal-update').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget); /*Button that triggered the modal*/
        var id = button.data('id');
        var from_point = button.data('from_point');
        var to_point = button.data('to_point');
        var distance = button.data('distance');

        var modal = $(this);
        modal.find('#id_modal').val(id);
        modal.find('#from_point').val(from_point);
        modal.find('#to_point').val(to_point);
        modal.find('#distance').val(distance);


      });

      $('#update_data').on('click', function() {
        $('#modal-loader').modal('show');
        $.ajax({
          method: "POST",
          url: "distance_update.php",
          data: {
            id: $('#id_modal').val(),
            from_point: $('#from_point').val(),
            to_point: $('#to_point').val(),
            distance: $('#distance').val(),

          },

          success: function() {
            $('#modal-loader').modal('hide');
            $('#modal-update').modal('hide');
            table.ajax.reload();
            Swal.fire({
              icon: 'success',
              title: 'distance Updated!',
              text: 'The distance has been successfully updated.',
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
              text: 'There was an error updating the distance. Please try again.',
              timer: 3000,
              timerProgressBar: true,
              showConfirmButton: false
            });
          }
        });
      });
    });
    // <!-- Delete distance Script -->

    $(document).on("click", "#delete", function() {
      var dataId = $(this).attr("data-id");

      // Show confirmation dialog using SweetAlert2
      Swal.fire({
        title: 'Are you sure?',
        text: 'Once deleted, you will not be able to recover this distance!',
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
            url: "distance_delete.php",
            data: {
              id: dataId
            },
            success: function(response) {
              var dataResult = JSON.parse(response);
              if (dataResult.statusCode == 200) {
                table.ajax.reload();
                // Show success notification
                Swal.fire({
                  icon: 'success',
                  title: 'distance Deleted!',
                  text: 'The distance has been successfully deleted.',
                  timer: 3000,
                  timerProgressBar: true,
                  showConfirmButton: false
                });
              } else {
                // Show error notification
                Swal.fire({
                  icon: 'error',
                  title: 'Deletion Failed!',
                  text: 'There was an error deleting the distance. Please try again.',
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

  });
</script>