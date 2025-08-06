<?php
session_start();
$usName = $_SESSION['uname'];
include("../inc/check_login.php");
include("../inc/db_conn.php");

global $conn;
// Check if user is authenticated
if (!isset($_SESSION['is_authenticated']) || $_SESSION['is_authenticated'] != 1) {
  header("location:../index.php");
  exit;
}

// Check for user role and allowed files
$filename = basename($_SERVER['REQUEST_URI']);
if ($_SESSION['role'] != '0') {
  $pg = isset($pg) ? $pg : ""; // Ensure $pg is set
  $ex1 = explode('?', $filename);
  $ex = explode('/', $ex1[0]);
  $check = $_SESSION['allowed_file'];
  if (!array_intersect($ex, $check)) {
    header("location:./dashboard.php");
    // header("location:./client.php");

    exit;
  }
}
// Define active state variables
$head = isset($head) ? $head : ""; // Ensure $head is set
$page = isset($page) ? $page : ""; // Ensure $page is set


$isMastersActive = ($head == "dashboard");


// Masters Section
$isMastersActive = ($head == "masters"); // For the Masters menu
$isemployeeActive = ($page == "employee");
$isDistanceActive = ($page == "distance");
$isClientActive = ($page == "client");
$isModelActive = ($page == "model");
$isRateActive = ($page == "rate");
$isBranchActive = ($page == "branch");
$isStateTaxActive = ($page == "state_tax");

// Operation Section
$isOperationActive = ($head == "operation"); // For the Operation menu
$isCr_allotmentActive = ($page == "cr_allotment");
$isView_allotmentActive = ($page == "cr_allotment_view");
$isViewDetails = ($page == "view_details");


?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>GGR_TRANSPORT | Dashboard</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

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

  <!-- Datepicker -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

  <!-- daterangepicker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">


  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">

  <!-- SweetAlert2 CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js" crossorigin="anonymous"></script>

  <!-- Bootstrap Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- jQuery Validate -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/additional-methods.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

  <!-- DataTables JS -->
  <script src="plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
  <script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
  <script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
  <script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
  <script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>

  <!-- Select2 -->
  <script src="plugins/select2/js/select2.full.min.js"></script>

  <!-- Datepicker JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js">
  </script>

  <!-- daterangepicker -->
  <script src="plugins/moment/moment.min.js"></script>
  <script src="plugins/daterangepicker/daterangepicker.js"></script>

  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

</head>



<style>
  .dataTables_wrapper {
    overflow-x: hidden;

  }

  .dataTables_wrapper .dataTables_filter {
    float: left;
    margin-bottom: 10px;

  }



  /* ================================
     Light Mode Styles
     ================================ */
  .main-sidebar {
    background-color: #222d32;
    /* Sidebar background */
  }

  /* ================================
     Scrollbar Styles
     ================================ */
  body.layout-light .main-sidebar {
    scrollbar-color: #4f5962 #222d32;
    /* Light mode scrollbar colors */
  }

  body.layout-dark .main-sidebar {
    scrollbar-color: #4f5962 #222d32;
    /* Dark mode scrollbar colors */
  }

  .main-sidebar::-webkit-scrollbar {
    width: 8px;
    /* Scrollbar width */
  }

  .main-sidebar::-webkit-scrollbar-track {
    background: inherit;
    /* Inherit background from the theme */
  }

  .main-sidebar::-webkit-scrollbar-thumb {
    background-color: inherit;
    /* Inherit thumb color from the theme */
    border-radius: 10px;
    border: 2px solid inherit;
    /* Padding around the scrollbar thumb */
  }

  .main-sidebar::-webkit-scrollbar-thumb:hover {
    background-color: inherit;
    /* Change thumb color on hover */
  }

  /* ================================
     Disabled Input Styles
     ================================ */
  .disabled-div input,
  .disabled-div select,
  .disabled-div textarea {
    pointer-events: none;
    /* Prevent interactions */
    opacity: 0.6;
    /* Make inputs look disabled */
  }

  /* ================================
     Navigation Item Styles
     ================================ */
  .nav-item a {
    color: #333;
    /* Default link color */
  }

  .nav-item a.active {
    background-color: #007bff;
    /* Change to your desired highlight color */
    color: #fff;
    /* Text color when active */
  }

  .nav-item.menu-open>a {
    background-color: #0056b3;
    /* Color for open menu */
    color: #fff;
    /* Text color for open menu */
  }

  .nav-treeview .nav-item a.active {
    background-color: #17a2b8;
    /* Active child links color */
    color: #fff;
    /* Child text color */
  }

  /* ================================
     Error Styles
     ================================ */
  .verror {
    border: 1px solid #B10101;
    /* Error border color */
  }

  .verror:focus {
    border: 1px solid #B10101;
    /* Error border color on focus */
  }

  label.error {
    color: red;
    /* Error message color */
    font-size: 14px;
    /* Font size for error messages */
    margin-top: 5px;
    /* Space between input field and error message */
  }

  input.error {
    border-color: red;
    /* Border color for invalid input fields */
  }

  /* ================================
     Miscellaneous Styles
     ================================ */
  .nav-treeview {
    transition: max-height 0.3s ease;
    /* Transition for tree view */
  }

  .main-sidebar {
    height: 100vh;
    /* Full height sidebar */
    overflow-y: auto;
    /* Vertical scrollbar */
    scrollbar-width: thin;
    /* Firefox scrollbar width */
    scrollbar-color: #343a40 #222d32;
    /* Firefox scrollbar colors */
  }
