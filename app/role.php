<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");
$head = "masters";
$head1 = "employee";
$page = "role";
include("layouts/header.php");

?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h3 class="m-0">Masters / Role / View</h3>
        </div>
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div><!-- /.content-header -->

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-header border-0">
              <div class="d-flex justify-content-between">
                Role
                <div style="float:right">
                  <a href="#" class="btn btn-success btn-sm" data-toggle="modal" data-target="#exampleModal">Add New</a>
                </div>
              </div>
            </div>

            <div class="card-body">
              <div class="alert alert-success alert-dismissible" id="success" style="display:none;">
                <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
              </div>
              <table id="example1" class="table table-bordered table-sm">
                <thead>
                  <tr>
                    <th>Sl No.</th>
                    <th>Role</th>
                    <th>Create Datetime</th>
                    <th>Edit </th>
                    <th>Delete</th>
                  </tr>
                </thead>
                <tbody id="table">

                </tbody>
              </table>

              <script type="text/javascript">
                $(document).ready(function() {
                  loaddata();
                });

                function loaddata() {
                  $('#modal-loader').modal('show');
                  $.ajax({
                    url: 'role_view.php',
                    type: 'POST',
                    dataType: 'html',
                    success: function(newContent) {
                      $('#table').html('');
                      $('#table').append(newContent);
                      $('#modal-loader').modal('hide');
                      $('#example1').DataTable();

                    }
                  });
                }
              </script>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div><!-- /.content -->
  <!-- /.content-wrapper -->
</div>




<div class="modal" id="modal-loader" style="z-index:1000000000">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body" style="z-index:1000000000">
        <img class="mx-auto d-block" src="dist/img/loader.gif" />
        <p class="text-center">Please Wait</p>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>

<div class="modal" id="exampleModal">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Role</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form class="form-horizontal" role="form" method="post" autocomplete="off" id="userForm" action="">
        <div class="modal-body">
          <div class="form-group">
            <label for="exampleInputPassword1">Role</label>
            <input type="text" name="role" class="form-control rec" id="" placeholder="Role" required>
          </div>
          <div class="form-group">
            <label for="exampleInputPassword1">Permission</label><br>
            <?php
            $getfiles = "SELECT * FROM permission_master";
            $execute = mysqli_query($conn, $getfiles);
            while ($row = mysqli_fetch_assoc($execute)) { ?>
              <input type="checkbox" name="permission_master_id[]" value="<?php echo $row['id'] ?>">&nbsp;&nbsp;&nbsp;<label for=""> <?php echo $row['name'] . "\t(" . $row['file_name'] . ")" ?> </label><br>
            <?php   }     ?>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="submit_request" onSubmit="add(event)">Submit</button>
        </div>

      </form>
    </div>
  </div>
</div>

<script>
  $(document).on('submit', '#userForm', function(e) {
    $('#modal-loader').modal('show');
    $('#submit_request').prop('disabled', true);
    e.preventDefault();
    $.ajax({
      method: "POST",
      url: "role_add.php",
      data: $(this).serialize(),
      success: function(data) {
        if (data == "yes") {
          $('#modal-loader').modal('hide');
          $('#exampleModal').modal('hide');
          $('#userForm').find('input').val('');
          $('#userForm').find('select').val('');
          loaddata();
          swal("Role Saved!", "", "success");
          $('#submit_request').prop('disabled', false);
        } else {
          alert("no");
        }
      }
    });
  });
</script>


<!-- UPATE  DATA -->
<!-- Modal Update-->
<div class="modal fade" id="modal-update">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Role</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form class="form-horizontal" role="form" method="post" autocomplete="off" id="updateForm" action="">
        <div class="modal-body">
          <input type="hidden" name="id_modal" id="id_modal" class="form-control" required>
          <!--1-->
          <div class="form-group">
            <label for="exampleInputPassword1">Role</label>
            <input type="text" name="role_modal" id="role_modal" class="form-control" required>
          </div>
          <!-- 2  -->
          <div class="form-group">
            <label for="exampleInputPassword1">Permission</label><br>
            <div id="permission_role"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary" id="update_data">Update</button>
          </div>
      </form>
    </div>
  </div>
</div>
</div>
<!-- Modal End-->
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
  $(function() {
    $('#modal-update').on('show.bs.modal', function(event) {
      var button = $(event.relatedTarget); /*Button that triggered the modal*/
      var id = button.data('id');
      var role = button.data('role');
      $.ajax({
        url: "get_all_data.php",
        type: "POST",
        data: {
          roleid: id
        },
        success: function(data) {
          $("#permission_role").html(data);
        }
      });

      // var permission_master_id = button.data('permission_master_id');
      var modal = $(this);
      modal.find('#id_modal').val(id);
      modal.find('#role_modal').val(role);
    });
  });

  $(document).on("click", "#update_data", function() {
    $('#modal-loader').modal('show');
    //   alert($('#id_modal').val());
    $.ajax({
      url: "role_update.php",
      type: "POST",
      cache: false,
      data: $('#updateForm').serialize(),
      success: function(dataResult) {
        var dataResult = JSON.parse(dataResult);
        if (dataResult.statusCode == 200) {
          $('#modal-loader').modal('hide');
          $('#modal-update').modal('hide');
          loaddata();
          swal("Role Updated!", "", "success");

          //  alert("Role Updated!", "", "success");
        }
      }
    });
  });
</script>

<!-- DELETE DATA  -->
<script>
  $(document).on("click", "#delete", function() {
    var dataId = $(this).attr("data-id");
    swal({
        title: "Are you sure?",
        text: "Once deleted, you will not be able to recover this imaginary file!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $.ajax({
            url: "role_delete.php",
            type: "POST",
            cache: false,
            data: {
              id: dataId,
            },
            success: function(dataResult) {
              var dataResult = JSON.parse(dataResult);
            }
          });

          loaddata();
          swal("Deleted Successfully!", {
            icon: "success",
          });
        } else {
          swal("Delete Action Cancelled by User!");
        }
      });
    loaddata();
  });
</script>

<?php include("layouts/footer.php"); ?>
