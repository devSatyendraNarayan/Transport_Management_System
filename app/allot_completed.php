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

        <!-- 4th FR Generation view -->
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


        <!-- Dispatch Form  view-->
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

        <!-- Delivery & POD Form  view-->
        <button class="btn mt-2 btn-<?php echo $button_color ?> mt-2 btn-block text-left collapsed" data-toggle="collapse" data-target="#delpod_view" aria-expanded="false" aria-controls="delpod_view">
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


        <!-- Billing Form view -->
        <?php
        $bill_client_name = $row['client_name'];
        if (stripos($bill_client_name, 'tata') !== false) { ?>
            <!-- if (strtolower($bill_client_name) == "tata") { ?> -->
            <button class="btn mt-2 btn-<?php echo $button_color ?> mt-2 btn-block text-left collapsed" data-toggle="collapse" data-target="#billing_view" aria-expanded="false" aria-controls="billing_view">
                <h5 class="mb-0 d-flex justify-content-between align-items-center">
                    <span class="text-white">Billing</span>
                </h5>
            </button>


            <div id="billing_view" class="collapse">
                <div class="card-body">
                    <!-- Form for Viewing Details -->
                    <form class="form-horizontal">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Company Code</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_company_code']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Financial Year</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_financial_year']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Invoice No / STN Number</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_invoice_no']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Chassis No</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_chassis_no']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Vendor Code</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_vendor_code']); ?>" readonly>
                            </div>
                        </div>


                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Shipment Date</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['shipment_date']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Bill Remarks</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_billing_rmk']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Bill Date</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_billing_date']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Bill No</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_bill_no']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">GR No</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_gr_no']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">GR Date</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_gr_date']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">From Code</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_from_code']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">From Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_from_name']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">To Code</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_to_code']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">To Destination Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_to_destination_name']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Model No</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_model_no']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Model Description</label>
                            <div class="col-sm-9">
                                <input type="textarea" class="form-control" value="<?php echo htmlspecialchars($row['bill_model_description']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Penalty</label>
                            <div class="col-sm-9">
                                <input type="textarea" class="form-control" value="<?php echo htmlspecialchars($row['bill_penalty']); ?>" readonly>
                            </div>
                        </div>


                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Freight Amount</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" value="<?php echo htmlspecialchars($row['bill_freight_amt']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Total Enroutement </label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" value="<?php echo htmlspecialchars($row['bill_total_enroll']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Total Billing</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" id="bill_total_amt" value="<?php echo htmlspecialchars($row['bill_total_amt']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">All Total FR</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" id="all_fr_total" value="<?php echo htmlspecialchars($row['all_fr_total']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">P&L Amount</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" id="bill_p_l_amt" value="<?php echo htmlspecialchars($row['bill_p_l_amt']); ?>" readonly>
                            </div>
                        </div>


                        <script>
                                var bill_total_amt = parseFloat($('#bill_total_amt').val()) || 0;
                                var all_fr_total = parseFloat($('#all_fr_total').val()) || 0;
                                var p_l_total = bill_total_amt - all_fr_total;
                                $('#bill_p_l_amt').removeClass('is-valid is-invalid');
                                if (p_l_total < 0) {
                                    $('#bill_p_l_amt').addClass('is-invalid');
                                } else if (p_l_total > 0) {
                                    $('#bill_p_l_amt').addClass('is-valid');
                                }

                        </script>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Updated By</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($emp_row4['name']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Updated Date & Time</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_updated_date_time']); ?>" readonly>
                            </div>
                        </div>
                    </form>
                </div>
            </div>


            <!-- Other Client -->
        <?php
        } else { ?>


            <button class="btn mt-2 btn-<?php echo $button_color ?> mt-2 btn-block text-left collapsed" data-toggle="collapse" data-target="#billing_view" aria-expanded="false" aria-controls="billing_view">
                <h5 class="mb-0 d-flex justify-content-between align-items-center">
                    <span class="text-white">Billing</span>
                </h5>
            </button>
            <!-- billing Form Filling -->
            <div id="billing_view" class="collapse">
                <div class="card-body">
                    <!-- Form for Viewing Details -->
                    <form class="form-horizontal">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Company Code</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_company_code']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Financial Year</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_financial_year']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Invoice No / STN Number</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_invoice_no']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Chassis No</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_chassis_no']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Vendor Code</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_vendor_code']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Shipment Date</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['shipment_date']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Bill Date</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_billing_date']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Bill No</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_bill_no']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Bill Remarks</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_billing_rmk']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">GR No</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_gr_no']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">GR Date</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_gr_date']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">From Code</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_from_code']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">From Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_from_name']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">To Code</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_to_code']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">To Destination Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_to_destination_name']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Model No</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_model_no']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Model Description</label>
                            <div class="col-sm-9">
                                <input type="textarea" class="form-control" value="<?php echo htmlspecialchars($row['bill_model_description']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Penalty</label>
                            <div class="col-sm-9">
                                <input type="textarea" class="form-control" value="<?php echo htmlspecialchars($row['bill_penalty']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Billing Distance / Kilometer</label></label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" value="<?php echo htmlspecialchars($row['bill_billing_distance']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Rate Per KM</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" value="<?php echo htmlspecialchars($row['bill_rate_per_km']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Freight Amount</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" value="<?php echo htmlspecialchars($row['bill_freight_amt']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Admin Expenses</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" value="<?php echo htmlspecialchars($row['bill_admin_exp']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Return Fare</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" value="<?php echo htmlspecialchars($row['bill_bus_rtn_fare']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Air Check</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_air_check']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Tyre Puncture</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_tyre_puncture']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Extra Diesel</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" value="<?php echo htmlspecialchars($row['bill_extra_diesel']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Toll Expenses</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" value="<?php echo htmlspecialchars($row['bill_toll_expenses']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Road Tax Expenses</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" value="<?php echo htmlspecialchars($row['bill_road_tax_exp']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Miscellaneous / Extra Expense</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" value="<?php echo htmlspecialchars($row['bill_misc']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Total Enroutement</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" value="<?php echo htmlspecialchars($row['bill_total_enroll']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Total Billing</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" id="bill_total_amt" value="<?php echo htmlspecialchars($row['bill_total_amt']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">All Total FR</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" id="all_fr_total" value="<?php echo htmlspecialchars($row['all_fr_total']); ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">P&L Amount</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" id="bill_p_l_amt" value="<?php echo htmlspecialchars($row['bill_p_l_amt']); ?>" readonly>
                            </div>
                        </div>


                        <script>
                                var bill_total_amt = parseFloat($('#bill_total_amt').val()) || 0;
                                var all_fr_total = parseFloat($('#all_fr_total').val()) || 0;
                                var p_l_total = bill_total_amt - all_fr_total;
                                $('#bill_p_l_amt').removeClass('is-valid is-invalid');
                                if (p_l_total < 0) {
                                    $('#bill_p_l_amt').addClass('is-invalid');
                                } else if (p_l_total > 0) {
                                    $('#bill_p_l_amt').addClass('is-valid');
                                }

                        </script>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Updated By</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($emp_row4['name']); ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Updated Date & Time</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['bill_updated_date_time']); ?>" readonly>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        <?php }  ?>

<?php } else {
        echo "<div class='alert alert-danger'>No record found with ID: {$id}</div>";
    }
} else {
    echo "<div class='alert alert-danger'>Invalid ID</div>";
} ?>