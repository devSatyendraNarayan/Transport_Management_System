<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");

$unit = $_REQUEST['unit'];
$role = $_REQUEST['role'];
$force = $_REQUEST['force_sync'];
$submit = $_REQUEST['submit'];
$currentPage = $_REQUEST['draw'];
$start =     $_REQUEST['start'];
$length =     $_REQUEST['length'] + $start;
$search =     $_REQUEST['search']['value'];



//$limataion = " ORDER By id DESC OFFSET $start ROWS FETCH NEXT $length ROWS ONLY ";

$limataion = " WHERE a.row >= '$start' and a.row <= '$length' ";

if ($unit != "ALL" && $unit != "") {
  $a .= " AND unit_id = '$unit'";
} else {
  if ($_SESSION['role'] == '1') {
    $a .= " AND unit_id='" . $_SESSION['unit'] . "'";
  } elseif ($_SESSION['role'] == '2') {
    $a .= " AND unit_id='" . $_SESSION['unit'] . "'";
  } else {
    $a .= "";
  }
}
if ($role || $role == 0) {
  if ($role != "ALL" && $role != "") {
    $a .= " AND [user].role = '$role'";
  }
}
if ($force) {
  if ($force != "ALL" || $force != "") {
    if ($force == "checked") {
      $a .= " AND [user].force_sync ='$force'";
    } elseif ($force == "un_checked") {
      $a .= "AND [user].force_sync ='$force'";
    } else {
      $a .= "";
    }
  }
}




