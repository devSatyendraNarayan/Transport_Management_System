<?php
error_reporting(0);
include("../../inc/db_conn.php");

$querydutylog  =  mysqli_query($conn,"SELECT driver_id,vehicle_id FROM location_logs WHERE vehicle_id!='0' GROUP BY driver_id ORDER BY id DESC"); 
$all = array();
while($duty_logs = mysqli_fetch_assoc($querydutylog))
{
    $driver = array();
    $driverid     = @$duty_logs['driver_id'];
    $vehicle_id     = @$duty_logs['vehicle_id'];
    $vehicleList=mysqli_fetch_assoc(mysqli_query($conn,"SELECT `vehicle_no` FROM `vehicle` WHERE id='$vehicle_id'"));
    
    // $allLocations = mysqli_fetch_assoc(mysqli_query($sqlcon,"SELECT *,location_logs.id AS id2,location_logs.date_time AS locationdt FROM location_logs LEFT JOIN users ON users.id=location_logs.user_id WHERE location_logs.user_id = $driverid order by location_logs.id DESC")); 
   $allLocations = mysqli_fetch_assoc(mysqli_query($conn,"SELECT location_logs.lat,location_logs.log,location_logs.datetime AS locationdt FROM location_logs where driver_id  ='$driverid' ORDER BY id DESC"));
    // echo "SELECT  location_logs.lat , location_logs.long ,location_logs.date_time AS locationdt,name,mobile_no,ride_id FROM location_logs LEFT JOIN users ON users.id=location_logs.user_id WHERE location_logs.user_id = $driverid order by location_logs.id DESC<br>";
    $driver['lat']  = @$allLocations['lat'];
    $driver['log'] = @$allLocations['log'];
    $datetimeLocationlog = date('d-m-Y H:i:s',strtotime(@$allLocations['locationdt']));
  
    $driver['date_time_display'] = @$datetimeLocationlog;
    $driver['name']= $vehicleList['vehicle_no'];
    $driver['img']  = "dist/img/car-2.png";

    $all[] = $driver;
   
   
}
echo json_encode($all);


?>