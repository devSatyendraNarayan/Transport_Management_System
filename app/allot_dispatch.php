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

        <!-- 2nd  Allotment View -->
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

        <!-- 1st  FR Generation view -->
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

        <?php

        if ($row['status'] == 'Pending_with_Dispatch') {
            $button_color = 'warning';
        ?>
            <button class="btn btn-<?php echo $button_color ?> mt-2 btn-block text-left collapsed" data-toggle="collapse"
                data-target="#dispatchAdd" aria-expanded="true" aria-controls="dispatchAdd">
                <h5 class="mb-0 d-flex justify-content-between align-items-center">
                    <span class="text-white">Dispatch</span>
                </h5>
            </button>
            <!-- Dispatch Form Filling -->
            <div id="dispatchAdd" class="collapse show">
                <div class="card-body">
                    <form id="dispatchForm" method="post" autocomplete="off">
                        <input type="hidden" name="id" id="dispatch_id" value="<?= $row['id']; ?>">
                        <div class="row">

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="allotment_date">Allotment Date</label>

                                    <input type="text" class="form-control" id="allotment_date" name="allotment_date"
                                        value="<?php echo htmlspecialchars($row['allotment_date']); ?>" readonly>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="collection_date">Collection Date</label>
                                    <?php if (!empty($row['coll_date'])) { ?>
                                        <input type="text" class="form-control datepicker" id="collection_date" name="collection_date"
                                            value="<?php echo htmlspecialchars($row['coll_date']); ?>" required>
                                        <small>Date format should be (DD-MM-YYYY)</small>

                                    <?php } else { ?>
                                        <input type="text" class="form-control datepicker" id="collection_date" name="collection_date"
                                            required>
                                        <small>Date format should be (DD-MM-YYYY)</small> <?php } ?>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="marching_date">Marching Date</label>
                                    <?php if (!empty($row['march_date'])) { ?>
                                        <input type="text" class="form-control datepicker" id="marching_date" name="marching_date"
                                            value="<?php echo htmlspecialchars($row['march_date']); ?>" required>
                                        <small>Date format should be (DD-MM-YYYY)</small>

                                    <?php } else { ?>
                                        <input type="text" class="form-control datepicker" id="marching_date" name="marching_date"
                                            required>
                                        <small>Date format should be (DD-MM-YYYY)</small>
                                    <?php } ?>

                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="exp_date_of_del">Expected Date Delivery</label>
                                    <?php if (!empty($row['exp_date_of_del'])) { ?>
                                        <input type="text" class="form-control datepicker" id="exp_date_of_del" name="exp_date_of_del"
                                            value="<?php echo htmlspecialchars($row['exp_date_of_del']); ?>" required>
                                        <small>Date format should be (DD-MM-YYYY)</small>

                                    <?php } else { ?>
                                        <input type="text" class="form-control datepicker" id="exp_date_of_del" name="exp_date_of_del"
                                            required>
                                        <small>Date format should be (DD-MM-YYYY)</small>
                                    <?php } ?>

                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="driver_name">Driver Name</label>
                                    <?php if (!empty($row['driver_name'])) { ?>
                                        <input type="text" class="form-control" id="driver_name" name="driver_name" minlength="3"
                                            value="<?php echo htmlspecialchars($row['driver_name']); ?>" required>

                                    <?php } else { ?>
                                        <input type="text" class="form-control" id="driver_name" name="driver_name" minlength="3"
                                            required>

                                    <?php } ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="driver_contact">Driver Contact No</label>
                                    <?php if (!empty($row['driver_contact_no'])) { ?>
                                        <input type="number" class="form-control" id="driver_contact" name="driver_contact"
                                            value="<?php echo htmlspecialchars($row['driver_contact_no']); ?>" required>

                                    <?php } else { ?>
                                        <input type="number" class="form-control" id="driver_contact" name="driver_contact" required>

                                    <?php } ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="driver_dl_no">Driver DL No</label>
                                    <?php if (!empty($row['driver_dl_no'])) { ?>
                                        <input type="text" class="form-control" id="driver_dl_no" name="driver_dl_no"
                                            value="<?php echo htmlspecialchars($row['driver_dl_no']); ?>" required>

                                    <?php } else { ?>
                                        <input type="text" class="form-control" id="driver_dl_no" name="driver_dl_no" required>

                                    <?php } ?>
                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="driver_dl_validity">Driver DL Validity</label>
                                    <?php if (!empty($row['driver_dl_validity'])) { ?>
                                        <input type="text" class="form-control datepicker" id="driver_dl_validity"
                                            name="driver_dl_validity"
                                            value="<?php echo htmlspecialchars($row['driver_dl_validity']); ?>">
                                        <small>Date format should be (DD-MM-YYYY)</small>

                                    <?php } else { ?>
                                        <input type="text" class="form-control datepicker" id="driver_dl_validity"
                                            name="driver_dl_validity">
                                        <small>Date format should be (DD-MM-YYYY)</small>
                                    <?php } ?>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="driver_dl_validity">Way bill Validity</label>
                                    <?php if (!empty($row['way_bill_validity'])) { ?>
                                        <input type="text" class="form-control datepicker" id="way_bill_validity"
                                            name="way_bill_validity" value="<?php echo htmlspecialchars($row['way_bill_validity']); ?>"
                                            required>
                                        <small>Date format should be (DD-MM-YYYY)</small>

                                    <?php } else { ?>
                                        <input type="text" class="form-control datepicker" id="way_bill_validity"
                                            name="way_bill_validity" required>
                                        <small>Date format should be (DD-MM-YYYY)</small>
                                    <?php } ?>

                                </div>
                            </div>
                            <!-- <div class="col-md-4">
                                  <div class="form-group">
                                    <label for="dis_status">Dispatch Status</label>
                                    <select class="form-control" id="dis_status1" name="dis_status" required>
                                      <option value="">-- Select Status --</option>
                                      <option value="in_transit" <?php echo !empty($row['dispatch_status']) && $row['dispatch_status'] === 'in_transit' ? 'selected' : ''; ?>>
                                        In Transit</option>
                                      <option value="delivered" <?php echo !empty($row['dispatch_status']) && $row['dispatch_status'] === 'delivered' ? 'selected' : ''; ?>>
                                        Delivered</option>
                                    </select>
                                  </div>

                                </div> -->
                        </div>
                </div>

                <div class=" text-right">
                    <button type="submit" class="btn btn-primary" id="dispatch_update_data">Submit</button>
                </div>
                </form>
            </div>
            <script>


                $('.datepicker').datepicker({
                    format: 'dd-mm-yyyy',
                    autoclose: true,
                    todayHighlight: true
                });




                $('#dispatchForm').submit(function(e) {
                    // $('#dispatch_update_data').on('click', function(e) {
                    e.preventDefault();
                    $('#modal-loader').modal('show');
                    $.ajax({
                        method: "POST",
                        url: "dispatch_add.php",
                        data: {
                            id: $('#dispatch_id').val(),
                            allotment_date: $('#allotment_date').val(),
                            collection_date: $('#collection_date').val(),
                            marching_date: $('#marching_date').val(),
                            exp_date_of_del: $('#exp_date_of_del').val(),
                            driver_name: $('#driver_name').val(),
                            driver_contact: $('#driver_contact').val(),
                            driver_dl_no: $('#driver_dl_no').val(),
                            driver_dl_validity: $('#driver_dl_validity').val(),
                            way_bill_validity: $('#way_bill_validity').val(),
                            dis_status: $('#dis_status1').val(),
                        },
                        success: function(response) {
                            $('#modal-loader').modal('hide');

                            // Parse JSON response
                            let responseData = JSON.parse(response);

                            // Show success notification using SweetAlert2
                            Swal.fire({
                                icon: 'success',
                                title: 'Dispatch Updated Successfully!',
                                html: `The Dispatch has been updated to the system.<br><br><b>Status:</b> ${responseData.status}`,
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
                                text: 'There was an error updating the Dispatch. Please try again.',
                                timer: 3000,
                                timerProgressBar: true,
                                showConfirmButton: false
                            });
                        }
                    });
                });
            </script>

        <?php }
        ?>


<?php } else {
        echo "<div class='alert alert-danger'>No record found with ID: {$id}</div>";
    }
} else {
    echo "<div class='alert alert-danger'>Invalid ID</div>";
} ?>