//$limataion
/* $sql = "SELECT  [user].*, ROW_NUMBER() OVER (ORDER BY [user].id DESC) AS row FROM [user] INNER JOIN unit ON unit.id = [user].unit_id WHERE [user].is_deleted = 'N' $a $limataion"; */
if ($search) {
  $totalrecords = sqlsrv_fetch_array(sqlsrv_query($conn, "SELECT COUNT([user].id) as num from [user]
Inner join unit on unit.id = [user].unit_id WHERE [user].is_deleted = 'N' Where ( user_name LIKE '%$search%' OR phone LIKE '%$search%' OR email LIKE '%$search%'  ) $a"));
  $data = array();
  //$a .= " AND ( user_name LIKE '%$search%' OR phone LIKE '%$search%' OR email LIKE '%$search%'  ) ";

  $sql = "SELECT * FROM ( SELECT [user].*,ROW_NUMBER() OVER (ORDER BY [user].id DESC) as row from [user]
INNER JOIN unit ON unit.id = [user].unit_id Where [user].is_deleted = 'N') a  Where ( user_name LIKE '%$search%' OR phone LIKE '%$search%' OR email LIKE '%$search%'  ) $a ORDER By id DESC OFFSET $start ROWS FETCH NEXT $length ROWS ONLY";
} elseif ($submit) {
  $totalrecords = sqlsrv_fetch_array(sqlsrv_query($conn, "SELECT COUNT([user].id) as num from [user]
Inner join unit on unit.id = [user].unit_id WHERE [user].is_deleted = 'N' $a"));
  $data = array();
  $sql = "SELECT [user].*,ROW_NUMBER() OVER (ORDER BY [user].id DESC) as row from [user] INNER JOIN unit ON unit.id = [user].unit_id Where [user].is_deleted = 'N' $a ORDER By id DESC OFFSET $start ROWS FETCH NEXT $length ROWS ONLY ";
} else {
  $totalrecords = sqlsrv_fetch_array(sqlsrv_query($conn, "SELECT COUNT([user].id) as num from [user]
Inner join unit on unit.id = [user].unit_id WHERE [user].is_deleted = 'N' $a"));
  $data = array();
  $sql = "SELECT * FROM ( SELECT [user].*,ROW_NUMBER() OVER (ORDER BY [user].id DESC) as row from [user]
INNER JOIN unit ON unit.id = [user].unit_id Where [user].is_deleted = 'N') a $limataion  $a";
}
//echo $sql;


/* echo "SELECT * FROM ( SELECT [user].*,ROW_NUMBER() OVER (ORDER BY [user].id DESC) as row from [user]
INNER JOIN unit ON unit.id = [user].unit_id Where [user].is_deleted = 'N') a $limataion $limataion1 $a"; */
$resultset = sqlsrv_query($conn, $sql);
$data = array();
$count = 1;

while ($rows = sqlsrv_fetch_array($resultset)) {

  $id = $rows['id'];
  $check_login = sqlsrv_fetch_array(sqlsrv_query($conn, "SELECT id FROM login_logs Where crp_id = '$id' Order By id desc"));
  $sync = sqlsrv_fetch_array(sqlsrv_query($conn, "SELECT id FROM sync_data Where user_id = '$id'"));
  $force_sync =  $rows['force_sync'];
  $response['user_name'] = $rows['user_name'];
  $response['email'] = $rows['email'];
  $response['mobile'] = $rows['phone'];
  if ($rows['role'] == '0') {
    $response['role'] = 'Super Admin';
  } elseif ($rows['role'] == '1') {
    $response['role'] = 'Admin';
  } else {
    $response['role'] = 'User';
  }
  $force_switch_btn = '<div class="form-check form-switch">
			<input style="padding-left:0em;margin-left:0em;" onChange="setForceSync(this.value,this)" class="form-check-input" type="checkbox" value="' . $id . '" ' . $force_sync . '  id="flexSwitchCheckDefault">
			</div>';
  $response['force_sync'] = $force_switch_btn;
  $reset_button = '<button type="button" class="btn btn-info btn-sm update" id="reset_password" data-id="' . $id . '"
			>Reset Password</button>';
  $response['reset_password'] = $reset_button;
  $logout_btn = '<button type="button" class="btn btn-warning btn-sm update" data-id="' . $rows['id'] . '" data-toggle="modal" data-keyboard="false" data-backdrop="static" data-target="#modal-login_logs"
			>Logs</button>';
  if ($check_login['id']) {
    $response['logout'] = $logout_btn;
  } else {
    $response['logout'] = "";
  }
  $sync_logs = '<button type="button" class="btn btn-secondary btn-sm" data-id="' . $rows['id'] . '" data-toggle="modal" data-keyboard="false" data-backdrop="static" data-target="#modal-sync_logs"
			>Logs</button>';
  if ($sync['id']) {
    $response['sync_logs'] = $sync_logs;
  } else {
    $response['sync_logs'] = "";
  }
  $edit_btn = '<button type="button" class="btn btn-success btn-sm update" data-toggle="modal" data-keyboard="false" data-backdrop="static" data-target="#modal-update"
			data-id="' . $rows['id'] . '"
			data-name="' . $rows['user_name'] . '"
			data-email="' . $rows['email'] . '"
			data-phone="' . $rows['phone'] . '"
			data-role="' . $rows['role'] . '"
			data-unit="' . $rows['unit_id'] . '"
			>Edit</button>';
  $response['edit'] = $edit_btn;
  $delete_btn = '<button type="button" class="btn btn-danger btn-sm update" id="delete" data-id="' . $rows['id'] . '"
			>Delete</button>';
  $response['delete'] = $delete_btn;


  $button = "";
  $draft = "";


  //$return = "5";
  //$button = '<a class="btn btn-info btn-sm" href="baseline_data_draft.php?id="'.urlencode(base64_encode($rows['id'])).'">Return</a>';
  //$response['edit'] = $draft;
  //$response['delete'] = @$button;
  $data[] = $response;
}
if ($totalrecords['num']) {
  $totalCount = $totalrecords['num'];
} else {
  $totalCount = 0;
}
$results = array(
  "sEcho" => $currentPage,
  "iTotalRecords" => $totalCount,
  "iTotalDisplayRecords" => $totalCount,
  "data" => $data
);
echo json_encode($results);
