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


        <!-- Button for filling FR Generation -->
        <button class="btn mt-2 btn-<?php echo $button_color ?> btn-block text-left collapsed" id="fr_view" data-toggle="collapse" data-target="#fr_generation" aria-expanded="true" aria-controls="<?php echo $statusToTarget ?>">
            <h5 class="mb-0 d-flex justify-content-between align-items-center">
                <span class="text-white">FR Generation</span>
            </h5>
        </button>
        <!-- FR Generation Form  filling-->
        <div id="fr_generation" class="collapse show">
            <div class="card-body">
                <form id="frForm" method="post" autocomplete="off">
                    <input type="hidden" name="id" id="FR_gen_id" value="<?= $row['id']; ?>">

                    <div class="row">
                        <!-- Kilometer -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="kilometer">Kilometer</label>
                                <input type="number" class="form-control" id="kilometer" value="<?= htmlspecialchars($row['fr_km'] ?? '') ?>" required>
                            </div>
                        </div>
                        <!-- Average -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="average">Average</label>
                                <input type="text" class="form-control" id="average" name="average" value="<?= htmlspecialchars($row['average']) ?>" readonly>
                            </div>
                        </div>
                        <!-- Fuel Consumption -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="fuelConsumption">Fuel Consumption</label>
                                <input type="text" class="form-control" id="fuelConsumption" placeholder="Fuel Consumption" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Fuel Price -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="fuelPrice">Fuel Price (per liter)</label>
                                <input type="number" class="form-control" id="fuelPrice" value="<?= htmlspecialchars($row['fr_fuel'] ?? '') ?>" required>
                            </div>
                        </div>
                        <!-- Fuel Amount -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="fuelAmount">Fuel Amount</label>
                                <input type="text" class="form-control" id="fuelAmount" placeholder="Fuel Amount" readonly>
                            </div>
                        </div>
                        <!-- Return Fare -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="returnFare">Return Fare</label>
                                <input type="number" class="form-control" id="returnFare" value="<?= htmlspecialchars($row['fr_return_fare'] ?? '') ?>" min="0" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- In-hand Diesel -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="inHandDiesel">In-hand Diesel</label>
                                <input type="number" class="form-control" placeholder="In Hand Diesel" id="inHandDiesel" value="<?= htmlspecialchars($row['fr_in_hand_diesel'] ?? '') ?>" min="0" required>
                            </div>
                        </div>
                        <!-- In-hand Diesel Rate -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="fr_in_hand_diesel_rate">In-hand Diesel Rate</label>
                                <input type="number" class="form-control" id="fr_in_hand_diesel_rate" value="<?= htmlspecialchars($row['fr_in_hand_diesel_rate'] ?? '') ?>" min="0" required>
                            </div>
                        </div>
                        <!-- In-hand Diesel Price total -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="fr_in_hand_diesel_total_price">In-hand Diesel Total Price</label>
                                <input type="number" class="form-control" id="fr_in_hand_diesel_total_price" placeholder="In Hand Diesel Total Price" readonly>
                            </div>
                        </div>


                    </div>
                    <div class="row">
                        <!-- Pump Diesel -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="pumpDiesel">Pump Diesel</label>
                                <input type="number" class="form-control" id="pumpDiesel" placeholder="Pump Diesel" value="<?= htmlspecialchars($row['fr_pump_diesel'] ?? '') ?>" min="0" required>
                            </div>
                        </div>
                        <!-- Pump Rate -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="pumpRate">Pump Rate</label>
                                <input type="number" class="form-control" id="pumpRate" value="<?= htmlspecialchars($row['fr_pump_rate'] ?? '') ?>" min="0" required>
                            </div>
                        </div>
                        <!-- Pump Total Fuel Price -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="pumpTotalFuelPrice">Pump Total Fuel Price</label>
                                <input type="number" class="form-control" id="pumpTotalFuelPrice" placeholder="Pump Total Price" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Toll -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="toll">Toll</label>
                                <input type="number" class="form-control" id="toll" value="<?= htmlspecialchars($row['fr_toll'] ?? '') ?>" min="0" required>
                            </div>
                        </div>
                        <!-- Tax -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="tax">Tax</label>
                                <input type="number" class="form-control" id="tax" value="<?= htmlspecialchars($row['fr_tax'] ?? '') ?>" min="0" required>
                            </div>
                        </div>
                        <!-- TR Amount -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="trAmount">TR Amount</label>
                                <input type="number" class="form-control" id="trAmount" value="<?= htmlspecialchars($row['fr_tr_amt'] ?? '') ?>" min="0" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="fr_fastag_amt">Fastag Amount</label>
                                <input type="number" class="form-control" id="fr_fastag_amt" value="<?= htmlspecialchars($row['fr_fastag_amt'] ?? '') ?>" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="fr_toll_slip_amt">Toll Slip Amount</label>
                                <input type="number" class="form-control" id="fr_toll_slip_amt" value="<?= htmlspecialchars($row['fr_toll_slip_amt'] ?? '') ?>" min="0" required>
                            </div>
                        </div>


                    </div>

                    <h5 class="font-weight-bold">Driver Payment Details</h5>
                    <div class="row mt-2">
                        <!-- Driver Payment -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="driverPayment">Driver Payment</label>
                                <input type="number" class="form-control" id="driverPayment" value="<?= htmlspecialchars($row['fr_driver_payment'] ?? '') ?>" min="0" required>
                            </div>
                        </div>
                        <?php
                        $bill_client_name = $row['client_name'];
                        ?>
                        <input type="hidden" id="clientName" value="<?php echo $bill_client_name; ?>">
                        <?php
                        if (stripos($bill_client_name, 'tata') !== false) { ?>

                            <!-- PF Amount -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="smlPfAmount">PF Amount</label>
                                    <input type="number" class="form-control" id="smlPfAmount" placeholder="PF Amount" readonly>
                                </div>
                            </div>
                            <!-- ESIC Amount -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="fr_esic">ESIC Amount</label>
                                    <input type="number" class="form-control" id="fr_esic" placeholder="ESIC Amount" readonly>
                                </div>
                            </div>

                        <?php } else { ?>
                            <input type="hidden" name="smlPfAmount" id="smlPfAmount" value="0">
                            <input type="hidden" name="fr_esic" id="fr_esic" value="0">
                        <?php } ?>

                        <input type="hidden" name="driver_pymt_total" id="driver_pymt_total">
                    </div>

                    <h5 class="font-weight-bold">Driver Incentives</h5>
                    <div class="row">
                        <div class="col">
                            <div class="form-group">

                                <?php if (!empty($row['driver_inc_remark']) || !empty($row['fr_driver_inc'])) : ?>
                                    <div id="driverIncentiveContainer" class="col-12 mb-3">

                                        <?php
                                        // Split the existing values into arrays
                                        $driver_inc_remark = explode(',', $row['driver_inc_remark']);
                                        $fr_driver_inc = explode(',', $row['fr_driver_inc']);

                                        // Loop through the existing values and create input boxes
                                        for ($i = 0; $i < count($driver_inc_remark); $i++) :
                                            $for_what = htmlspecialchars(trim($driver_inc_remark[$i]));
                                            $how_much_amt = htmlspecialchars(trim($fr_driver_inc[$i]));
                                        ?>
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="mr-3 col-6">
                                                    <label class="mb-1">Remarks</label>
                                                    <div class="input-group">

                                                        <textarea class="form-control" rows="1" required><?php echo $for_what; ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="mr-3">
                                                    <label class="mb-1">Incentive</label>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control" value="<?= $how_much_amt ?>">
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
                                <div id="driverIncentiveContainer" class="mb-3">
                                </div>
                                <div id="driverIncentiveContainer1" class="d-flex add_fr_item align-items-center">


                                    <!-- Container for "Remarks" input -->
                                    <div class="mr-3 col-6">
                                        <label for="driver_inc_remark" class="mb-1">Remarks</label>
                                        <div class="input-group">
                                            <textarea class="form-control" id="driver_inc_remark" name="driver_inc_remark" rows="1" placeholder="Remarks"></textarea>
                                        </div>
                                    </div>

                                    <!-- Container for "Incentive" input -->
                                    <div class="mr-3">
                                        <label for="fr_driver_inc" class="mb-1">Incentive</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="fr_driver_inc" placeholder="Incentive">
                                            <div class="input-group-append">
                                                <button class="btn btn-success" type="button" id="addIncentiveBtn">
                                                    <i class="fa fa-plus"></i> Add
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mr-3">
                                        <label for="driver_inc_total" class="mb-1">Total</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="driver_inc_total" placeholder="Total" style="width: 200px;" readonly>
                                        </div>
                                    </div>
                                </div>
                                <script>
                                    $(document).ready(function() {
                                        // Restrict input of commas in the specified textareas and inputs
                                        $('#driver_inc_remark, #fr_driver_inc').on('keydown', function(event) {
                                            if (event.key === ',') {
                                                event.preventDefault();
                                            }
                                        });
                                    });
                                </script>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Ali Expense -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="fr_ali_expense">Ali Expense</label>
                                <input type="number" class="form-control" id="fr_ali_expense" value="<?= htmlspecialchars($row['fr_ali_expense'] ?? '') ?>" min="0" required>
                            </div>
                        </div>
                        <!-- Miscellaneous -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="miscellaneous">Miscellaneous / Extra Expense</label>
                                <input type="number" class="form-control" id="miscellaneous" value="<?= htmlspecialchars($row['fr_misc'] ?? '') ?>" min="0" required>
                            </div>
                        </div>
                        <!-- Total -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="total">Total</label>
                                <input type="number" class="form-control" id="total" placeholder="Total" readonly>
                            </div>
                        </div>
                        <?php
                        $bill_client_name = $row['client_name'];
                        ?>
                        <input type="hidden" id="clientName" value="<?php echo $bill_client_name; ?>">
                        <?php
                        if (stripos($bill_client_name, 'tata') !== false) { ?>
                            <small><b>FR = </b> In-hand Diesel + Pump Total Fuel Price + Toll + Tax + TR Amount + Fastag Amount + Toll Amount + Driver Payment + PF + ESIC + Driver Incentive Total + Ali + Miss </small>


                        <?php } else { ?>

                            <small><b>FR = </b> In-hand Diesel + Pump Total Fuel Price + Toll + Tax + TR Amount + Fastag Amount + Toll Amount + Driver Payment + Driver Incentive Total + Ali + Miss </small>
                        <?php  } ?>
                    </div>

                    <div class="text-right">
                        <button type="submit" class="btn btn-primary" id="update_data">Submit</button>
                    </div>
                </form>
            </div>
        </div>



        <script>
            "use strict";
            $(document).ready(function() {
                fuel_consumption();
                fuel_amt();
                fuel_cons_eql();
                pump_total_price();
                inHand_total_price();
                driver_payment_total();
                addincTotal();
                updateTotal();
                $('#addIncentiveBtn').on('click', function() {
                    // Get values from input fields
                    const forWhatValue = $('#driver_inc_remark').val();
                    const howMuchValue = $('#fr_driver_inc').val();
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
                    $('#driver_inc_remark').val('');
                    $('#fr_driver_inc').val('');
                    // Create a new row of input fields with a remove button
                    const newFieldRow = `
                      <div class="d-flex align-items-center mb-3">
                    <div class="mr-3 col-6">
                      <label class="mb-1">Remarks</label>
                      <div class="input-group">
                       <textarea class="form-control" name="driver_inc_remark" rows="1" required>${forWhatValue}</textarea>
                           </div>
                                                </div>
                          <div class="mr-3">
                                 <label class="mb-1">Incentive</label>
                                  <div class="input-group">
                             <input type="number" class="form-control" value="${howMuchValue}">
                                <div class="input-group-append">
                                 <button class="btn btn-danger removeBtn" type="button">
                                 <i class="fa fa-trash"></i> Remove
                                </button>
                             </div>
                               </div>
                             </div>
                                 </div>
                                          `;
                    $('#driverIncentiveContainer').prepend(newFieldRow);
                    addincTotal();
                    updateTotal();
                });
                $('#driverIncentiveContainer').on('click', '.removeBtn', function() {
                    const row = $(this).closest('.d-flex');
                    const forWhatValue = row.find('textarea[name="driver_inc_remark"]').val();
                    const howMuchValue = row.find('input[type="number"]').val();
                    const id = "<?= $id ?>";
                    Swal.fire({
                        title: 'Are you sure?',
                        text: `Do you want to remove this entry: ${forWhatValue} with incentive ${howMuchValue}?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, Remove it!',
                        cancelButtonText: 'No, Keep it',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                method: "POST",
                                url: "remove_inc.php",
                                data: {
                                    id: id,
                                    pod_for_what: forWhatValue,
                                    pod_how_much_amt: howMuchValue
                                },
                                success: function(response) {
                                    const data = JSON.parse(response);
                                    if (data.success) {
                                        row.remove();
                                        addincTotal();
                                        updateTotal();
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Removed!',
                                            text: 'The entry has been removed successfully.'
                                        });
                                    } else {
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
                            Swal.fire({
                                icon: 'info',
                                title: 'Cancelled',
                                text: 'The entry is not removed.'
                            });
                        }
                    });
                });
                var fuelCon = 0;

                function fuel_consumption() {
                    var kilometer = parseFloat($('#kilometer').val()) || 0;
                    var average = parseFloat($('#average').val()) || 0;
                    fuelCon = kilometer / average;
                    if (!isNaN(fuelCon) && fuelCon > 0) {
                        $('#fuelConsumption').val(fuelCon.toFixed(2));
                    } else {
                        $('#fuelConsumption').val('');
                        fuelCon = 0;
                    }
                }
                $(document).on('input change', '#kilometer', function() {
                    fuel_consumption();
                    updateTotal();
                });

                function fuel_amt() {
                    var fuel_consumption = parseFloat($('#fuelConsumption').val());
                    var fuelPrice = parseFloat($('#fuelPrice').val());
                    var fuelAmount = fuel_consumption * fuelPrice;
                    if (!isNaN(fuelAmount)) {
                        $('#fuelAmount').val(fuelAmount.toFixed(2));
                        $('#inHandDiesel').prop('disabled', false);
                        $('#pumpDiesel').prop('disabled', false);
                    } else {
                        $('#fuelAmount').val('');
                        $('#inHandDiesel').prop('disabled', true);
                        $('#pumpDiesel').prop('disabled', true);
                    }
                }
                $(document).on('input change', '#fuelPrice,#kilometer,#fuelConsumption', function() {
                    fuel_amt();
                    updateTotal();
                });

                function fuel_cons_eql() {
                    var inHandDiesel = parseFloat($('#inHandDiesel').val()) || 0;
                    var pumpDiesel = parseFloat($('#pumpDiesel').val()) || 0;
                    if (!isNaN(inHandDiesel) && !isNaN(pumpDiesel) && (inHandDiesel > 0 || pumpDiesel > 0)) {
                        var ch_eql = inHandDiesel + pumpDiesel;
                        if (fuelCon > 0 && ch_eql > fuelCon) {
                            var compare = ch_eql - fuelCon;
                            // Define a threshold to avoid showing the alert for very small differences
                            var threshold = 0.01; // You can adjust this value based on your precision requirements
                            if (compare > threshold) {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Distribution of Diesel',
                                    text: `Your Diesel distribution is incorrect. Excess amount: ${compare.toFixed(2)}`,
                                    showConfirmButton: true
                                }).then((result) => {

                                    if (result.isConfirmed) {
                                        $('#inHandDiesel').val('');
                                        $('#pumpDiesel').val('');
                                        $('#fr_in_hand_diesel_total_price').val('');
                                        $('#pumpTotalFuelPrice').val('');
                                    }
                                });
                            }
                        }
                    }
                }
                $(document).on('input change', '#inHandDiesel,#pumpDiesel', function() {
                    fuel_cons_eql();
                });

                function inHand_total_price() {
                    var inHandDiesel = parseFloat($('#inHandDiesel').val());
                    var inHandRate = parseFloat($('#fr_in_hand_diesel_rate').val());

                    if (!isNaN(inHandDiesel) && !isNaN(inHandRate)) {
                        var inHand_tl_price = inHandDiesel * inHandRate;
                        $('#fr_in_hand_diesel_total_price').val(inHand_tl_price.toFixed(2));
                    } else {
                        $('#fr_in_hand_diesel_total_price').val('');
                    }
                }
                $(document).on('input change', '#inHandDiesel, #fr_in_hand_diesel_rate', function() {
                    inHand_total_price();
                    updateTotal();
                });

                function pump_total_price() {
                    var pumpDiesel = parseFloat($('#pumpDiesel').val());
                    var pumpRate = parseFloat($('#pumpRate').val());
                    if (!isNaN(pumpDiesel) && !isNaN(pumpRate)) {
                        var pump_tl_price = pumpDiesel * pumpRate;
                        $('#pumpTotalFuelPrice').val(pump_tl_price.toFixed(2));
                    } else {
                        $('#pumpTotalFuelPrice').val('');
                    }
                }
                $(document).on('input change', '#pumpDiesel, #pumpRate', function() {
                    pump_total_price();
                    updateTotal();
                });

                function driver_payment_total() {
                    var driverPayment = parseFloat($('#driverPayment').val()) || 0;
                    var bill_client_name = $('#clientName').val();
                    console.log('client name:', bill_client_name);
                    var smlPfAmount = 0;
                    var fr_esic = 0;
                    // Only calculate PF and ESIC if the client name contains 'tata'
                    if (bill_client_name.toLowerCase().includes('tata')) {
                        smlPfAmount = driverPayment * 0.12; // PF 12%
                        fr_esic = driverPayment * 0.75 / 100; // ESIC 0.75%
                    } else {
                        // For non-Tata clients, set PF and ESIC to 0
                        smlPfAmount = 0;
                        fr_esic = 0;
                    }
                    // Update PF and ESIC fields with calculated or default values
                    $('#smlPfAmount').val(smlPfAmount.toFixed(2));
                    $('#fr_esic').val(fr_esic.toFixed(2));
                    // Calculate the total (driver payment + PF + ESIC)
                    var driver_pymt_total = driverPayment + smlPfAmount + fr_esic;
                    // Update the total payment field
                    if (!isNaN(driver_pymt_total)) {
                        $('#driver_pymt_total').val(driver_pymt_total.toFixed(2));
                    } else {
                        $('#driver_pymt_total').val(''); // Clear if total is invalid
                    }
                }
                $(document).on('input change', '#driverPayment', function() {
                    driver_payment_total();
                    updateTotal();
                });

                function addincTotal() {
                    let total = 0;
                    $('#driverIncentiveContainer input[type="number"]').each(function() {
                        const value = parseFloat($(this).val()) || 0;
                        total += value;
                    });
                    // Update the total field with the calculated total
                    $('#driver_inc_total').val(total.toFixed(2));
                }

                function updateTotal() {
                    let inc_total = 0;
                    $('#driverIncentiveContainer input[type="number"]').each(function() {
                        const value = parseFloat($(this).val()) || 0;
                        inc_total += value;
                    });
                    var inHandDieselPrice = parseFloat($('#fr_in_hand_diesel_total_price').val()) || 0;
                    var pumpTotalFuelPrice = parseFloat($('#pumpTotalFuelPrice').val()) || 0;
                    var toll = parseFloat($('#toll').val()) || 0;
                    var tax = parseFloat($('#tax').val()) || 0;
                    var trAmount = parseFloat($('#trAmount').val()) || 0;
                    var returnFare = parseFloat($('#returnFare').val()) || 0;
                    var driver_py_pf_esic = parseFloat($('#driver_pymt_total').val()) || 0;

                    var fr_fastag_amt = parseFloat($('#fr_fastag_amt').val()) || 0;
                    var fr_toll_slip_amt = parseFloat($('#fr_toll_slip_amt').val()) || 0;

                    var miscellaneous = parseFloat($('#miscellaneous').val()) || 0;
                    var fr_ali_expense = parseFloat($('#fr_ali_expense').val()) || 0;


                    var total = inHandDieselPrice + pumpTotalFuelPrice + toll + tax + trAmount + returnFare + driver_py_pf_esic + inc_total + fr_fastag_amt + fr_toll_slip_amt + fr_ali_expense + miscellaneous;
                    $('#total').val(total.toFixed(2));
                }
                $(document).on('input change', '#driverIncentiveContainer input[type="number"], #fr_in_hand_diesel_total_price,#pumpRate,#driverPayment, #toll, #tax, #trAmount,#fr_fastag_amt,#fr_toll_slip_amt, #returnFare,#fr_ali_expense, #miscellaneous', function() {
                    addincTotal();
                    updateTotal();
                });

                function isPartiallyFilled() {
                    let forWhatValue = $('#driver_inc_remark').val().trim();
                    let howMuchValue = $('#fr_driver_inc').val().trim();
                    return (forWhatValue !== '' && howMuchValue === '') || (forWhatValue === '' && howMuchValue !== '') || (forWhatValue !== '' && howMuchValue !== '');
                }



                $('#frForm').submit(function(e) {
                    // $('#update_data').on('click', function(e) {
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

                    const podForWhatArray = $('#driverIncentiveContainer textarea[name="driver_inc_remark"]').map(function() {
                        return $(this).val();
                    }).get().join(',');
                    console.log("For What: " + podForWhatArray);
                    const podHowMuchAmtArray = $('#driverIncentiveContainer input[type="number"]').map(function() {
                        return $(this).val();
                    }).get().join(',');
                    console.log("podHowMuchAmtArray: " + podHowMuchAmtArray);
                    $.ajax({
                        method: "POST",
                        url: "fr_gen_add.php",
                        data: {
                            id: $('#FR_gen_id').val(),
                            fr_km: $('#kilometer').val(),
                            fr_average: $('#average').val(),
                            fr_fuel: $('#fuelConsumption').val(),
                            fr_fuel_price: $('#fuelPrice').val(),
                            fr_fuel_amt: $('#fuelAmount').val(),
                            fr_in_hand_diesel: $('#inHandDiesel').val(),
                            fr_in_hand_diesel_rate: $('#fr_in_hand_diesel_rate').val(),
                            fr_in_hand_diesel_total_price: $('#fr_in_hand_diesel_total_price').val(),
                            fr_pump_diesel: $('#pumpDiesel').val(),
                            fr_pump_rate: $('#pumpRate').val(),
                            fr_driver_payment: $('#driverPayment').val(),
                            fr_sml_pf: $('#smlPfAmount').val(),
                            fr_esic: $('#fr_esic').val(),
                            fr_pump_total: $('#pumpTotalFuelPrice').val(),
                            fr_toll: $('#toll').val(),
                            fr_tax: $('#tax').val(),
                            fr_tr_amt: $('#trAmount').val(),
                            fr_return_fare: $('#returnFare').val(),
                            fr_fastag_amt: $('#fr_fastag_amt').val(),
                            fr_toll_slip_amt: $('#fr_toll_slip_amt').val(),
                            driver_inc_remark: podForWhatArray,
                            fr_driver_inc: podHowMuchAmtArray,
                            fr_misc: $('#miscellaneous').val(),
                            fr_ali_expense: $('#fr_ali_expense').val(),
                            fr_total: $('#total').val(),
                        },
                        success: function(response) {
                            $('#modal-loader').modal('hide');
                            let responseData = JSON.parse(response);
                            Swal.fire({
                                icon: 'success',
                                title: 'FR Generation Updated Successfully!',
                                html: `The FR Generation has been updated to the system.<br><br><b>Status:</b> ${responseData.status}`,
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

                            Swal.fire({
                                icon: 'error',
                                title: 'Update Failed!',
                                text: 'There was an error updating the FR Generation. Please try again.',
                                timer: 3000,
                                timerProgressBar: true,
                                showConfirmButton: false
                            });
                        }
                    });
                });
            });
        </script>



<?php } else {
        echo "<div class='alert alert-danger'>No record found with ID: {$id}</div>";
    }
} else {
    echo "<div class='alert alert-danger'>Invalid ID</div>";
} ?>