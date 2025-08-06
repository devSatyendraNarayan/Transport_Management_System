<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");
$head1 = "employee";
$page = "cr_allotment";
include("layouts/header.php");
?>

<!-- Content Wrapper -->
<div class="content-wrapper">

  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h3 class="m-0">Operations / Create</h3>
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

  <!-- Main Content -->
  <div class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <!-- Card Header -->
            <div class="card-header border-0">

            </div>
            <!-- Card Body -->
            <div class="card-body">
              <form id="cr_allotment" autocomplete="off" method="post">
                <div class="row">
                  <!-- Column 1 -->
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="client">Client</label>
                      <select class="form-control" id="client" name="client" required>
                        <option value="">-- Select Client --</option>
                        <?php
                        $result1 = mysqli_query($conn, "SELECT id,name  FROM client WHERE is_deleted='N' AND status='Active'");
                        while ($row1 = mysqli_fetch_assoc($result1)) {
                        ?> <option value="<?= $row1['id']; ?>"><?= $row1['name']; ?></option>
                        <?php
                        }
                        ?>
                      </select>
                    </div>
                    <div class="form-group">
                      <label for="branch">Branch</label>
                      <select class="form-control" id="branch" name="branch" required>
                        <option value="">-- Select Branch --</option>
                      </select>
                    </div>
                    <div class="form-group">
                      <label for="ship_no">Ship No</label>
                      <input type="text" class="form-control" id="ship_no" name="ship_no" required>
                    </div>
                    <div class="form-group">
                      <label for="dealer_name">Dealer Name</label>
                      <input type="text" class="form-control" id="dealer_name" name="dealer_name" required>
                    </div>
                    <div class="form-group">
                      <label for="dealer_location">Dealer Location / Point</label>
                      <input type="text" class="form-control" id="dealer_location" name="dealer_location" required>
                    </div>
                  </div>

                  <!-- Column 2 -->
                  <div class="col-md-4">

                    <div class="form-group">
                      <label for="delivery_point">Delivery Point</label>
                      <select class="form-control" id="delivery_point" name="delivery_point" required>
                        <option value="">-- Select Delivery Point --</option>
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
                      <label for="chassis_no">Chassis No</label>
                      <input type="text" class="form-control" id="chassis_no" name="chassis_no" required>
                    </div>
                    <div class="form-group">
                      <label for="engine_number">Engine Number</label>
                      <input type="text" class="form-control" id="engine_number" name="engine_no" required>
                    </div>
                    <div class="form-group">
                      <label for="invoice_number">Invoice Number / STN Number</label>
                      <input type="text" class="form-control" id="invoice_number" name="invoice_no" required>
                    </div>
                    <div class="form-group">
                      <label for="invoice_date">Invoice Date / STN Date</label>
                      <input type="text" class="form-control datepicker" id="invoice_date" name="invoice_date" required>
                      <small>Date format should be (DD-MM-YYYY)</small>

                    </div>

                  </div>

                  <!-- Column 3 -->
                  <div class="col-md-4">


                    <div class="form-group">
                      <label for="model">Model</label>
                      <select class="form-control" id="model" name="model" required>
                        <option value="">-- Select Model --</option>

                      </select>
                    </div>
                    <div class="form-group">
                      <label for="lr_no">LR No</label>
                      <input type="text" class="form-control" id="lr_no" name="lr_no" required>
                    </div>
                    <div class="form-group">
                      <label for="allotment_date">Allotment Date</label>
                      <input type="text" class="form-control datepicker" id="allotment_date" name="allotment_date" required>
                      <small>Date format should be (DD-MM-YYYY)</small>

                    </div>
                  </div>
                </div>
                <!-- Align submit button to the right -->
                <div class="text-right">
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<script>
  $('#client').change(function() {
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
          // Update the Branch dropdown
          $('#branch').html(data.branches);

          // Update the Model dropdown
          $('#model').html(data.models);
        }
      });
    } else {
      // Reset both dropdowns if no client is selected
      $('#branch').html('<option value="">-- Select Branch --</option>');
      $('#model').html('<option value="">-- Select Model --</option>');
    }
  });


  $('.datepicker').datepicker({
    format: 'dd-mm-yyyy',
    autoclose: true,
    todayHighlight: true
  });




  $('#client').select2({
    width: '100%' // Adjust the width as needed
  });


  $('#branch').select2({
    width: '100%' // Adjust the width as needed
  });

  $('#model').select2({
    width: '100%' // Adjust the width as needed
  });
  $('#delivery_point').select2({
    width: '100%' // Adjust the width as needed
  });
  // Form submission
  $(document).on('submit', '#cr_allotment', function(e) {
    $('#modal-loader').modal('show');
    e.preventDefault();

    $.ajax({
      method: "POST",
      url: "cr_allotment_add.php",
      data: $(this).serialize(),
      success: function(response) {
        $('#modal-loader').modal('hide');
        $('#cr_allotment').trigger('reset');

        // Parse JSON response
        let responseData = JSON.parse(response);

        // Show success notification using SweetAlert2
        Swal.fire({
          icon: 'success',
          title: 'Allotment Saved Successfully!',
          html: `The Allotment has been added to the system.<br><br><b>Unique Code:</b> ${responseData.full_sl}<br><b>Status:</b> ${responseData.status}`,
          showCloseButton: true,
          confirmButtonText: 'OK'
        });


      },
      error: function(xhr, status, error) {
        $('#modal-loader').modal('hide');

        // Show error notification using SweetAlert2
        Swal.fire({
          icon: 'error',
          title: 'Failed to Save Allotment!',
          text: 'Please try again later.',
          timer: 3000,
          timerProgressBar: true,
          showConfirmButton: false
        });
      }
    });
  });
</script>

<?php include("layouts/footer.php"); ?>