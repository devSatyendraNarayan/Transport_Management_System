<?php
include("inc/db_conn.php");
$qw   = mysqli_query($conn, "SELECT * from activity_vehicle where id='218'");
$data = mysqli_fetch_assoc($qw);
$worker_start_datetime=$data['worker_start_datetime'];
$worker_complete_datetime=$data['worker_complete_datetime'];
$worker_start_date=date('Y-m-d',strtotime($worker_start_datetime));
$worker_start_time=date('H:i',strtotime($worker_start_datetime)-19800);
$worker_complete_date=date('Y-m-d',strtotime($worker_complete_datetime));
$worker_complete_time=date('H:i',strtotime($worker_complete_datetime)-19800);
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL,"http://track.setrack.in/api/reports/summary?from=".$worker_start_date."T".$worker_start_time.":00.000Z&to=".$worker_complete_date."T".$worker_complete_time.":00.000Z&timeSlot=null&mail=false&deviceId=93406");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$headers = [
    'Authorization: Basic YW5tb3VsZ3BzOjEyMzQ1Ng==',
];
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
$server_output = curl_exec ($ch);
curl_close ($ch);
$server_output=json_decode($server_output);
$distance=round($server_output[0]->distance,2);
$avg_speed=round($server_output[0]->averageSpeed*2,2);
$tt="not req";
echo $area_cov=$distance*$tt;
?>