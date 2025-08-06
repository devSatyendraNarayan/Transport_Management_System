<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");

// Check if a custom filename is provided
$filename = isset($_GET['filename']) ? basename($_GET['filename']) : 'exported_data.xls';

// Fetch data from the database
$sql = "SELECT
    -- Allotment and Client Information
    cr_allotment.id AS allotment_id,
    client.name AS client_name,
    branch.branch_name AS branch_name,
    cr_allotment.ship_no AS shipment_number,
    cr_allotment.dealer_name AS dealer_name,
    cr_allotment.dealer_location AS dealer_location,
    CONCAT(distance.from_point, ' - ', distance.to_point) AS delivery_location,
    cr_allotment.chassis_no AS chassis_number,
    cr_allotment.invoice_no AS invoice_number,
    cr_allotment.invoice_date AS invoice_date,
    cr_allotment.engine_no AS engine_number,
    model.model_code AS model_code,
    cr_allotment.lr_no AS lr_number,
    cr_allotment.allotment_date AS allotment_date,
    cr_allotment.created_by AS allotment_created_by,
    cr_allotment.created_date_time AS allotment_created_datetime,

    -- FR Generation Column
    model.average AS average_fuel_consumption,
    distance.distance AS delivery_distance,
    cr_allotment.fr_fuel AS fuel_type,
    cr_allotment.fr_fuel_price AS fuel_price,
    cr_allotment.fr_fuel_amt AS total_fuel_amount,
    cr_allotment.fr_in_hand_diesel AS in_hand_diesel,
    cr_allotment.fr_pump_diesel AS pump_diesel,
    cr_allotment.fr_pump_rate AS pump_rate,
    cr_allotment.fr_driver_payment AS driver_payment,
    cr_allotment.fr_sml_pf AS small_pf,
    cr_allotment.fr_pump_total AS total_pump_amount,
    cr_allotment.fr_toll AS toll_amount,
    cr_allotment.fr_tax AS tax_amount,
    cr_allotment.fr_tr_amt AS transport_amount,
    cr_allotment.fr_return_fare AS return_fare,
    cr_allotment.fr_driver_inc AS driver_income,
    cr_allotment.fr_misc AS miscellaneous_fees,
    cr_allotment.fr_total AS total_fare,
    cr_allotment.fr_updated_by AS fr_updated_by,
    cr_allotment.fr_updated_date_time AS fr_updated_datetime,

    -- Dispatch Column
    cr_allotment.allot_date AS dispatch_allotment_date,
    cr_allotment.coll_date AS collection_date,
    cr_allotment.march_date AS march_date,
    cr_allotment.driver_name AS driver_name,
    cr_allotment.driver_contact_no AS driver_contact_number,
    cr_allotment.driver_dl_no AS driver_dl_number,
    cr_allotment.driver_dl_validity AS driver_dl_validity,
    cr_allotment.way_bill_validity AS way_bill_validity,
    cr_allotment.dis_updated_by AS dispatch_updated_by,
    cr_allotment.dis_updated_date_time AS dispatch_updated_datetime,

    -- Delivery & POD Column
    cr_allotment.pod_received AS pod_received,
    cr_allotment.reach_date AS actual_reach_date,
    cr_allotment.delivery_date AS delivery_date,
    cr_allotment.pod_date AS pod_date,
    cr_allotment.pod_remarks AS pod_remarks,
    cr_allotment.pod_damage_amt AS pod_damage_amount,
    cr_allotment.pod_for_what AS purpose_of_pod,
    cr_allotment.pod_how_much_amt AS pod_amount,
    cr_allotment.pod_del_on_time_delay AS delivery_timing_status,
    cr_allotment.pod_no_of_days AS delay_days,
    cr_allotment.del_pod_updated_by AS pod_updated_by,
    cr_allotment.del_pod_updated_date_time AS pod_updated_datetime,

    -- Billing Column
    cr_allotment.bill_company_code AS billing_company_code,
    cr_allotment.bill_financial_year AS billing_financial_year,
    cr_allotment.bill_invoice_no AS billing_invoice_number,
    cr_allotment.bill_chassis_no AS billing_chassis_number,
    client.vendor_code AS vendor_code,
    cr_allotment.bill_bill_no AS billing_bill_number,
    cr_allotment.bill_gr_no AS billing_gr_number,
    cr_allotment.bill_gr_date AS billing_gr_date,
    cr_allotment.bill_from_code AS billing_from_code,
    cr_allotment.bill_from_name AS billing_from_name,
    cr_allotment.bill_to_code AS billing_to_code,
    cr_allotment.bill_to_destination_name AS billing_to_destination,
    model.model_description AS model_description,
    cr_allotment.bill_billing_distance AS billing_distance,
    cr_allotment.bill_rate_per_km AS billing_rate_per_km,
    cr_allotment.bill_freight_amt AS billing_freight_amount,
    cr_allotment.bill_admin_exp AS billing_admin_expense,
    cr_allotment.bill_bus_rtn_fare AS billing_bus_return_fare,
    cr_allotment.bill_air_check AS billing_air_check,
    cr_allotment.bill_tyre_puncture AS billing_tyre_puncture,
    cr_allotment.bill_extra_diesel AS billing_extra_diesel,
    cr_allotment.bill_toll_expenses AS billing_toll_expenses,
    cr_allotment.bill_road_tax_exp AS billing_road_tax_expense,
    cr_allotment.bill_misc AS billing_miscellaneous,
    cr_allotment.bill_total_enroll AS billing_total_enrollment,
    cr_allotment.bill_total_amt AS billing_total_amount,
    cr_allotment.bill_updated_by AS billing_updated_by,
    cr_allotment.bill_updated_date_time AS billing_updated_datetime,

    -- IDs
    cr_allotment.client_id AS allotment_client_id,
    cr_allotment.branch_id AS allotment_branch_id,
    cr_allotment.delivery_point_id AS delivery_point_id,
    cr_allotment.model_id AS model_id,
    cr_allotment.fr_km AS fuel_km,
    cr_allotment.fr_average AS average_fuel_consumption,
    cr_allotment.bill_vendor_code AS billing_vendor_code,
    cr_allotment.bill_model_no AS billing_model_number,

    -- Unique No and Status
    cr_allotment.full_sl AS unique_number,
    cr_allotment.status AS allotment_status
