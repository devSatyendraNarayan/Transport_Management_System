<?php
session_start();
$usName = $_SESSION['username'];
$myid=$_SESSION['userid'];
if((!isset($_SESSION['is_authenticated']))&&($_SESSION['is_authenticated'] != 1))
{
	header("location:../index.php");
}
if ($_SESSION['role'] != '0')
{
$filename = basename($_SERVER['REQUEST_URI']);
if ($pg == "details.php" || $pg == "print_report.php")
{
$ex1 =explode('?',$filename);
$ex =explode('/',$ex1[0]);
}
else
{
$ex =explode('/',$filename);
}
$check  = $_SESSION['allowed_file'];
if(!array_intersect($ex, $check)){

     header("location:./dashboard.php");
 }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>GGR_TRANSPORT | Dashboard </title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- IonIcons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

  <!-- DataTables -->
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

  <!-- Select2 -->
  <link rel="stylesheet" href="plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

    <!-- daterange picker -->
   <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">

  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">

  <!-- CSS only -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- JavaScript Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</head>
<style>
.verror
{
	border:1px solid #B10101;
}
.verror:focus
{
	border:1px solid #B10101;
}
</style>
<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
            </a>
                </li>
                <!-- li class="nav-item d-none d-sm-inline-block">
                    <a href="#" class="nav-link">Contact</a>
                </li> -->
            </ul><img src="dist/img/toplogo.png" style="max-width:44%;height:auto;" />
            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../logout.php" role="button">
                    <p>Logout</p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->
        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
                  <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user panel (optional) -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <!-- <div class="image">
                        <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image" />
                    </div> -->
                    <div class="info">
                        <a href="#" class="d-block"><?php echo ucfirst($usName); ?><br></a>
                            <?php
                                if($_SESSION['role']=='0'){?>
                                        <a href="#" class="d-block">(Super Admin)</a>
                             <?php   }else{
                                 $roleList=mysqli_fetch_assoc(mysqli_query($conn,"SELECT `rolename` FROM `role_master` WHERE id='".$_SESSION['role']."'")); ?>
                                 <a href="#" class="d-block"><?php echo '('.ucfirst($roleList['rolename']).')'; ?></a>
                           <?php  }
                            ?>
                    </div>
                </div>
                <!-- SidebarSearch Form -->
                <div class="form-inline">
                    <div class="input-group" data-widget="sidebar-search">
                        <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search" />
                        <div class="input-group-append">
                            <button class="btn btn-sidebar">
                                <i class="fas fa-search fa-fw fas fa-th"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <!-- Add icons to the links using the .nav-icon class with font-awesome or any other icon font library -->
                        <li class="nav-item <?php if ($head0=="employee") { echo "active"; }?>">
                            <a href="dashboard.php" class="nav-link <?php if ($head0=="employee") { echo "active"; }?>">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>
                                    Dashboard
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                        </li>
                        <?php if( in_array("role.php",$_SESSION['allowed_file'] ) || in_array("vehicle.php",$_SESSION['allowed_file'] ) || in_array("driver.php",$_SESSION['allowed_file'] )
                                    || in_array("activity.php",$_SESSION['allowed_file'] ) || in_array("zone.php",$_SESSION['allowed_file'] ) ||
                                    in_array("department.php",$_SESSION['allowed_file'] ) || in_array("inspection_checklist_master.php",$_SESSION['allowed_file'] ) ||
                                    in_array("inspection_checklist_child.php",$_SESSION['allowed_file'] ) || in_array("job.php",$_SESSION['allowed_file'] ) || in_array("user.php",$_SESSION['allowed_file'] ) ||
                                    in_array("unit.php",$_SESSION['allowed_file'] )  || $_SESSION['role']=='0'){ ?>

                                <li class="nav-item <?php if ($head=="employee") { echo "menu-open"; }?>">
                                <a href="#" class="nav-link <?php if ($head=="employee") { echo "active"; }?>">
                                     <i class="nav-icon fas fa-copy"></i>
                                        <p> Masters <i class="fas fa-angle-left right"></i></p>
                                </a>
                                    <ul class="nav nav-treeview" <?php if ($head1=="employee") { echo "style='display:block;'"; }?>>
                                        <?php if(in_array("role.php",$_SESSION['allowed_file'] ) || $_SESSION['role']=='0'){ ?>
                                            <li class="nav-item">
                                                <a href="role.php" class="nav-link <?php if ($page=="role") { echo "active"; }?>">
                                                <i class="nav-icon fas fa-user"></i>
                                                <p>Role</p>
                                                </a>
                                            </li>
                                        <?php } ?>
                                       <?php if(in_array("vehicle.php",$_SESSION['allowed_file'] ) || $_SESSION['role']=='0'){ ?>
                                            <li class="nav-item">
                                                <a href="vehicle.php" class="nav-link <?php if ($page=="vehicle") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-car"></i>
                                                <p>Vehicle</p>
                                                </a>
                                            </li>
                                        <?php
										} ?>
                                        <?php if(in_array("driver.php",$_SESSION['allowed_file'] ) || $_SESSION['role']=='0'){ ?>
                                            <li class="nav-item">
                                                <a href="driver.php" class="nav-link <?php if ($page=="driver") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-user"></i>
                                                <p>Driver</p>
                                                </a>
                                            </li>
                                        <?php } ?>
                                        <?php if(in_array("activity.php",$_SESSION['allowed_file'] ) || $_SESSION['role']=='0'){ ?>
                                            <li class="nav-item">
                                                <a href="activity.php" class="nav-link <?php if ($page=="activity") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-user"></i>
                                                <p>Activity</p>
                                                </a>
                                            </li>
                                        <?php
										} ?>
                                        <?php if(in_array("zone.php",$_SESSION['allowed_file'] ) || $_SESSION['role']=='0'){ ?>
                                            <li class="nav-item">
                                                <a href="zone.php" class="nav-link <?php if ($page=="zone") { echo "active"; }?>">
                                                <i class="nav-icon fas fa-user"></i>

                                                <p>Location</p>
                                                </a>
                                            </li>
                                        <?php } ?>

                                        <?php if(in_array("department.php",$_SESSION['allowed_file'] ) || $_SESSION['role']=='0'){ ?>
                                            <li class="nav-item">
                                                <a href="department.php" class="nav-link <?php if ($page=="department") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-home"></i>
                                                <p>Department</p>
                                                </a>
                                            </li>
                                        <?php } ?>

                                        <?php if(in_array("inspection_checklist_master.php",$_SESSION['allowed_file'] ) || $_SESSION['role']=='0'){ ?>
                                            <li class="nav-item">
                                                <a href="inspection_checklist_master.php" class="nav-link <?php if ($page=="inspection_checklist_master") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-user"></i>
                                                <p>Inspection Checklist Masters</p>
                                                </a>
                                            </li>
                                        <?php } ?>

                                        <?php if(in_array("inspection_checklist_child.php",$_SESSION['allowed_file'] ) || $_SESSION['role']=='0'){ ?>
                                            <li class="nav-item">
                                                <a href="inspection_checklist_child.php" class="nav-link <?php if ($page=="inspection_checklist_child") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-user"></i>
                                                <p>Inspection Checklist Child</p>
                                                </a>
                                            </li>
                                        <?php } ?>

                                        <?php if(in_array("job.php",$_SESSION['allowed_file'] ) || $_SESSION['role']=='0'){ ?>
                                            <li class="nav-item">
                                                <a href="job.php" class="nav-link <?php if ($page=="job") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-briefcase"></i>
                                                <p>Job</p>
                                                </a>
                                            </li>
                                        <?php } ?>

                                        <?php if(in_array("user.php",$_SESSION['allowed_file'] ) || $_SESSION['role']=='0'){ ?>
                                            <li class="nav-item">
                                                <a href="user.php" class="nav-link <?php if ($page=="user") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-user"></i>
                                                <p> User</p>
                                                </a>
                                            </li>
                                        <?php
										} ?>

                                        <?php if(in_array("unit.php",$_SESSION['allowed_file'] ) || $_SESSION['role']=='0'){ ?>
                                            <li class="nav-item">
                                                <a href="unit.php" class="nav-link <?php if ($page=="unit") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-user"></i>
                                                    <p>Unit</p>
                                                </a>
                                            </li>
                                           <?php
										   } ?>
									  </ul>
                                  </li>

                        <?php
						} ?>
                        <?php if( in_array("list_schedule.php",$_SESSION['allowed_file'] ) || in_array("upcoming.php",$_SESSION['allowed_file'] ) ||
                        in_array("pending_supervisor.php",$_SESSION['allowed_file'] ) ||in_array("pending_worker.php",$_SESSION['allowed_file'] )
                        || in_array("pending_siteincharge.php",$_SESSION['allowed_file'] )||in_array("complete.php",$_SESSION['allowed_file'] )|| $_SESSION['role']=='0'){ ?>

						<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <!-- Add icons to the links using the .nav-icon class with font-awesome or any other icon font library -->
                        <li class="nav-item <?php if ($head0=="list_schedule") { echo "active"; }?>">
                            <a href="schedule.php" class="nav-link <?php if ($head0=="list_schedule") { echo "active"; }?>">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>
                                    Schedule a Activity
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                        </li>
						</ul>
						 <li class="nav-item <?php if ($head=="list_schedule") { echo "menu-open"; }?>">
                            <a href="#" class="nav-link <?php if ($head=="list_schedule") { echo "active"; }?>">
                                <i class="nav-icon fas fa-copy"></i>
                                <p> List of Schedule Activity <i class="fas fa-angle-left right"></i></p>
                            </a>
							  <ul class="nav nav-treeview" <?php if ($head=="list_schedule") { echo "style='display:block;'"; }?>>
                                        <?php if(in_array("list_schedule.php",$_SESSION['allowed_file'] ) || $_SESSION['role']=='0'){ ?>
                                            <li class="nav-item">
                                                <a href="list_schedule.php" class="nav-link <?php if ($page=="list_schedule") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-user"></i>
                                                <p>All</p>
                                                </a>
                                            </li>
                                        <?php } ?>
							</ul>
							<ul class="nav nav-treeview" <?php if ($head1=="list_schedule") { echo "style='display:block;'"; }?>>
                                        <?php if(in_array("upcoming.php",$_SESSION['allowed_file'] ) || $_SESSION['role']=='0'){ ?>
                                            <li class="nav-item">
                                                <a href="upcoming.php" class="nav-link <?php if ($page=="upcoming") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-user"></i>
                                                <p>Upcoming</p>
                                                </a>
                                            </li>

                                        <?php } ?>
							</ul>
							 <ul class="nav nav-treeview" <?php if ($head1=="list_schedule") { echo "style='display:block;'"; }?>>
                                        <?php if(in_array("pending_supervisor.php",$_SESSION['allowed_file'] ) || $_SESSION['role']=='0'){ ?>
                                            <li class="nav-item">
                                                <a href="pending_supervisor.php" class="nav-link <?php if ($page=="pending_supervisor") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-user"></i>
                                                <p>Pending With Supervisor</p>
                                                </a>
                                            </li>

                                        <?php } ?>
							</ul>
							<ul class="nav nav-treeview" <?php if ($head1=="list_schedule") { echo "style='display:block;'"; }?>>
                                        <?php if(in_array("pending_worker.php",$_SESSION['allowed_file'] ) || $_SESSION['role']=='0'){ ?>
                                            <li class="nav-item">
                                                <a href="pending_worker.php" class="nav-link <?php if ($page=="pending_worker") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-user"></i>
                                                <p>Pending With Driver</p>
                                                </a>
                                            </li>

                                        <?php } ?>
							</ul>
							<ul class="nav nav-treeview" <?php if ($head1=="list_schedule") { echo "style='display:block;'"; }?>>
                                        <?php if(in_array("pending_siteincharge.php",$_SESSION['allowed_file'] ) || $_SESSION['role']=='0'){ ?>
                                            <li class="nav-item">
                                                <a href="pending_siteincharge.php" class="nav-link <?php if ($page=="pending_siteincharge") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-user"></i>
                                                <p>Pending With Siteincharge</p>
                                                </a>
                                            </li>

                                        <?php } ?>
							</ul>
							<ul class="nav nav-treeview" <?php if ($head1=="list_schedule") { echo "style='display:block;'"; }?>>
                                        <?php if(in_array("complete.php",$_SESSION['allowed_file'] ) || $_SESSION['role']=='0'){ ?>
                                            <li class="nav-item">
                                                <a href="complete.php" class="nav-link <?php if ($page=="complete") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-user"></i>
                                                <p>Completed</p>
                                                </a>
                                            </li>

                                        <?php } ?>
							</ul>
							</li>
							<?php
							} ?>
							 <li class="nav-item <?php if ($head=="report_list") { echo "menu-open"; }?>">
                            <a href="#" class="nav-link <?php if ($head=="report_list") { echo "active"; }?>">

                            <i class="nav-icon fas fa-copy"></i>
                                <p> Report <i class="fas fa-angle-left right"></i></p>
                            </a>
							    <ul class="nav nav-treeview" <?php if ($head=="report_list") { echo "style='display:block;'"; }?>>

                                            <li class="nav-item">
                                                <a href="report.php" class="nav-link <?php if ($page=="report") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-user"></i>
                                                <p>MIS</p>
                                                </a>
                                            </li>
                                </ul>
								   <ul class="nav nav-treeview" <?php if ($head=="report_list") ?>>
                                            <li class="nav-item">
                                                <a href="job_report.php" class="nav-link <?php if ($page=="job_report") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-user"></i>
                                                <p>Job Report</p>
                                                </a>
                                            </li>
											</ul>
											 <ul class="nav nav-treeview" <?php if ($head=="report_list") { echo "style='display:block;'"; }?>>
											 <li class="nav-item">
                                                <a href="live_tracking.php" class="nav-link <?php if ($page=="live_tracking") { echo "active"; }?>">
                                                    <i class="nav-icon fas fa-user"></i>
                                                <p>Live Tracking</p>
                                                </a>
                                            </li>
                                          </ul>
							</li>
						<!--  <li class="nav-item <?php if ($head=="report") { echo "active"; }?>">
                            <li class="nav-item">
                                <a href="report.php" class="nav-link <?php if ($page=="report") { echo "active"; }?>">
                                    <i class="nav-icon fas fa-book"></i>
                                    <p>Report</p>
                                </a>
                            </li>
                        </li>  -->

                        <li class="nav-item <?php if ($head=="password") { echo "active"; }?>">
                            <li class="nav-item">
                                <a href="change-password.php" class="nav-link <?php if ($page=="password") { echo "active"; }?>">
                                    <i class="nav-icon fas fa-key"></i>
                                    <p>Change Password</p>
                                </a>
                            </li>
                        </li>
                    </ul>
                </nav><!-- /.sidebar-menu -->
            </div><!-- /.sidebar -->
        </aside>