</style>


<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <!-- Left navbar links -->
      <ul class="navbar-nav">
        <li class="nav-item">
          <!-- Sidebar Toggle Button -->
          <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>

      </ul>
      <div class="navbar-nav">
        <h2 class="font-weight-bold text-primary mb-0 text-xl">GGR TRANSPORT</h2>
      </div>

      <!-- Right navbar links -->
      <ul class="navbar-nav ml-auto">


        <!-- Fullscreen Toggle Button -->
        <li class="nav-item">
          <a class="nav-link" data-widget="fullscreen" href="#" role="button">
            <i class="fas fa-expand-arrows-alt"></i>
          </a>
        </li>

        <!-- Logout Button -->
        <li class="nav-item">
          <a class="nav-link btn btn-danger text-white" href="../logout.php" role="button">
            <i class="fas fa-sign-out-alt mr-1"></i> Logout
          </a>
        </li>
      </ul>
    </nav>




    <aside class="main-sidebar sidebar-dark-primary elevation-4">

      <div class="sidebar">

        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
          <div class="info">
            <a href="#" class="d-block font-weight-bold text-white">
              <?php echo ucfirst(htmlspecialchars($usName)); ?>
            </a>
            <div class="d-flex flex-column">
              <!-- Display Role (Super Admin or Other Roles) -->
              <?php if ($_SESSION['role'] == '0') { ?>
                <span class="text-muted"><i class="fas fa-user-shield"></i> Super Admin</span>
              <?php } else {
                $roleList = mysqli_fetch_assoc(mysqli_query($conn, "SELECT `rolename` FROM `role_master` WHERE id='" . $_SESSION['role'] . "'")); ?>
                <span class="text-muted"><i class="fas fa-user-tag"></i> <?php echo ucfirst(htmlspecialchars($roleList['rolename'])); ?></span>
              <?php } ?>
            </div>
          </div>
        </div>

        <!-- SidebarSearch Form -->
        <div class="form-inline">
          <div class="input-group" data-widget="sidebar-search">
            <input class="form-control form-control-sidebar" type="search" placeholder="Search..." aria-label="Search" />
            <div class="input-group-append">
              <button class="btn btn-sidebar" type="submit">
                <i class="fas fa-search fa-fw"></i>
              </button>
            </div>
          </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
          <ul class=" nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

            <!-- Dashboard -->
            <li class="nav-item has-treeview <?php echo ($page == "dashboard") ? "menu-open" : ""; ?>">
              <a href="dashboard.php" class="nav-link <?php echo ($page == "dashboard") ? "active" : ""; ?>">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>
                  Dashboard
                </p>
              </a>
            </li>

            <?php
            // Check if any of the Master's submenu pages are active
            $masters_active_pages = ["employee", "role", "distance", "client", "model", "rate", "branch", "state_tax"];
            $is_masters_open = in_array($page, $masters_active_pages);
            ?>


            <!-- Masters Menu -->
            <?php if (
              in_array("distance.php", $_SESSION['allowed_file']) ||
              in_array("employee.php", $_SESSION['allowed_file']) ||
              in_array("role.php", $_SESSION['allowed_file']) ||
              in_array("client.php", $_SESSION['allowed_file']) ||
              in_array("model.php", $_SESSION['allowed_file']) ||
              in_array("rate.php", $_SESSION['allowed_file']) ||
              in_array("branch.php", $_SESSION['allowed_file']) ||
              in_array("state_tax.php", $_SESSION['allowed_file']) ||
              $_SESSION['role'] == '0'
            ) { ?>
              <li class="nav-item has-treeview nav-collapse-hide-child <?php echo ($is_masters_open) ? "menu-open" : ""; ?>">
                <a href="#" class="nav-link <?php echo ($is_masters_open) ? "active" : ""; ?>">
                  <i class="nav-icon fas fa-copy"></i>
                  <p>
                    Masters
                    <i class="right fas fa-angle-left"></i>
                  </p>
                </a>

                <ul class="nav nav-treeview" style="<?php echo ($is_masters_open) ? 'display:block;' : ''; ?>">

                  <!-- Employees -->
                  <?php if (in_array("employee.php", $_SESSION['allowed_file']) || $_SESSION['role'] == '0') { ?>
                    <li class="nav-item">
                      <a href="employee.php" class="nav-link <?php echo ($page == "employee") ? "active" : ""; ?>">
                        <i class="fas fa-user nav-icon"></i>
                        <p>Employees</p>
                      </a>
                    </li>
                  <?php } ?>

                  <!-- Employees -->
                  <?php if (in_array("role.php", $_SESSION['allowed_file']) || $_SESSION['role'] == '0') { ?>
                    <li class="nav-item">
                      <a href="role.php" class="nav-link <?php echo ($page == "role") ? "active" : ""; ?>">
                        <i class="fas fa-user-shield nav-icon"></i>
                        <p>Role</p>
                      </a>
                    </li>
                  <?php } ?>

                  <!-- Distance -->
                  <?php if (in_array("distance.php", $_SESSION['allowed_file']) || $_SESSION['role'] == '0') { ?>
                    <li class="nav-item">
                      <a href="distance.php" class="nav-link <?php echo ($page == "distance") ? "active" : ""; ?>">
                        <i class="fas fa-road nav-icon"></i>
                        <p>Distance</p>
                      </a>
                    </li>
                  <?php } ?>

                  <!-- Client -->
                  <?php if (in_array("client.php", $_SESSION['allowed_file']) || $_SESSION['role'] == '0') { ?>
                    <li class="nav-item">
                      <a href="client.php" class="nav-link <?php echo ($page == "client") ? "active" : ""; ?>">
                        <i class="fas fa-user-tie nav-icon"></i>
                        <p>Client</p>
                      </a>
                    </li>
                  <?php } ?>

                  <!-- Branch -->
                  <?php if (in_array("branch.php", $_SESSION['allowed_file']) || $_SESSION['role'] == '0') { ?>
                    <li class="nav-item">
                      <a href="branch.php" class="nav-link <?php echo ($page == "branch") ? "active" : ""; ?>">
                        <i class="fas fa-building nav-icon"></i>
                        <p>Branch</p>
                      </a>
                    </li>
                  <?php } ?>

                  <!-- Model -->
                  <?php if (in_array("model.php", $_SESSION['allowed_file']) || $_SESSION['role'] == '0') { ?>
                    <li class="nav-item">
                      <a href="model.php" class="nav-link <?php echo ($page == "model") ? "active" : ""; ?>">
                        <i class="fas fa-car nav-icon"></i>
                        <p>Model</p>
                      </a>
                    </li>
                  <?php } ?>

                  <!-- Rate -->
                  <?php if (in_array("rate.php", $_SESSION['allowed_file']) || $_SESSION['role'] == '0') { ?>
                    <li class="nav-item">
                      <a href="rate.php" class="nav-link <?php echo ($page == "rate") ? "active" : ""; ?>">
                        <i class="fas fa-dollar-sign nav-icon"></i>
                        <p>Rate</p>
                      </a>
                    </li>
                  <?php } ?>



                  <!-- State Tax -->
                  <?php if (in_array("state_tax.php", $_SESSION['allowed_file']) || $_SESSION['role'] == '0') { ?>
                    <li class="nav-item">
                      <a href="state_tax.php" class="nav-link <?php echo ($page == "state_tax") ? "active" : ""; ?>">
                        <i class="fas fa-receipt nav-icon"></i>
                        <p>State Tax</p>
                      </a>
                    </li>
                  <?php } ?>
                </ul>
              </li>
            <?php } ?>


            <?php
            // Check if any of the Master's submenu pages are active
            $operations_active_pages = ["cr_allotment", "cr_allotment_view", md5('all'), md5('Pending_with_FR_generation'), md5('Pending_with_Dispatch'), md5('Pending_with_Delivery_&_POD'), md5('Pending_with_Billing'), md5('Completed')];

            $is_operations_open = in_array($page, $operations_active_pages);

            // Check if any "Pending With" submenu pages are active
            $pending_active_pages = [md5('Pending_with_FR_generation'), md5('Pending_with_Dispatch'), md5('Pending_with_Delivery_&_POD'), md5('Pending_with_Billing')];
            $is_pending_open = in_array($page, $pending_active_pages);
            ?>

            <?php if (
              in_array("cr_allotment.php", $_SESSION['allowed_file']) ||
              in_array("cr_allotment_view.php", $_SESSION['allowed_file']) ||
              $_SESSION['role'] == '0'
            ) { ?>

              <!-- Operation Menu -->
              <li class="nav-item <?php echo ($is_operations_open) ? "menu-open" : ""; ?>">
                <a href="#" class="nav-link <?php echo ($is_operations_open) ? "active" : ""; ?>">
                  <i class="nav-icon fas fa-clipboard"></i>
                  <p>
                    Operation
                    <i class="right fas fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview" style="<?php echo ($is_operations_open) ? 'display:block;' : ''; ?>">

                  <!-- Create Allotment -->
                  <?php if (in_array("cr_allotment.php", $_SESSION['allowed_file']) || $_SESSION['role'] == '0') { ?>
                    <li class="nav-item">
                      <a href="cr_allotment.php" class="nav-link <?php echo ($page == "cr_allotment") ? "active" : ""; ?>">
                        <i class="fas fa-cube nav-icon"></i>
                        <p>Create</p>
                      </a>
                    </li>
                  <?php } ?>

                  <!-- View Allotment -->
                  <li class="nav-item  <?php echo ($is_operations_open) ? "menu-open" : ""; ?>">
                    <a href="#" class="nav-link ">
                      <i class="fas fa-list nav-icon"></i>
                      <p>
                        View
                        <i class="right fas fa-angle-left"></i>
                      </p>
                    </a>
                    <ul class="nav nav-treeview" style="<?php echo ($is_operations_open) ? 'display:block;' : ''; ?>">
                      <!-- All -->

                      <?php if (in_array("cr_allotment_view.php", $_SESSION['allowed_file']) || $_SESSION['role'] == '0') {
                      ?>

                        <li class="nav-item">
                          <a href="cr_allotment_view.php?status=<?php echo md5('all'); ?>" class="nav-link <?php echo ($page == md5('all')) ? "active" : ""; ?>">
                            <i class="fas fa-list-alt nav-icon"></i>
                            <p>All</p>
                          </a>
                        </li>
                      <?php } ?>

                      <!-- Pending With -->
                      <li class="nav-item <?php echo ($is_pending_open) ? "menu-open" : ""; ?>">
                        <a href="#" class="nav-link">
                          <i class="fas fa-clock nav-icon"></i>
                          <p>
                            Pending With
                            <i class="right fas fa-angle-left"></i>
                          </p>
                        </a>
                        <ul class="nav nav-treeview">

                          <!-- FR Generation -->
                          <li class="nav-item">
                            <a href="cr_allotment_view.php?status=<?php echo md5('Pending_with_FR_generation'); ?>" class="nav-link <?php echo ($page == md5('Pending_with_FR_generation')) ? "active" : ""; ?>">
                              <i class="fas fa-file-invoice nav-icon"></i>
                              <p>FR Generation</p>
                            </a>
                          </li>

                          <!-- Dispatch -->
                          <li class="nav-item">
                            <a href="cr_allotment_view.php?status=<?php echo md5('Pending_with_Dispatch'); ?>" class="nav-link <?php echo ($page == md5('Pending_with_Dispatch')) ? "active" : ""; ?>">
                              <i class="fas fa-truck nav-icon"></i>
                              <p>Dispatch</p>
                            </a>
                          </li>

                          <!-- POD -->
                          <li class="nav-item">
                            <a href="cr_allotment_view.php?status=<?php echo md5('Pending_with_Delivery_&_POD'); ?>" class="nav-link <?php echo ($page == md5('Pending_with_Delivery_&_POD')) ? "active" : ""; ?>">
                              <i class="fas fa-receipt nav-icon"></i>
                              <p>POD</p>
                            </a>
                          </li>

                          <!-- Billing -->
                          <li class="nav-item">
                            <a href="cr_allotment_view.php?status=<?php echo md5('Pending_with_Billing'); ?>" class="nav-link <?php echo ($page == md5('Pending_with_Billing')) ? "active" : ""; ?>">
                              <i class="fas fa-money-bill nav-icon"></i>
                              <p>Billing</p>
                            </a>
                          </li>
                        </ul>
                      </li>

                      <!-- Completed -->
                      <li class="nav-item">
                        <a href="cr_allotment_view.php?status=<?php echo md5('Completed'); ?>" class="nav-link <?php echo ($page == md5('Completed')) ? "active" : ""; ?>">
                          <i class="fas fa-check nav-icon"></i>
                          <p>Completed</p>
                        </a>
                      </li>
                    </ul>
                  </li>
                </ul>
              </li>
            <?php } ?>


            <?php
            // Check if any of the Master's submenu pages are active
            $password_active_pages = ["password"];
            $is_password_open = in_array($page, $password_active_pages);
            ?>


            <li class="nav-item <?php echo ($is_password_open) ? "menu-open" : ""; ?>">
              <a href="change-password.php" class="nav-link <?php echo ($is_password_open) ? "active" : ""; ?>">
                <i class="nav-icon fas fa-key"></i>
                <p>
                  Change Password
                </p>
              </a>

            </li>
          </ul>
        </nav>
      </div>
    </aside>