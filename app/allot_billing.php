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
    <button class="btn btn-primary btn-block text-left collapsed" data-toggle="collapse" data-target="#AllotcollapseDetails"
      aria-expanded="false" aria-controls="collapseDetails">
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
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['client_name']); ?>"
                readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Branch</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['branch_name']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Ship No</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['ship_no']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Dealer Name</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['dealer_name']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Dealer Location / Point</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['dealer_location']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Delivery Point</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['delivery']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Chassis No</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['chassis_no']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Invoice No / STN Number</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['invoice_no']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Invoice Date / STN Date</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['invoice_date']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Engine No</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['dealer_location']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Model</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['model_code']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">LR No</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['lr_no']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Allotment Date</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['allotment_date']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Created By</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($emp_row['name']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Created Date & Time</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['created_date_time']); ?>" readonly>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- 3rd  FR Generation view -->
    <button type="button" class="btn mt-2 btn-<?php echo $button_color ?> btn-block text-left collapsed" id="fr_view"
      data-toggle="collapse" data-target="#fr_generation_view" aria-expanded="false" aria-controls="fr_generation_view">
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

    <!-- Dispatch Form  view-->
    <button class="btn mt-2 btn-<?php echo $button_color ?> mt-2 btn-block text-left collapsed" data-toggle="collapse"
      data-target="#dispatch_view" aria-expanded="false" aria-controls="dispatch_view">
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
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['allot_date']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Collection Date</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['coll_date']); ?>"
                readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Marching Date</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['march_date']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Expected Delivery Date</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['exp_date_of_del']); ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Driver name</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['driver_name']); ?>"
                readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Driver Contact No</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['driver_contact_no']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Driver DL No</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['driver_dl_no']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Driver DL Validity</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['driver_dl_validity']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Way bill Validity</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['way_bill_validity']); ?>" readonly>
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
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($emp_row2['name']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Updated Date & Time</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['dis_updated_date_time']); ?>" readonly>
            </div>
          </div>
        </form>
      </div>
    </div>
    <!-- Delivery & POD Form  view-->
    <button class="btn mt-2 btn-<?php echo $button_color ?> mt-2 btn-block text-left collapsed" data-toggle="collapse"
      data-target="#delpod_view" aria-expanded="false" aria-controls="delpod_view">
      <h5 class="mb-0 d-flex justify-content-between align-items-center">
        <span class="text-white">Delivery & POD</span>
      </h5>
    </button>

    <div id="delpod_view" class="collapse">
      <div class="card-body">
        <!-- Form for Viewing Details -->
        <form class="form-horizontal">
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">POD Received</label>
            <div class="col-sm-9">
              <?php
              if ($row['pod_received'] === 'Y') {
                $pod_received = "Yes";
              } else {
                $pod_received = "No";
              }
              ?>
              <input type="text" class="form-control" value="<?php echo $pod_received; ?>" readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Reach Date</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['reach_date']); ?>"
                readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Delivery Date</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['delivery_date']); ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">POD Date</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['pod_date']); ?>"
                readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">POD Remarks</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['pod_remarks']); ?>"
                readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">POD Damage Amount</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['pod_damage_amt']); ?>" readonly>
            </div>
          </div>



          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Additional FR</label>
            <div class="col-sm-9">
              <?php
              // Split the values by comma
              $driverIncentRemark = explode(',', $row['pod_for_what']);
              $driverIncentives = explode(',', $row['pod_how_much_amt']);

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
            <label class="col-sm-3 col-form-label">Delivery</label>
            <div class="col-sm-9">
              <?php
              $status_dis = ($row['pod_del_on_time_delay'] === 'on_time') ? 'On Time' : 'Delay';
              ?>
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($status_dis); ?>"
                readonly>
            </div>
          </div>
          <?php if ($row['pod_del_on_time_delay'] === 'delay') { ?>
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">No. of days</label>
              <div class="col-sm-9">
                <input type="text" class="form-control"
                  value="<?php echo htmlspecialchars($row['pod_no_of_days']); ?>" readonly>
              </div>
            </div>
          <?php } ?>

          <?php
          $accident = ($row['pod_accident'] === 'Y') ? 'Y' : 'N';
          if ($accident === 'Y') { ?>
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Accident Date</label>
              <div class="col-sm-9">
                <input type="text" class="form-control"
                  value="<?php echo htmlspecialchars($row['pod_acc_date']); ?>" readonly>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Accident Remarks</label>
              <div class="col-sm-9">
                <input type="text" class="form-control"
                  value="<?php echo htmlspecialchars($row['pod_acc_remarks']); ?>" readonly>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Accident Description</label>
              <div class="col-sm-9">
                <input type="text" class="form-control"
                  value="<?php echo htmlspecialchars($row['pod_acc_description']); ?>" readonly>
              </div>
            </div>

            <div class="form-group row">
            <label class="col-sm-3 col-form-label">Accidental Amount</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['pod_acc_amount']); ?>" readonly>
            </div>
          </div>

            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Accident Close Date</label>
              <div class="col-sm-9">
                <input type="text" class="form-control"
                  value="<?php echo htmlspecialchars($row['pod_acc_close_date']); ?>" readonly>
              </div>
            </div>


          <?php } ?>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Updated By</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" value="<?php echo htmlspecialchars($emp_row3['name']); ?>"
                readonly>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Updated Date & Time</label>
            <div class="col-sm-9">
              <input type="text" class="form-control"
                value="<?php echo htmlspecialchars($row['del_pod_updated_date_time']); ?>" readonly>
            </div>
          </div>
        </form>
      </div>
    </div>


    <!-- Billing Form -->
    <?php

    if ($row['status'] == 'Pending_with_Billing') {
      $button_color = 'warning';
      $bill_client_name = $row['client_name'];
      if (stripos($bill_client_name, 'tata') !== false) { ?>

        <button class="btn btn-<?php echo $button_color ?> mt-2 btn-block text-left collapsed" data-toggle="collapse"
          data-target="#Tata_billingAdd" aria-expanded="true" aria-controls="Tata_billingAdd">
          <h5 class="mb-0 d-flex justify-content-between align-items-center">
            <span class="text-white">Billing</span>
          </h5>
        </button>
        <!-- Billing Form Filling -->
        <div id="Tata_billingAdd" class="collapse show">
          <div class="card-body">
            <form id="tatabillingForm" method="post" autocomplete="off">
              <input type="hidden" name="id" id="billing_id" value="<?= $row['id']; ?>">
              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_company_code">Company Code</label>
                    <?php if (!empty($row['bill_company_code'])) { ?>
                      <input type="text" class="form-control" id="bill_company_code" name="bill_company_code"
                        value="<?php echo htmlspecialchars($row['bill_company_code']); ?>" required>

                    <?php } else { ?>
                      <input type="text" class="form-control" id="bill_company_code" name="bill_company_code"
                        required>
                    <?php } ?>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_financial_year">Financial Year</label>
                    <?php if (!empty($row['bill_financial_year'])) { ?>
                      <input type="number" class="form-control" id="bill_financial_year" name="bill_financial_year"
                        value="<?php echo htmlspecialchars($row['bill_financial_year']); ?>" required>
                      <small>Financial format should be (YYYY - YYYY)</small>

                    <?php } else { ?>
                      <input type="number" class="form-control" id="bill_financial_year" name="bill_financial_year"
                        required>
                      <small>Financial format should be (YYYY - YYYY)</small>

                    <?php } ?>
                  </div>
                </div>
                <!-- Auto filled -->
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_invoice_no">Invoice No / STN Number</label>
                    <input type="text" class="form-control" id="bill_invoice_no" name="bill_invoice_no"
                      value="<?php echo htmlspecialchars($row['invoice_no']); ?>" readonly>
                  </div>
                </div>

              </div>
              <!-- Auto filled -->

              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_chassis_no">Chassis No.</label>
                    <input type="text" class="form-control" id="bill_chassis_no" name="bill_chassis_no"
                      value="<?php echo htmlspecialchars($row['chassis_no']); ?>" readonly>
                  </div>
                </div>
                <!-- Auto filled -->

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_vendor_code">Vendor Code</label>
                    <input type="text" class="form-control" id="bill_vendor_code" name="bill_vendor_code"
                      value="<?php echo htmlspecialchars($row['vendor_code']); ?>" readonly>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="shipment_date">Shipment Date</label>
                    <input type="text" class="form-control datepicker" id="shipment_date"
                      value="<?= htmlspecialchars($row['shipment_date'] ?? '') ?>">
                    <small>Date format should be (DD-MM-YYYY)</small>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_billing_rmk">Bill Remarks</label>
                    <input type="text" class="form-control" id="bill_billing_rmk"
                      value="<?= htmlspecialchars($row['bill_billing_rmk'] ?? '') ?>" required>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_bill_no">Bill No.</label>
                    <input type="text" class="form-control" id="bill_bill_no"
                      value="<?= htmlspecialchars($row['bill_bill_no'] ?? '') ?>" required>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_billing_date">Bill Date</label>
                    <input type="text" class="form-control datepicker" id="bill_billing_date"
                      value="<?= htmlspecialchars($row['bill_billing_date'] ?? '') ?>" required>
                    <small>Date format should be (DD-MM-YYYY)</small>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-4">

                  <div class="form-group">

                    <label for="bill_gr_no">GR No.</label>
                    <input type="text" class="form-control" id="bill_gr_no"
                      value="<?= htmlspecialchars($row['bill_gr_no'] ?? '') ?>" required>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_gr_date">GR Date</label>
                    <input type="text" class="form-control datepicker" id="bill_gr_date"
                      value="<?= htmlspecialchars($row['bill_gr_date'] ?? '') ?>" required>
                    <small>Date format should be (DD-MM-YYYY)</small>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_from_code">From Code</label>
                    <input type="text" class="form-control" id="bill_from_code"
                      value="<?= htmlspecialchars($row['bill_from_code'] ?? '') ?>" required>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_from_name">From Name</label>
                    <input type="text" class="form-control" id="bill_from_name"
                      value="<?= htmlspecialchars($row['bill_from_name'] ?? '') ?>" required>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_to_code">To Code</label>
                    <input type="text" class="form-control" id="bill_to_code"
                      value="<?= htmlspecialchars($row['bill_to_code'] ?? '') ?>" required>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_to_destination_name">To Name</label>
                    <input type="text" class="form-control" id="bill_to_destination_name"
                      value="<?= htmlspecialchars($row['bill_to_destination_name'] ?? '') ?>" required>

                  </div>
                </div>
                <!-- Auto Filled -->
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_model_no">Model No.</label>
                    <input type="text" class="form-control" id="bill_model_no" name="bill_model_no"
                      value="<?php echo htmlspecialchars($row['model_code']); ?>" readonly>
                  </div>
                </div>
                <!-- Auto Filled -->

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_model_description">Model Description</label>
                    <input type="text" class="form-control" id="bill_model_description"
                      name="bill_model_description"
                      value="<?php echo htmlspecialchars($row['model_description']); ?>" readonly>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_penalty">Penalty
                    </label>
                    <input type="number" class="form-control" id="bill_penalty"
                      value="<?= htmlspecialchars($row['bill_penalty'] ?? '') ?>" required>
                  </div>
                </div>

                <?php   // Fetch Rate and Enroutement from rate_chart table
                $cr_sql = "SELECT id, client_id FROM cr_allotment WHERE md5(cr_allotment.id) = '$id'";
                $cr_result = mysqli_query($conn, $cr_sql);
                $cr_row = mysqli_fetch_assoc($cr_result);

                if ($cr_row) {
                  $cr_client_id = $cr_row['client_id'];

                  $emp_sql5 = "SELECT id, basic,location_id, enrollment, enrollment_toll, enrollment_tax FROM rate_chart WHERE client_id = '$cr_client_id'";
                  $emp_result5 = mysqli_query($conn, $emp_sql5);
                  $emp_row5 = mysqli_fetch_assoc($emp_result5);
                ?>

                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="bill_freight_amt">Freight Amount</label>
                      <input type="text" class="form-control" id="bill_freight_amt" name="bill_freight_amt"
                        value="<?php echo htmlspecialchars($emp_row5['basic']); ?>" readonly>
                      <small>Fetched Basic</small>

                    </div>
                  </div>


                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="bill_total_enroll">Total Enroutement</label>
                      <input type="text" class="form-control" id="bill_total_enroll" name="bill_total_enroll"
                        value="<?php echo htmlspecialchars($emp_row5['enrollment']); ?>" readonly>
                      <small>Fetched Enroutement</small>
                    </div>
                  </div>
                <?php }
                ?>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_total_amt">Total Billing</label>
                    <input type="number" class="form-control" id="bill_total_amt" name="bill_total_amt" readonly>
                    <small><b>Total = </b>Penalty + Freight + Enroutement</small>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="fr_total">Total FR</label>
                    <input type="number" class="form-control" id="fr_total" name="fr_total" value="<?= htmlspecialchars($row['fr_total'] ?? '') ?>"
                      readonly>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_p_l_amt">P&L Amount</label>
                    <input type="number" class="form-control" id="bill_p_l_amt" name="bill_p_l_amt"
                      readonly>
                    <small><b>P&L = </b>Billing - FR </small>
                  </div>
                </div>
              </div>
              <div class=" text-right">
                <button type="submit" class="btn btn-primary" id="bill_tata_update_data">Submit</button>
              </div>
            </form>
          </div>
        </div>


        <!-- Other Client -->
      <?php
      } else { ?>


        <button class="btn btn-<?php echo $button_color ?> mt-2 btn-block text-left collapsed" data-toggle="collapse"
          data-target="#billingAdd" aria-expanded="true" aria-controls="billingAdd">
          <h5 class="mb-0 d-flex justify-content-between align-items-center">
            <span class="text-white">Billing</span>
          </h5>
        </button>
        <!-- billing Form Filling -->
        <div id="billingAdd" class="collapse show">
          <div class="card-body">
            <form id="otherbillingForm" method="post" autocomplete="off">
              <input type="hidden" name="id" id="billing_id" value="<?= $row['id']; ?>">
              <div class="row">



                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_company_code">Company Code</label>
                    <input type="text" class="form-control" id="bill_company_code"
                      value="<?= htmlspecialchars($row['bill_company_code'] ?? '') ?>" required>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_financial_year">Financial Year</label>
                    <input type="number" class="form-control" id="bill_financial_year"
                      value="<?= htmlspecialchars($row['bill_financial_year'] ?? '') ?>" required>
                  </div>
                </div>


                <!-- Auto filled -->
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_invoice_no">Invoice No / STN Number</label>
                    <input type="text" class="form-control" id="bill_invoice_no" name="bill_invoice_no"
                      value="<?php echo htmlspecialchars($row['invoice_no']); ?>" readonly>
                  </div>
                </div>

              </div>
              <div class="row">
                <!-- Auto filled -->
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_chassis_no">Chassis No.</label>
                    <input type="text" class="form-control" id="bill_chassis_no" name="bill_chassis_no"
                      value="<?php echo htmlspecialchars($row['chassis_no']); ?>" readonly>
                  </div>
                </div>
                <!-- Auto filled -->

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_vendor_code">Vendor Code</label>
                    <input type="text" class="form-control" id="bill_vendor_code" name="bill_vendor_code"
                      value="<?php echo htmlspecialchars($row['vendor_code']); ?>" readonly>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="shipment_date">Shipment Date</label>
                    <input type="text" class="form-control datepicker" id="shipment_date"
                      value="<?= htmlspecialchars($row['shipment_date'] ?? '') ?>">
                    <small>Date format should be (DD-MM-YYYY)</small>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_billing_rmk">Bill Remarks</label>
                    <input type="text" class="form-control" id="bill_billing_rmk"
                      value="<?= htmlspecialchars($row['bill_billing_rmk'] ?? '') ?>" required>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_bill_no">Bill No.</label>
                    <input type="text" class="form-control" id="bill_bill_no"
                      value="<?= htmlspecialchars($row['bill_bill_no'] ?? '') ?>" required>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_billing_date">Bill Date</label>
                    <input type="text" class="form-control datepicker" id="bill_billing_date"
                      value="<?= htmlspecialchars($row['bill_billing_date'] ?? '') ?>" required>
                    <small>Date format should be (DD-MM-YYYY)</small>
                  </div>
                </div>


              </div>
              <div class="row">

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_gr_no">GR No.</label>
                    <input type="text" class="form-control" id="bill_gr_no"
                      value="<?= htmlspecialchars($row['bill_gr_no'] ?? '') ?>" required>
                  </div>
                </div>




                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_gr_date">GR Date</label>
                    <input type="text" class="form-control datepicker " id="bill_gr_date"
                      value="<?= htmlspecialchars($row['bill_gr_date'] ?? '') ?>" required>
                    <small>Date format should be (DD-MM-YYYY)</small>
                  </div>
                </div>



                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_from_code">From Code</label>
                    <input type="text" class="form-control" id="bill_from_code"
                      value="<?= htmlspecialchars($row['bill_from_code'] ?? '') ?>" required>
                  </div>
                </div>



                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_from_name">From Name</label>
                    <input type="text" class="form-control" id="bill_from_name"
                      value="<?= htmlspecialchars($row['bill_from_name'] ?? '') ?>" required>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_to_code">To Code</label>
                    <input type="text" class="form-control" id="bill_to_code"
                      value="<?= htmlspecialchars($row['bill_to_code'] ?? '') ?>" required>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_to_destination_name">To Name</label>
                    <input type="text" class="form-control" id="bill_to_destination_name"
                      value="<?= htmlspecialchars($row['bill_to_destination_name'] ?? '') ?>" required>
                  </div>
                </div>



                <!-- Auto Filled -->
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_model_no">Model No.</label>
                    <input type="text" class="form-control" id="bill_model_no" name="bill_model_no"
                      value="<?php echo htmlspecialchars($row['model_code']); ?>" readonly>
                  </div>
                </div>

                <!-- Auto Filled -->

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_model_description">Model Description</label>
                    <input type="text" class="form-control" id="bill_model_description"
                      name="bill_model_description"
                      value="<?php echo htmlspecialchars($row['model_description']); ?>" readonly>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_billing_distance">Billing Distance / Kilometer</label>
                    <input type="number" class="form-control" id="bill_billing_distance"
                      value="<?= htmlspecialchars($row['bill_billing_distance'] ?? '') ?>" required>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_rate_per_km">Rate Per KM</label>
                    <input type="number" class="form-control" id="bill_rate_per_km"
                      value="<?= htmlspecialchars($row['bill_rate_per_km'] ?? '') ?>" required>
                  </div>
                </div>




                <!-- <?php
                      $cr_sql = "SELECT id, client_id FROM cr_allotment WHERE md5(cr_allotment.id) = '$id'";
                      $cr_result = mysqli_query($conn, $cr_sql);
                      $cr_row = mysqli_fetch_assoc($cr_result);
                      if ($cr_row) {
                        $cr_client_id = $cr_row['client_id'];

                        $emp_sql5 = "SELECT id, basic,location_id, enrollment, enrollment_toll, enrollment_tax FROM rate_chart WHERE client_id = '$cr_client_id'";
                        $emp_result5 = mysqli_query($conn, $emp_sql5);
                        $emp_row5 = mysqli_fetch_assoc($emp_result5);
                      ?>

                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="bill_freight_amt">Freight Amount</label>
                      <?php if (!empty($row['bill_freight_amt'])) { ?>
                        <input type="number" class="form-control" id="bill_freight_amt" name="bill_freight_amt" value="<?php echo htmlspecialchars($row['bill_freight_amt']); ?>" required>
                        <small><b>Fetched Basic:</b> <?php echo htmlspecialchars($emp_row5['basic'] ?? ''); ?></small>

                      <?php } else { ?>
                        <input type="number" class="form-control" id="bill_freight_amt" name="bill_freight_amt" value="<?php echo htmlspecialchars($row['bill_freight_amt'] ?? ''); ?>" required>
                        <small><b>Fetched Basic:</b> <?php echo htmlspecialchars($emp_row5['basic'] ?? ''); ?></small>

                      <?php } ?>
                    </div>
                  </div>
                <?php } ?> -->

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_freight_amt">Freight Amount</label>
                    <input type="number" class="form-control" id="bill_freight_amt"
                      value="<?= htmlspecialchars($row['bill_freight_amt'] ?? '') ?>" readonly>
                    <small><b>Freight = </b>Billing Distance * Rate Per KM </small>

                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_admin_exp">Admin Expenses</label>
                    <input type="number" class="form-control" id="bill_admin_exp"
                      value="<?= htmlspecialchars($row['bill_admin_exp'] ?? '') ?>" required>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_bus_rtn_fare">Return Fare</label>
                    <input type="number" class="form-control" id="bill_bus_rtn_fare"
                      value="<?= htmlspecialchars($row['bill_bus_rtn_fare'] ?? '') ?>" required>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label>Air Check</label>
                    <!-- <?php if (!empty($row['bill_air_check'])) { ?>
                                <div class="form-check">
                                  <input class="form-check-input" type="radio" name="bill_air_check" id="bill_air_check1" value="Y" <?php echo ($row['bill_air_check'] === 'Y') ? 'checked' : ''; ?>>
                                  <label class="form-check-label" for="bill_air_check1">Yes</label>
                                </div>

                                <div class="form-check">
                                  <input class="form-check-input" type="radio" name="bill_air_check" id="bill_air_check2" value="N" <?php echo ($row['bill_air_check'] === 'N') ? 'checked' : ''; ?>>
                                  <label class="form-check-label" for="bill_air_check2">No</label>
                                </div>

                              <?php } else { ?>
                                <div class="form-check">
                                  <input class="form-check-input" type="radio" name="bill_air_check" id="bill_air_check1" value="Y" checked>
                                  <label class="form-check-label" for="bill_air_check1">
                                    Yes
                                  </label>
                                </div>

                                <div class="form-check">
                                  <input class="form-check-input" type="radio" name="bill_air_check" id="bill_air_check2" value="N">
                                  <label class="form-check-label" for="bill_air_check2">
                                    No
                                  </label>
                                </div>
                              <?php } ?> -->
                    <input type="number" class="form-control" id="bill_air_check"
                      value="<?= htmlspecialchars($row['bill_air_check'] ?? '') ?>" required>


                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label>Tyre Puncture</label>
                    <!-- <?php if (!empty($row['bill_tyre_puncture'])) { ?>
                                  <div class="form-check">
                                    <input class="form-check-input" type="radio" name="bill_tyre_puncture" id="bill_tyre_puncture1" value="Y" <?php echo ($row['bill_tyre_puncture'] === 'Y') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="bill_tyre_puncture1">Yes</label>
                                  </div>

                                  <div class="form-check">
                                    <input class="form-check-input" type="radio" name="bill_tyre_puncture" id="bill_tyre_puncture2" value="N" <?php echo ($row['bill_tyre_puncture'] === 'N') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="bill_tyre_puncture2">No</label>
                                  </div>

                                <?php } else { ?>
                                  <div class="form-check">
                                    <input class="form-check-input" type="radio" name="bill_tyre_puncture" id="bill_tyre_puncture1" value="Y" checked>
                                    <label class="form-check-label" for="bill_tyre_puncture1">
                                      Yes
                                    </label>
                                  </div>

                                  <div class="form-check">
                                    <input class="form-check-input" type="radio" name="bill_tyre_puncture" id="bill_tyre_puncture2" value="N">
                                    <label class="form-check-label" for="bill_tyre_puncture2">
                                      No
                                    </label>
                                  </div>
                                <?php } ?> -->
                    <input type="number" class="form-control" id="bill_tyre_puncture"
                      value="<?= htmlspecialchars($row['bill_tyre_puncture'] ?? '') ?>" required>


                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_extra_diesel">Extra Diesel</label>
                    <input type="number" class="form-control" id="bill_extra_diesel"
                      value="<?= htmlspecialchars($row['bill_extra_diesel'] ?? '') ?>" required>
                  </div>
                </div>



                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_penalty">Penalty
                    </label>
                    <input type="number" class="form-control" id="bill_penalty"
                      value="<?= htmlspecialchars($row['bill_penalty'] ?? '') ?>" required>
                  </div>
                </div>



                <?php
                $cr_sql = "SELECT id, client_id FROM cr_allotment WHERE md5(cr_allotment.id) = '$id'";
                $cr_result = mysqli_query($conn, $cr_sql);
                $cr_row = mysqli_fetch_assoc($cr_result);
                if ($cr_row) {
                  $cr_client_id = $cr_row['client_id'];

                  $emp_sql5 = "SELECT id, basic,location_id, enrollment, enrollment_toll, enrollment_tax FROM rate_chart WHERE client_id = '$cr_client_id'";
                  $emp_result5 = mysqli_query($conn, $emp_sql5);
                  $emp_row5 = mysqli_fetch_assoc($emp_result5);
                ?>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="bill_toll_expenses">Toll</label>
                      <?php if (!empty($row['driver_name'])) { ?>
                        <input type="number" class="form-control" id="bill_toll_expenses" name="bill_toll_expenses" value="<?php echo htmlspecialchars($row['bill_toll_expenses']); ?>" required>
                      <?php } else { ?>
                        <input type="number" class="form-control" id="bill_toll_expenses"
                          value="<?= htmlspecialchars($emp_row5['enrollment_toll'] ?? '') ?>" required>
                      <?php } ?>
                      <small><b>Fetched Toll:</b> <?php echo htmlspecialchars($emp_row5['enrollment_toll'] ?? ''); ?></small>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="bill_road_tax_exp">Road Tax</label>
                      <?php if (!empty($row['driver_name'])) { ?>
                        <input type="number" class="form-control" id="bill_road_tax_exp" name="bill_road_tax_exp" value="<?php echo htmlspecialchars($row['bill_road_tax_exp']); ?>" required>
                      <?php } else { ?>
                        <input type="number" class="form-control" id="bill_road_tax_exp"
                          value="<?= htmlspecialchars($emp_row5['enrollment_tax'] ?? '') ?>" required>
                      <?php } ?>
                      <small><b>Fetched Road Tax:</b> <?php echo htmlspecialchars($emp_row5['enrollment_tax'] ?? ''); ?></small>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label for="bill_total_enroll">Total Enroutement</label>
                      <?php if (!empty($row['driver_name'])) { ?>
                        <input type="number" class="form-control" id="bill_total_enroll" name="bill_total_enroll" value="<?php echo htmlspecialchars($row['bill_total_enroll']); ?>" required>

                      <?php } else { ?>
                        <input type="number" class="form-control" id="bill_total_enroll"
                          value="<?= htmlspecialchars($emp_row5['enrollment'] ?? '') ?>" required>
                      <?php } ?>
                      <small><b>Fetched Enroutement:</b> <?php echo htmlspecialchars($emp_row5['enrollment'] ?? ''); ?></small>
                    </div>
                  </div>
                <?php } ?>


                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_misc">Miscellaneous
                    </label>
                    <input type="number" class="form-control" id="bill_misc"
                      value="<?= htmlspecialchars($row['bill_misc'] ?? '') ?>" required>
                  </div>
                </div>



                <div class="col-md-4">
                  <div class="form-group">
                    <label for="other_bill_total_amt">Total Billing</label>
                    <input type="number" class="form-control" id="other_bill_total_amt" name="other_bill_total_amt"
                      readonly>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label for="fr_total">Total FR</label>
                    <input type="number" class="form-control" id="fr_total" name="fr_total" value="<?= htmlspecialchars($row['fr_total'] ?? '') ?>"
                      readonly>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group">
                    <label for="bill_p_l_amt">P&L Amount</label>
                    <input type="number" class="form-control" id="bill_p_l_amt" name="bill_p_l_amt"
                      readonly>
                    <small><b>P&L = </b>Billing - FR </small>
                  </div>
                </div>
                <small><b>Billing = Freight + Admin + Return + Air + Tyre + Diesel + Toll + Tax + Penalty + Miss + Enroutement </b></small>

              </div>
              <div class=" text-right">
                <button type="submit" class="btn btn-primary" id="bill_other_update_data">Submit</button>
              </div>
            </form>
          </div>
        </div>
      <?php }  ?>

    <?php
    }
    ?>


    <script>
      "use strict";

      $('.datepicker').datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true,
        todayHighlight: true
      });



      function t_bill_total() {


        var in_freight = parseFloat($('#bill_freight_amt').val()) || 0;
        var in_enroll = parseFloat($('#bill_total_enroll').val()) || 0;

        var penalty = parseFloat($('#bill_penalty').val()) || 0;
        var fr_total = parseFloat($('#fr_total').val()) || 0;
        var tata_total = in_freight + in_enroll + penalty;
        var p_l_total = tata_total - fr_total;

        if (isNaN(tata_total)) {
          tata_total = 0;
        }
        $('#bill_total_amt').val(tata_total.toFixed(2));

        $('#bill_p_l_amt').removeClass('is-valid is-invalid');


        if (p_l_total < 0) {
          $('#bill_p_l_amt').addClass('is-invalid');
        } else if (p_l_total > 0) {
          $('#bill_p_l_amt').addClass('is-valid');
        }
      }


      $(document).on('input change', '#bill_penalty', function() {
        t_bill_total();
      });

      $(document).ready(function() {
        t_bill_total();
      });



      function freightTotal() {
        var bill_billing_distance = parseFloat($('#bill_billing_distance').val()) || 0;
        var bill_rate_per_km = parseFloat($('#bill_rate_per_km').val()) || 0;
        var freight_total = bill_billing_distance * bill_rate_per_km;
        $('#bill_freight_amt').val(freight_total.toFixed(2));
      }
      $(document).on('input change', '#bill_billing_distance, #bill_rate_per_km', function() {
        other_bill_total();
        freightTotal();
      });


      function other_bill_total() {

        var in_freight = parseFloat($('#bill_freight_amt').val()) || 0;
        var bill_admin_exp = parseFloat($('#bill_admin_exp').val()) || 0;
        var bill_bus_rtn_fare = parseFloat($('#bill_bus_rtn_fare').val()) || 0;
        var bill_air_check = parseFloat($('#bill_air_check').val()) || 0;
        var bill_tyre_puncture = parseFloat($('#bill_tyre_puncture').val()) || 0;
        var bill_extra_diesel = parseFloat($('#bill_extra_diesel').val()) || 0;
        var bill_penalty = parseFloat($('#bill_penalty').val()) || 0;
        var bill_toll_expenses = parseFloat($('#bill_toll_expenses').val()) || 0;
        var bill_road_tax_exp = parseFloat($('#bill_road_tax_exp').val()) || 0;
        var in_enroll = parseFloat($('#bill_total_enroll').val()) || 0;
        var bill_misc = parseFloat($('#bill_misc').val()) || 0;
        var fr_total = parseFloat($('#fr_total').val()) || 0;

        var other_total = in_freight + bill_admin_exp + bill_bus_rtn_fare + bill_air_check + bill_tyre_puncture + bill_extra_diesel + bill_penalty + bill_toll_expenses + bill_road_tax_exp + in_enroll + bill_misc;

        var p_l_total = other_total - fr_total;

        if (isNaN(other_total)) {
          other_total = 0;
        }
        $('#other_bill_total_amt').val(other_total.toFixed(2));
        $('#bill_p_l_amt').val(p_l_total.toFixed(2));

        $('#bill_p_l_amt').removeClass('is-valid is-invalid');


        if (p_l_total < 0) {
          $('#bill_p_l_amt').addClass('is-invalid');
        } else if (p_l_total > 0) {
          $('#bill_p_l_amt').addClass('is-valid');
        }
      }


      $(document).on('input change',
        '#bill_freight_amt, #bill_total_enroll,#bill_admin_exp,#bill_bus_rtn_fare,#bill_air_check,#bill_tyre_puncture,#bill_extra_diesel,#bill_penalty,#bill_toll_expenses,#bill_road_tax_exp,#bill_misc,#bill_total_enroll',
        function() {
          other_bill_total();
        });


      $(document).ready(function() {
        other_bill_total();
      });





      $('#tatabillingForm').submit(function(e) {
      // $('#bill_tata_update_data').on('click', function(e) {
        e.preventDefault();
        $('#modal-loader').modal('show');
        const data = {
          id: $('#billing_id').val(),
          bill_company_code: $('#bill_company_code').val(),
          bill_financial_year: $('#bill_financial_year').val(),
          bill_invoice_no: $('#bill_invoice_no').val(),
          bill_chassis_no: $('#bill_chassis_no').val(),
          bill_vendor_code: $('#bill_vendor_code').val(),
          bill_bill_no: $('#bill_bill_no').val(),
          bill_gr_no: $('#bill_gr_no').val(),
          bill_gr_date: $('#bill_gr_date').val(),
          bill_from_code: $('#bill_from_code').val(),
          bill_from_name: $('#bill_from_name').val(),
          bill_to_code: $('#bill_to_code').val(),
          bill_to_destination_name: $('#bill_to_destination_name').val(),
          bill_model_no: $('#bill_model_no').val(),
          bill_model_description: $('#bill_model_description').val(),
          bill_freight_amt: $('#bill_freight_amt').val(),
          bill_total_enroll: $('#bill_total_enroll').val(),
          bill_total_amt: $('#bill_total_amt').val(),
          shipment_date: $('#shipment_date').val(),
          bill_billing_rmk: $('#bill_billing_rmk').val(),
          bill_billing_date: $('#bill_billing_date').val(),
          bill_penalty: $('#bill_penalty').val(),
          bill_p_l_amt: $('#bill_p_l_amt').val(),
        };

        $.ajax({
          method: "POST",
          url: "bill_tata_add.php",
          data: data,
          success: function(response) {
            $('#modal-loader').modal('hide');
            let responseData = JSON.parse(response);
            Swal.fire({
              icon: 'success',
              title: 'Completed',
              html: `The Billing has been updated to the system.<br><br><b>Status:</b> ${responseData.status}`,
              showCloseButton: true,
              confirmButtonText: 'OK'
            }).then((result) => {
              if (result.isConfirmed) {
                location.reload();
              }
            });
          },
          error: function(jqXHR, textStatus, errorThrown) {
            $('#modal-loader').modal('hide');
            console.error("Error details:", textStatus, errorThrown);
            Swal.fire({
              icon: 'error',
              title: 'Update Failed!',
              text: 'There was an error updating the Billing. Please try again.',
              timer: 3000,
              timerProgressBar: true,
              showConfirmButton: false
            });
          }
        });
      });

      $('#otherbillingForm').submit(function(e) {
        // $('#bill_other_update_data').on('click', function(e) {
        e.preventDefault(); // Prevent default form submission
        $('#modal-loader').modal('show');


        // var tyre_puncture = $('input[name="bill_tyre_puncture"]:checked').val();
        const data = {
          id: $('#billing_id').val(),
          bill_company_code: $('#bill_company_code').val(),
          bill_financial_year: $('#bill_financial_year').val(),
          bill_invoice_no: $('#bill_invoice_no').val(),
          bill_chassis_no: $('#bill_chassis_no').val(),
          bill_vendor_code: $('#bill_vendor_code').val(),
          bill_bill_no: $('#bill_bill_no').val(),
          bill_gr_no: $('#bill_gr_no').val(),
          bill_gr_date: $('#bill_gr_date').val(),
          bill_from_code: $('#bill_from_code').val(),
          bill_from_name: $('#bill_from_name').val(),
          bill_to_code: $('#bill_to_code').val(),
          bill_to_destination_name: $('#bill_to_destination_name').val(),
          bill_model_no: $('#bill_model_no').val(),
          bill_model_description: $('#bill_model_description').val(),
          bill_billing_distance: $('#bill_billing_distance').val(),
          bill_rate_per_km: $('#bill_rate_per_km').val(),
          bill_freight_amt: $('#bill_freight_amt').val(),
          bill_admin_exp: $('#bill_admin_exp').val(),
          bill_bus_rtn_fare: $('#bill_bus_rtn_fare').val(),
          bill_air_check: $('#bill_air_check').val(),
          bill_tyre_puncture: $('#bill_tyre_puncture').val(),
          bill_extra_diesel: $('#bill_extra_diesel').val(),
          bill_toll_expenses: $('#bill_toll_expenses').val(),
          bill_road_tax_exp: $('#bill_road_tax_exp').val(),
          bill_misc: $('#bill_misc').val(),
          bill_total_enroll: $('#bill_total_enroll').val(),
          other_bill_total_amt: $('#other_bill_total_amt').val(),

          shipment_date: $('#shipment_date').val(),
          bill_billing_rmk: $('#bill_billing_rmk').val(),
          bill_billing_date: $('#bill_billing_date').val(),
          bill_penalty: $('#bill_penalty').val(),
          bill_p_l_amt: $('#bill_p_l_amt').val(),



        };
        $.ajax({
          method: "POST",
          url: "bill_other_add.php",
          data: data,
          success: function(response) {
            $('#modal-loader').modal('hide');
            let responseData = JSON.parse(response);
            Swal.fire({
              icon: 'success',
              title: 'Completed',
              html: `The Billing has been updated to the system.<br><br><b>Status:</b> ${responseData.status}`,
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
              text: 'There was an error updating the Billing. Please try again.',
              timer: 3000,
              timerProgressBar: true,
              showConfirmButton: false
            });
          }
        });
      });
    </script>


<?php } else {
    echo "<div class='alert alert-danger'>No record found with ID: {$id}</div>";
  }
} else {
  echo "<div class='alert alert-danger'>Invalid ID</div>";
} ?>