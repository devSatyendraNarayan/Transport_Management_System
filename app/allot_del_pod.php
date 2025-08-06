<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");
$head1 = "employee";
$page = "Completed";


// Get the ID from the URL
if (isset($_GET['id'])) {
  $id = $_GET['id'];


  $sql = "
    SELECT
      cr_allotment.*,
      client.name AS client_name,
      client.id AS client_id_no,
      client.client_identity_no AS client_identity,
      client.vendor_code AS vendor_code,
      branch.branch_name AS branch_name,
      model.model_code AS model_code,
      model.model_description AS model_description,
      model.average AS average,
      distance.distance AS distance,
      CONCAT(distance.from_point, ' - ', distance.to_point) AS delivery
    FROM cr_allotment
    INNER JOIN client ON cr_allotment.client_id = client.id
    INNER JOIN branch ON cr_allotment.branch_id = branch.id
    INNER JOIN model ON cr_allotment.model_id = model.id
    INNER JOIN distance ON cr_allotment.delivery_point_id = distance.id
    WHERE md5(cr_allotment.id) = '$id'
  ";
  $result = mysqli_query($conn, $sql);

  if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    //Allotment Employee name fetch
    $emp_sql = "SELECT id, name FROM employee WHERE id = '{$row['created_by']}'";
    $emp_result = mysqli_query($conn, $emp_sql);
    $emp_row = mysqli_fetch_assoc($emp_result);

    //FR Generation Employee name fetch
    $emp_sql1 = "SELECT id, name FROM employee WHERE id = '{$row['fr_updated_by']}'";
    $emp_result1 = mysqli_query($conn, $emp_sql1);
    $emp_row1 = mysqli_fetch_assoc($emp_result1);

    //Dispatch Employee name fetch
    $emp_sql2 = "SELECT id, name FROM employee WHERE id = '{$row['dis_updated_by']}'";
    $emp_result2 = mysqli_query($conn, $emp_sql2);
    $emp_row2 = mysqli_fetch_assoc($emp_result2);

    //Delivery & POD Employee name fetch
    $emp_sql3 = "SELECT id, name FROM employee WHERE id = '{$row['del_pod_updated_by']}'";
    $emp_result3 = mysqli_query($conn, $emp_sql3);
    $emp_row3 = mysqli_fetch_assoc($emp_result3);

    //Billing Employee name fetch
    $emp_sql4 = "SELECT id, name FROM employee WHERE id = '{$row['bill_updated_by']}'";
    $emp_result4 = mysqli_query($conn, $emp_sql4);
    $emp_row4 = mysqli_fetch_assoc($emp_result4);


?>
    <!-- Allotment View -->
    <button class="btn btn-primary btn-block text-left collapsed" data-toggle="collapse" data-target="#AllotcollapseDetails" aria-expanded="false" aria-controls="collapseDetails">
      <h5 class="mb-0 d-flex justify-content-between align-items-center">
        <span>Unique No: <?php echo htmlspecialchars($row['full_sl']); ?></span>
        <span class="badge badge-<?php echo $cl ?>">
          <?php echo $status ?>
        </span>
      </h5>
    </button>
    <div id="AllotcollapseDetails" class="collapse">
      <div class="card-body">
        <!-- Form for Viewing Details -->
        <form class="form-horizontal">
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Client</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['client_name']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Branch</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['branch_name']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Ship No</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['ship_no']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Dealer Name</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['dealer_name']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Dealer Location / Point</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['dealer_location']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Delivery Point</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['delivery']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Chassis No</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['chassis_no']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Invoice No / STN Number</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['invoice_no']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Invoice Date / STN Date</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['invoice_date']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Engine No</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['dealer_location']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Model</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['model_code']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">LR No</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['lr_no']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Allotment Date</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['allotment_date']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Created By</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($emp_row['name']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Created Date & Time</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['created_date_time']); ?>" readonly>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- 2nd FR Generation view -->
    <button type="button" class="btn mt-2 btn-<?php echo $button_color ?> btn-block text-left collapsed" id="fr_view" data-toggle="collapse" data-target="#fr_generation_view" aria-expanded="false" aria-controls="fr_generation_view">
      <h5 class="mb-0 d-flex justify-content-between align-items-center">
        <span class="text-white">FR Generation</span>
      </h5>
    </button>

    <div id="fr_generation_view" class="collapse">
      <div class="card-body">
        <!-- Form for Viewing Details -->
        <form class="form-horizontal">
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Kilometer</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['fr_km']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Average</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['fr_fuel']); ?>"
                readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Fuel Consumption</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['fr_fuel_price']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Fuel Price (per liter)</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['fr_average']); ?>"
                readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Fuel Amount</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['fr_fuel_amt']); ?>"
                readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">In-hand Diesel</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['fr_in_hand_diesel']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">In-hand Diesel Rate</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['fr_in_hand_diesel_rate']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">In-hand Diesel Total Price</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['fr_in_hand_diesel_total_price']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Pump Diesel</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['fr_pump_diesel']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Pump Rate</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['fr_pump_rate']); ?>" readonly>
            </div>
          </div>



          <?php
          $bill_client_name = $row['client_name'];
          ?>
          <input type="hidden" id="clientName" value="<?php echo $bill_client_name; ?>">
          <?php
          if (stripos($bill_client_name, 'tata') !== false) { ?>

            <div class="form-group row">
              <label class="col-sm-3 col-form-label">PF Amount</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['fr_sml_pf']); ?>"
                  readonly>
              </div>
            </div>

            <div class="form-group row">
              <label class="col-sm-3 col-form-label">ESIC Amount</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['fr_esic']); ?>"
                  readonly>
              </div>
            </div>
          <?php } ?>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Pump Total Fuel Price</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['fr_pump_total']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Toll</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['fr_toll']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Tax</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['fr_tax']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Fastag Amount</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['fr_fastag_amt']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Toll Slip Amount</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['fr_toll_slip_amt']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">TR Amount</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['fr_tr_amt']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Return Fare</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['fr_return_fare']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Driver Payment</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['fr_driver_payment']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Driver Incentive</label>
            <div class="col-sm-9">
              <?php
              // Split the values by comma
              $driverIncentRemark = explode(',', $row['driver_inc_remark']);
              $driverIncentives = explode(',', $row['fr_driver_inc']);

              // Ensure both arrays have the same length to avoid errors
              $count = min(count($driverIncentives), count($driverIncentRemark));

              // Loop through the values and create input boxes in a single row for each set
              for ($i = 0; $i < $count; $i++) {

                if (empty(trim($driverIncentRemark[$i])) && empty(trim($driverIncentives[$i]))) {

                  $driverIncentRemark[$i] = 'No data available';
                  $driverIncentives[$i] = 'No data available';
                }
                echo '<div class="form-row mb-2">';
                echo '<div class="col"><input type="text" class="form-control" value="' . htmlspecialchars(trim($driverIncentRemark[$i])) . '" readonly></div>';
                echo '<div class="col"><input type="text" class="form-control" value="' . htmlspecialchars(trim($driverIncentives[$i])) . '" readonly></div>';
                echo '</div>';
              }
              ?>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Ali Expense</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['fr_ali_expense']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Miscellaneous / Extra Expense</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['fr_misc']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">FR Generation Total</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['fr_total']); ?>"
                readonly>
            </div>
          </div>

          <?php
          $add_fr_total_amt = $row['add_fr_total_amt'];

          // Check if $add_fr_total_amt is not empty and not equal to 0
          if (!empty($add_fr_total_amt) && $add_fr_total_amt != 0) { ?>
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Additional FR Total</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($add_fr_total_amt); ?>"
                  readonly>
              </div>
            </div>
          <?php } ?>
          <?php
          $pod_damage_amt = $row['pod_damage_amt'];
          // Check if $add_fr_total_amt is not empty and not equal to 0
          if (!empty($add_fr_total_amt) && $add_fr_total_amt != 0) { ?>
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">POD Damage Amount</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($pod_damage_amt); ?>"
                  readonly>
              </div>
            </div>
          <?php } ?>
          <?php
          $pod_acc_amount = $row['pod_acc_amount'];
          // Check if $add_fr_total_amt is not empty and not equal to 0
          if (!empty($add_fr_total_amt) && $add_fr_total_amt != 0) { ?>

            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Accidental Amount</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($pod_acc_amount); ?>"
                  readonly>
              </div>
            </div>
          <?php } ?>
          <?php
                    $fr_total = $row['all_fr_total'];
                    // Check if $add_fr_total_amt is not empty and not equal to 0
                    if (!empty($fr_total) && $fr_total != 0) { ?>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label"> ALL Total</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="total_amount"
                                    value="<?php echo htmlspecialchars($row['all_fr_total']); ?>"
                                    readonly>
                            </div>
                        </div>
                    <?php } ?>


          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Updated By</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($emp_row1['name']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Updated Date & Time</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['fr_updated_date_time']); ?>" readonly>
            </div>
          </div>
        </form>
      </div>
    </div>


    <!-- 1st Dispatch Form  view-->
    <button class="btn mt-2 btn-<?php echo $button_color ?> mt-2 btn-block text-left collapsed" data-toggle="collapse" data-target="#dispatch_view" aria-expanded="false" aria-controls="dispatch_view">
      <h5 class="mb-0 d-flex justify-content-between align-items-center">
        <span class="text-white">Dispatch</span>
      </h5>
    </button>

    <div id="dispatch_view" class="collapse">
      <div class="card-body">
        <!-- Form for Viewing Details -->
        <form class="form-horizontal">
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Allotment Date</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['allot_date']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Collection Date</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['coll_date']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Marching Date</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['march_date']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Expected Delivery Date</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['exp_date_of_del']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Driver name</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['driver_name']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Driver Contact No</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['driver_contact_no']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Driver DL No</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['driver_dl_no']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Driver DL Validity</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['driver_dl_validity']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Way bill Validity</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['way_bill_validity']); ?>" readonly>
            </div>
          </div>

          <!-- <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Dispatch Status</label>
                        <div class="col-sm-9">
                          <?php
                          $status_dis = ($row['dispatch_status'] === 'in_transit') ? 'In Transit' : 'Delivered';
                          ?>
                          <input type="text" class="form-control" value="<?php echo htmlspecialchars($status_dis); ?>" readonly>
                        </div>
                      </div> -->
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Updated By</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($emp_row2['name']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Updated Date & Time</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['dis_updated_date_time']); ?>" readonly>
            </div>
          </div>
        </form>
      </div>
    </div>


    <!-- Delivery & POD  Form filling -->
    <?php

    if ($row['status'] == 'Pending_with_Delivery_&_POD' || $row['status'] == 'Pending_due_to_accident') {
      $button_color = 'warning';
    ?>
      <button class="btn btn-<?php echo $button_color ?> mt-2 btn-block text-left collapsed" data-toggle="collapse" data-target="#del&podAdd" aria-expanded="true" aria-controls="del&podAdd">
        <h5 class="mb-0 d-flex justify-content-between align-items-center">
          <span class="text-white">Delivery & POD</span>
        </h5>
      </button>
      <!-- Delivery & POD Form Filling -->
      <div id="del&podAdd" class="collapse show">
        <div class="card-body">

          <form id="delpodForm" method="post" autocomplete="off">

            <input type="hidden" name="id" id="delpod_id" value="<?= $row['id']; ?>">
            <div id="accDisabled">
              <div id="accDisabled1">
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>POD Received</label>
                      <?php if (!empty($row['pod_received'])) { ?>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="podReceived" id="podReceived1" value="Y" <?php echo ($row['pod_received'] === 'Y') ? 'checked' : ''; ?>>
                          <label class="form-check-label" for="podReceived1">Yes</label>
                        </div>

                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="podReceived" id="podReceived2" value="N" <?php echo ($row['pod_received'] === 'N') ? 'checked' : ''; ?>>
                          <label class="form-check-label" for="podReceived2">No</label>
                        </div>

                      <?php } else { ?>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="podReceived" id="podReceived1" value="Y">
                          <label class="form-check-label" for="podReceived1">
                            Yes
                          </label>
                        </div>

                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="podReceived" id="podReceived2" value="N">
                          <label class="form-check-label" for="podReceived2">
                            No
                          </label>
                        </div>
                      <?php } ?>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="reach_date">Reach Date</label>
                      <?php if (!empty($row['reach_date'])) { ?>
                        <input type="text" class="form-control datepicker" id="reach_date" name="reach_date" value="<?php echo htmlspecialchars($row['reach_date']); ?>" required>
                        <small>Date format should be (DD-MM-YYYY)</small>

                      <?php } else { ?>
                        <input type="text" class="form-control datepicker" id="reach_date" name="reach_date" required>
                        <small>Date format should be (DD-MM-YYYY)</small> <?php } ?>

                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="delivery_date">Delivery Date</label>
                      <?php if (!empty($row['delivery_date'])) { ?>
                        <input type="text" class="form-control datepicker" id="delivery_date" name="delivery_date" value="<?php echo htmlspecialchars($row['delivery_date']); ?>" required>
                        <small>Date format should be (DD-MM-YYYY)</small>

                      <?php } else { ?>
                        <input type="text" class="form-control datepicker" id="delivery_date" name="delivery_date" required>
                        <small>Date format should be (DD-MM-YYYY)</small>
                      <?php } ?>

                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="driver_name">POD Date</label>
                      <?php if (!empty($row['pod_date'])) { ?>
                        <input type="text" class="form-control datepicker" id="pod_date" name="pod_date" value="<?php echo htmlspecialchars($row['pod_date']); ?>" required>
                        <small>Date format should be (DD-MM-YYYY)</small>

                      <?php } else { ?>
                        <input type="text" class="form-control datepicker" id="pod_date" name="pod_date" required>
                        <small>Date format should be (DD-MM-YYYY)</small>
                      <?php } ?>

                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="driver_contact">POD Remarks</label>
                      <?php if (!empty($row['pod_remarks'])) { ?>
                        <input type="text" class="form-control" id="pod_remarks" name="pod_remarks" value="<?php echo htmlspecialchars($row['pod_remarks']); ?>" required>

                      <?php } else { ?>
                        <input type="text" class="form-control" id="pod_remarks" name="pod_remarks" required>

                      <?php } ?>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="driver_dl_no">POD Damage Amount</label>
                      <?php if (!empty($row['pod_damage_amt'])) { ?>
                        <input type="number" class="form-control" id="pod_damage_amt" name="pod_damage_amt" value="<?php echo htmlspecialchars($row['pod_damage_amt']); ?>" required>

                      <?php } else { ?>
                        <input type="number" class="form-control" id="pod_damage_amt" name="pod_damage_amt" required>

                      <?php } ?>
                    </div>
                  </div>


                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="pod_del_on_time_&_delay">Delivery</label>
                      <select class="form-control" id="pod_del_on_time_delay" name="pod_del_on_time_delay" onchange="toggleDelayInput()">
                        <option value="">-- Select Delivery --</option>
                        <option value="on_time" <?php echo !empty($row['pod_del_on_time_delay']) && $row['pod_del_on_time_delay'] === 'on_time' ? 'selected' : ''; ?>>
                          On Time
                        </option>
                        <option value="delay" <?php echo !empty($row['pod_del_on_time_delay']) && $row['pod_del_on_time_delay'] === 'delay' ? 'selected' : ''; ?>>
                          Delay
                        </option>
                      </select>
                    </div>

                    <div class="form-group" id="delayInputGroup" style="display: none;">
                      <label for="pod_no_of_days">No. of days</label>

                      <?php if (!empty($row['pod_how_much_amt'])) { ?>
                        <input type="number" class="form-control" id="pod_no_of_days" name="pod_no_of_days" value="<?php echo htmlspecialchars($row['pod_no_of_days']); ?>">

                      <?php } else { ?>
                        <input type="number" class="form-control" id="pod_no_of_days" name="pod_no_of_days" placeholder="Enter no. of days">
                      <?php } ?>
                    </div>
                  </div>
                </div>
              </div>
              <h5 class="mt-4 font-weight-bold">Additional FR</h5>
              <div class="row">
                <div class="col">
                  <div class="form-group">
                    <!-- <div id="addedFieldsContainer" class="mb-3"></div> -->
                    <!-- Check if there are existing values -->
                    <?php if (!empty($row['pod_for_what']) || !empty($row['pod_how_much_amt'])) : ?>
                      <!-- Container to hold the dynamically added fields -->
                      <div id="addedFieldsContainer" class="mb-3">
                        <?php
                        // Split the existing values into arrays
                        $addFr_forWhat = explode(',', $row['pod_for_what']);
                        $addFr_how_much_amt = explode(',', $row['pod_how_much_amt']);


                        for ($i = 0; $i < count($addFr_forWhat); $i++) :
                          $for_what = htmlspecialchars(trim($addFr_forWhat[$i]));
                          $how_much_amt = htmlspecialchars(trim($addFr_how_much_amt[$i]));
                        ?>
                          <div class="d-flex align-items-center mb-3">
                            <div class="mr-3 col-6">
                              <label class="mb-1">For What</label>
                              <div class="input-group">

                                <textarea class="form-control" rows="1" required><?php echo $for_what; ?></textarea>
                              </div>
                            </div>
                            <div class="mr-3">
                              <label class="mb-1">How much amount</label>
                              <div class="input-group">
                                <input type="number" class="form-control" value="<?= $how_much_amt ?>" style="width: 200px;">
                                <div class="input-group-append">
                                  <button class="btn btn-danger removeBtn" type="button" data-id="<?= $id ?>" data-for-what="<?= htmlspecialchars(trim($for_what)) ?>" data-how-much="<?= htmlspecialchars(trim($how_much_amt)) ?>">
                                    <i class="fa fa-trash"></i> Remove
                                  </button>
                                </div>
                              </div>
                            </div>
                          </div>
                        <?php endfor; ?>
                      </div>
                    <?php endif; ?>


                    <!-- Input fields with Add button -->
                    <div id="addedFieldsContainer" class="mb-3">
                    </div>
                    <div id="addedFieldsContainer1" class="d-flex add_fr_item align-items-center">

                      <!-- Container for "For What" input -->
                      <div class="mr-3 col-6">
                        <label for="addFR_For_what_Input" class="mb-1">For What</label>
                        <div class="input-group">

                          <textarea class="form-control" id="addFR_For_what_Input" name="addFR_For_what_Input" rows="1" placeholder="For What"></textarea>

                        </div>
                      </div>

                      <!-- Container for "How much amount" input -->
                      <div class="mr-3">
                        <label for="addFR_how_much_amt" class="mb-1">How much amount</label>
                        <div class="input-group">
                          <input type="number" class="form-control" id="addFR_how_much_amt" placeholder="How much Amount" style="width: 200px;">
                          <div class="input-group-append">
                            <button class="btn btn-success" type="button" id="addFRBtn">
                              <i class="fa fa-plus"></i> Add
                            </button>
                          </div>
                        </div>
                      </div>
                      <div class="mr-3">
                        <label for="add_fr_total_amt" class="mb-1">Total</label>
                        <div class="input-group">
                          <input type="text" class="form-control" id="add_fr_total_amt" placeholder="Total" style="width: 200px;" readonly>
                        </div>
                      </div>
                      <input type="hidden" name="id" id="pre_fr_total" value="<?php echo htmlspecialchars($row['fr_total']); ?>">

                    </div>
                  </div>
                </div>
              </div>
            </div>
        </div>
        <script>
          $(document).ready(function() {
            // Restrict input of commas in the specified textareas and inputs
            $('#addFR_For_what_Input, #addFR_how_much_amt').on('keydown', function(event) {
              if (event.key === ',') {
                event.preventDefault();
              }
            });
          });
        </script>

        <h5 class=" font-weight-bold d-inline">Accidental Case</h5>
        <div class="row align-items-center">
          <div class="col-md-4">
            <div class="form-group">
              <?php if (!empty($row['pod_accident'])) { ?>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="pod_accident" id="pod_accident1" value="Y" <?php echo ($row['pod_accident'] === 'Y') ? 'checked' : ''; ?>>
                  <label class="form-check-label" for="pod_accident1">Yes</label>
                </div>

                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="pod_accident" id="pod_accident2" value="N" <?php echo ($row['pod_accident'] === 'N') ? 'checked' : ''; ?>>
                  <label class="form-check-label" for="pod_accident2">No</label>
                </div>

              <?php } else { ?>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="pod_accident" id="pod_accident1" value="Y">
                  <label class="form-check-label" for="pod_accident1">Yes</label>
                </div>

                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="pod_accident" id="pod_accident2" value="N" checked>
                  <label class="form-check-label" for="pod_accident2">No</label>
                </div>
              <?php } ?>
            </div>
          </div>
        </div>

        <!-- Accident Details Section -->
        <div id="accidentDetails" style="display: none;">
          <div id="accidentFields">
            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label for="pod_acc_date">Accident Date</label>
                  <?php if (!empty($row['pod_acc_date'])) { ?>
                    <input type="text" class="form-control datepicker" id="pod_acc_date" name="pod_acc_date" value="<?php echo htmlspecialchars($row['pod_acc_date']); ?>">
                  <?php } else { ?>
                    <input type="text" class="form-control datepicker" id="pod_acc_date" name="pod_acc_date">
                  <?php } ?>
                  <small>Date format should be (DD-MM-YYYY)</small>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="pod_acc_description">Accident Description</label>
                  <?php if (!empty($row['pod_acc_description'])) { ?>
                    <!-- Place the value inside the opening and closing tags -->
                    <textarea class="form-control" id="pod_acc_description" name="pod_acc_description" rows="3"><?php echo htmlspecialchars($row['pod_acc_description']); ?></textarea>
                  <?php } else { ?>
                    <textarea class="form-control" id="pod_acc_description" name="pod_acc_description" rows="3"></textarea>
                  <?php } ?>
                </div>
              </div>



              <div class="col-md-4">
                <div class="form-group">
                  <label for="pod_acc_remarks">Remarks</label>
                  <?php if (!empty($row['pod_acc_remarks'])) { ?>
                    <!-- Place the value inside the opening and closing tags -->
                    <textarea class="form-control" id="pod_acc_remarks" name="pod_acc_remarks" rows="3"><?php echo htmlspecialchars($row['pod_acc_remarks']); ?></textarea>
                  <?php } else { ?>
                    <textarea class="form-control" id="pod_acc_remarks" name="pod_acc_remarks" rows="3"></textarea>
                  <?php } ?>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label for="pod_acc_amount">Accidental Amount</label>
                  <?php if (!empty($row['pod_acc_amount'])) { ?>
                    <input type="number" class="form-control" id="pod_acc_amount" name="pod_acc_amount" value="<?php echo htmlspecialchars($row['pod_acc_amount']); ?>">
                  <?php } else { ?>
                    <input type="number" class="form-control" id="pod_acc_amount" name="pod_acc_amount">
                  <?php } ?>
                </div>
              </div>
            </div>
          </div>
          <div class="row">



            <div class="col-md-4">
              <div class="form-group">
                <label for="pod_acc_close">Accident Close Date</label>
                <div class="form-group">
                  <?php if (!empty($row['pod_acc_close'])) { ?>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="pod_acc_close" id="pod_acc_close1" value="Y" <?php echo ($row['pod_acc_close'] === 'Y') ? 'checked' : ''; ?>>
                      <label class="form-check-label" for="pod_acc_close1">Yes</label>
                    </div>

                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="pod_acc_close" id="pod_acc_close2" value="N" <?php echo ($row['pod_acc_close'] === 'N') ? 'checked' : ''; ?>>
                      <label class="form-check-label" for="pod_acc_close2">No</label>
                    </div>

                  <?php } else { ?>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="pod_acc_close" id="pod_acc_close1" value="Y">
                      <label class="form-check-label" for="pod_acc_close1">Yes</label>
                    </div>

                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="pod_acc_close" id="pod_acc_close2" value="N">
                      <label class="form-check-label" for="pod_acc_close2">No</label>
                    </div>
                  <?php } ?>
                </div>

                <?php if (!empty($row['pod_acc_close_date'])) { ?>
                  <input type="text" class="form-control datepicker" id="pod_acc_close_date" name="pod_acc_close_date" value="<?php echo htmlspecialchars($row['pod_acc_close_date']); ?>">
                <?php } else { ?>
                  <input type="text" class="form-control datepicker" id="pod_acc_close_date" name="pod_acc_close_date">
                <?php } ?>
                <small>Date format should be (DD-MM-YYYY)</small>

              </div>
            </div>
          </div>
        </div>

      </div>
      <div class=" text-right">
        <button type="submit" class="btn btn-primary" id="delpod_update_data">Submit</button>
      </div>
      </form>
      </div>
    <?php
    }
    ?>

    <script>
      $('.datepicker').datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true,
        todayHighlight: true
      });

      function toggleDelayInput() {
        var deliveryType = $('#pod_del_on_time_delay').val();
        var delayInputGroup = $('#delayInputGroup');
        var podNoOfDays = $('#pod_no_of_days');

        if (deliveryType === 'delay') {

          delayInputGroup.show();
          podNoOfDays.prop('required', true);
        } else {

          delayInputGroup.hide();
          podNoOfDays.prop('required', false).val('');
        }
      }

      // Initial call to set the state on page load based on the current selected value
      toggleDelayInput();

      $(document).ready(function() {
        // Change event listener for the delivery dropdown
        $('#pod_del_on_time_delay').change(function() {
          toggleDelayInput();
        });

        $('input[name="podReceived"]').change(function() {

          if ($(this).val() === 'Y') {


            $('#accDisabled1').find('#pod_date').prop('disabled', false).attr('required', true);

          } else if ($(this).val() === 'N') {
            $('#accDisabled1').find('#pod_date').prop('disabled', false).removeAttr('required');
          }
        });
        $('input[name="podReceived"]:checked').trigger('change');


        console.log('pod_accident:', $('input[name="pod_accident"]').val());
        console.log('pod_acc_close:', $('input[name="pod_acc_close"]').val());
        $('input[name="pod_accident"]').change(function() {
          if ($(this).val() === 'Y') {
            console.log('New value1:', $(this).val());
            $('#accidentDetails').show();
            $('#accDisabled').addClass('disabled-div');

            $('#accidentFields').find('input, select, textarea').not('#pod_date, #pod_no_of_days').each(function() {
              $(this).prop('disabled', false).attr('required', 'required');
            });
            $('#accDisabled1').find('input, select, textarea').not('#pod_date, #pod_no_of_days').each(function() {
              $(this).prop('disabled', true).removeAttr('required');
            });

          } else if ($(this).val() === 'N') {

            $('#accidentDetails').hide();
            $('#accDisabled').removeClass('disabled-div');
            $('#accidentFields').find('input, select, textarea').not('#pod_date, #pod_no_of_days').each(function() {
              $(this).prop('disabled', true).removeAttr('required');
            });
            $('#accDisabled1').find('input, select, textarea').not('#pod_date, #pod_no_of_days').each(function() {
              $(this).prop('disabled', false).attr('required', 'required');
            });
          }
        });


        $('input[name="pod_acc_close"]').change(function() {
          if ($(this).val() === 'Y') {
            $('#accDisabled').removeClass('disabled-div');
            $('#pod_acc_close_date').prop('disabled', false).attr('required', 'required');
            $('#accDisabled1').find('input, select, textarea').not('#pod_date, #pod_no_of_days').each(function() {
              $(this).prop('disabled', false).attr('required', 'required');
            });
          } else if ($(this).val() === 'N') {

            $('#accDisabled').addClass('disabled-div');
            $('#pod_acc_close_date').prop('disabled', true).removeAttr('required');

            $('#accDisabled1').find('input, select, textarea').not('#pod_date, #pod_no_of_days').each(function() {
              $(this).prop('disabled', true).removeAttr('required');
            });
          }
        });

        $('input[name="pod_accident"]:checked').trigger('change');
        $('input[name="pod_acc_close"]:checked').trigger('change');



        function isPartiallyFilled() {
          let forWhatValue = $('#addFR_For_what_Input').val().trim();
          let howMuchValue = $('#addFR_how_much_amt').val().trim();
          return (forWhatValue !== '' && howMuchValue !== '') || (forWhatValue !== '' && howMuchValue === '') || (forWhatValue === '' && howMuchValue !== '');
        }
        $('#delpodForm').submit(function(e) {
          // $('#delpod_update_data').on('click', function(e) {
          e.preventDefault();
          $('#modal-loader').modal('show');
          if (isPartiallyFilled()) {
            $('#modal-loader').modal('hide');
            Swal.fire({
              icon: 'warning',
              title: 'Incomplete!',
              text: 'Please add before submitting.',
              showConfirmButton: true
            });
            return;
          }
          const podForWhatArray = $('#addedFieldsContainer  textarea[name="addFR_For_what_Input"]').map(function() {
            return $(this).val();
          }).get().join(',');
          console.log("For What: " + podForWhatArray);
          const podHowMuchAmtArray = $('#addedFieldsContainer input[type="number"]').map(function() {
            return $(this).val();
          }).get().join(',');
          var podDelivery = $('#pod_del_on_time_delay').val();
          var podReceived = $('input[name="podReceived"]:checked').val();
          var podNoOfDays = $('#pod_no_of_days').val() || 0;
          var add_fr_how_much_total = $('#add_fr_total_amt').val() || 0;
          var pod_accident = $('input[name="pod_accident"]:checked').val();
          var pod_acc_close = $('input[name="pod_acc_close"]:checked').val();

          var pre_fr_total= parseFloat($('#pre_fr_total').val()) || 0;
          var podDamageAmt = parseFloat($('#pod_damage_amt').val()) || 0;
          var podHowMuchAmt = parseFloat($('#add_fr_total_amt').val()) || 0;
          var podAccidentAmt = parseFloat($('#pod_acc_amount').val()) || 0;


          if (pre_fr_total > 0 || podDamageAmt > 0 || podHowMuchAmt > 0 || podAccidentAmt > 0) {
            var all_fr_total = podDamageAmt + podHowMuchAmt + podAccidentAmt + pre_fr_total;


            console.log('Total Amount:', all_fr_total);
          } else {
            console.log('No amounts to calculate.');
          }

          $.ajax({
            method: "POST",
            url: "delpod_add.php",
            data: {
              id: $('#delpod_id').val(),
              pod_received: podReceived,
              reach_date: $('#reach_date').val(),
              delivery_date: $('#delivery_date').val(),
              pod_date: $('#pod_date').val(),
              pod_remarks: $('#pod_remarks').val(),
              pod_damage_amt: $('#pod_damage_amt').val(),
              pod_for_what: podForWhatArray,
              pod_how_much_amt: podHowMuchAmtArray,
              pod_del_on_time_delay: podDelivery,
              pod_no_of_days: podNoOfDays,
              add_fr_total_amt: add_fr_how_much_total,

              pod_accident: pod_accident,
              pod_acc_date: $('#pod_acc_date').val(),
              pod_acc_remarks: $('#pod_acc_remarks').val(),
              pod_acc_description: $('#pod_acc_description').val(),
              pod_acc_amount: $('#pod_acc_amount').val(),
              pod_acc_close: pod_acc_close,
              pod_acc_close_date: $('#pod_acc_close_date').val(),
              all_fr_total:all_fr_total

            },
            success: function(response) {
              $('#modal-loader').modal('hide');

              console.log('Raw response:', response);
              let responseData = JSON.parse(response);
              Swal.fire({
                icon: 'success',
                title: 'Delivery & POD Updated Successfully!',
                html: `The Delivery & POD has been updated to the system.<br><br><b>Status:</b> ${responseData.status}`,
                showCloseButton: true,
                confirmButtonText: 'OK'
              }).then((result) => {
                if (result.isConfirmed) {
                  window.location.href = `${window.location.origin}/ggr_transport/app/cr_allotment_view.php?status=a181a603769c1f98ad927e7367c7aa51`;
                }
              });
            },
            error: function(jqXHR, textStatus, errorThrown) {
              $('#modal-loader').modal('hide');
              console.error("Error details:", textStatus, errorThrown);
              Swal.fire({
                icon: 'error',
                title: 'Update Failed!',
                text: 'There was an error updating the Delivery & POD. Please try again.',
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false
              });
            }
          });
        });
        $('#addFRBtn').on('click', function() {

          const forWhatValue = $('#addFR_For_what_Input').val();
          const howMuchValue = $('#addFR_how_much_amt').val();
          console.log(forWhatValue);
          console.log(howMuchValue);

          // Check if both fields are filled
          if (forWhatValue.trim() === '' || howMuchValue.trim() === '') {
            Swal.fire({
              icon: 'warning',
              title: 'Missing Information',
              text: 'Please fill out both fields before adding.',
              confirmButtonText: 'OK'
            });
            return;
          }

          // Clear input fields after retrieving values
          $('#addFR_For_what_Input').val('');
          $('#addFR_how_much_amt').val('');

          // Create a new row of input fields with a remove button
          const newFieldRow = `
                                      <div class="d-flex align-items-center mb-3">
                             <div class="mr-3 col-6">
                      <label class="mb-1">For What</label>
                     <div class="input-group">
                      <textarea class="form-control" name="addFR_For_what_Input" rows="1" required>${forWhatValue}</textarea>
                            </div>
                              </div>
                              <div class="mr-3">
                              <label class="mb-1">How much amount</label>
                              <div class="input-group">
                              <input type="number" class="form-control" value="${howMuchValue}"  style="width: 200px;">
                                 <div class="input-group-append">
                                   <button class="btn btn-danger removeBtn" type="button">
                                         <i class="fa fa-trash"></i> Remove
                                        </button>
                                    </div>
                                             </div>
                                          </div>
                                  </div>
                                `;
          // Append the new row to the top of the added fields container
          $('#addedFieldsContainer').prepend(newFieldRow);
          addFrTotal();
        });

        // Remove button click handler (uses event delegation)
        $('#addedFieldsContainer').on('click', '.removeBtn', function() {
          // Get the current row and values
          const row = $(this).closest('.d-flex'); // Cache the row element to avoid re-querying
          const forWhatValue = row.find('input[type="text"]').val();
          const howMuchValue = row.find('input[type="number"]').val();
          const id = "<?= $id ?>"; // Assuming this PHP variable is defined elsewhere

          // Show SweetAlert2 confirmation dialog
          Swal.fire({
            title: 'Are you sure?',
            text: `Do you want to remove this entry: ${forWhatValue} with amount ${howMuchValue}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Remove it!',
            cancelButtonText: 'No, Keep it',
            reverseButtons: true // Reverse order of buttons
          }).then((result) => {
            if (result.isConfirmed) {
              // User confirmed, make AJAX request to remove the entry
              $.ajax({
                method: "POST",
                url: "remove_entry.php",
                data: {
                  id: id, // Pass the ID
                  pod_for_what: forWhatValue,
                  pod_how_much_amt: howMuchValue
                },
                success: function(response) {
                  const data = JSON.parse(response);
                  if (data.success) {
                    // Remove the row from the DOM
                    row.remove(); // Use cached row element to remove
                    addFrTotal(); // Recalculate the total after removal

                    // Display success message
                    Swal.fire({
                      icon: 'success',
                      title: 'Removed!',
                      text: 'The entry has been removed successfully.'
                    });
                  } else {
                    // Error removing the entry
                    Swal.fire({
                      icon: 'error',
                      title: 'Error',
                      text: 'Error removing entry. Please try again.'
                    });
                  }
                },
                error: function(xhr, status, error) {
                  console.error(error);
                  Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error removing entry. Please try again.'
                  });
                }
              });
            } else if (result.dismiss === Swal.DismissReason.cancel) {
              // User cancelled, do nothing
              Swal.fire({
                icon: 'info',
                title: 'Cancelled',
                text: 'The entry is not removed.'
              });
            }
          });
        });

      });





      // Function to update the total
      function addFrTotal() {
        var total = 0;

        // Iterate through all "How Much Amount" fields within the #addedFieldsContainer
        $('#addedFieldsContainer input[type="number"]').each(function() {
          var value = parseFloat($(this).val()) || 0;
          total += value; // Add value to total
        });

        // Include the new "How Much Amount" input before it's added to the container
        // var newInputValue = parseFloat($('#addFR_how_much_amt').val()) || 0;
        // total += newInputValue;

        // Update the total field with the calculated total
        $('#add_fr_total_amt').val(total.toFixed(2)); // Assuming 'add_fr_total_amt' is the ID of the total input field
      }

      // Update total on input change in any "How Much Amount" field within the container
      $(document).on('input', '#addedFieldsContainer input[type="number"]', function() {
        addFrTotal();
      });

      // Update total when typing into the new "How Much Amount" input field before adding
      $('#addFR_how_much_amt').on('input', function() {
        addFrTotal();
      });

      // Initial total calculation on page load (in case there are pre-filled values)
      $(document).ready(function() {
        addFrTotal();
      });
    </script>


<?php } else {
    echo "<div class='alert alert-danger'>No record found with ID: {$id}</div>";
  }
} else {
  echo "<div class='alert alert-danger'>Invalid ID</div>";
} ?>