FROM
    cr_allotment
INNER JOIN client ON cr_allotment.client_id = client.id
INNER JOIN branch ON cr_allotment.branch_id = branch.id
INNER JOIN model ON cr_allotment.model_id = model.id
INNER JOIN distance ON cr_allotment.delivery_point_id = distance.id;
";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    // Prepare data for export
    $output = '';

    // Output column headings
    $output .= "Allotment ID\tClient Name\tBranch Name\tShipment Number\tDealer Name\tDealer Location\tDelivery Location\tChassis Number\tInvoice Number\tInvoice Date\tEngine Number\tModel Code\tLR Number\tAllotment Date\tAllotment Created By\tAllotment Created Datetime\tAverage Fuel Consumption\tDelivery Distance\tFuel Type\tFuel Price\tTotal Fuel Amount\tIn-Hand Diesel\tPump Diesel\tPump Rate\tDriver Payment\tSmall PF\tTotal Pump Amount\tToll Amount\tTax Amount\tTransport Amount\tReturn Fare\tDriver Income\tMiscellaneous Fees\tTotal Fare\tFR Updated By\tFR Updated Datetime\tDispatch Allotment Date\tCollection Date\tMarch Date\tDriver Name\tDriver Contact Number\tDriver DL Number\tDriver DL Validity\tWay Bill Validity\tDispatch Updated By\tDispatch Updated Datetime\tPOD Received\tActual Reach Date\tDelivery Date\tPOD Date\tPOD Remarks\tPOD Damage Amount\tPurpose of POD\tPOD Amount\tDelivery Timing Status\tDelay Days\tPOD Updated By\tPOD Updated Datetime\tBilling Company Code\tBilling Financial Year\tBilling Invoice Number\tBilling Chassis Number\tVendor Code\tBilling Bill Number\tBilling GR Number\tBilling GR Date\tBilling From Code\tBilling From Name\tBilling To Code\tBilling To Destination\tModel Description\tBilling Distance\tBilling Rate Per KM\tBilling Freight Amount\tBilling Admin Expense\tBilling Bus Return Fare\tBilling Air Check\tBilling Tyre Puncture\tBilling Extra Diesel\tBilling Toll Expenses\tBilling Road Tax Expense\tBilling Miscellaneous\tBilling Total Enrollment\tBilling Total Amount\tBilling Updated By\tBilling Updated Datetime\tAllotment Client ID\tAllotment Branch ID\tDelivery Point ID\tModel ID\tFuel KM ID\tAverage Fuel Consumption ID\tBilling Vendor Code ID\tBilling Model Number ID\tUnique Number\tAllotment Status\n";

    // Output data rows
    while ($row = $result->fetch_assoc()) {
        // Ensure data is properly escaped for Excel
        $escapedRow = array_map(function ($value) {
            return '"' . str_replace('"', '""', $value) . '"'; // Escape double quotes
        }, $row);
        $output .= implode("\t", $escapedRow) . "\n";
    }

    // Output the data
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    echo $output;
} else {
   // Set an error response
   header('HTTP/1.1 500 Internal Server Error');
   echo "No results found.";
}

// Close connection
$conn->close();
