<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");
$head = "password";
$page = "password";
include("layouts/header.php");

$userID = $_SESSION['userid'];
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)

if (isset($_POST['save'])) {
  $old_password     = addslashes($_POST['old-password']);
  $password         = addslashes($_POST['password']);
  $confirm_password = addslashes($_POST['confirm-password']);

  if (strlen($confirm_password) <= 7) {
    echo "<script>showAlert('danger', 'Your Password Must Contain At Least 7 Digits!');</script>";
  } elseif (!preg_match("#[0-9]+#", $confirm_password)) {
    echo "<script>showAlert('danger', 'Your Password Must Contain At Least 1 Number!');</script>";
  } elseif (!preg_match("#[A-Z]+#", $confirm_password)) {
    echo "<script>showAlert('danger', 'Your Password Must Contain At Least 1 Capital Letter!');</script>";
  } elseif (!preg_match("#[a-z]+#", $confirm_password)) {
    echo "<script>showAlert('danger', 'Your Password Must Contain At Least 1 Lowercase Letter!');</script>";
  } elseif (!preg_match('/[\'^£$%&*()}{@#~?><>,|=_+¬-]/', $confirm_password)) {
    echo "<script>showAlert('danger', 'Your Password Must Contain At Least 1 Special Character!');</script>";
  } else {
    // ------------------------------------------
    $Query = mysqli_query($conn, "SELECT * FROM employee WHERE id ='$userID'");
    $users = mysqli_fetch_array($Query);
    $userExist     = $users['id'];
    $existPassword = $users['password'];
    $OldPassword   = $old_password;
    if ($existPassword == $OldPassword) {
      if ($password == $confirm_password) {
        $yes = $confirm_password;
        $UpdatePass  = mysqli_query($conn, "UPDATE employee SET password = '$yes' WHERE id = '$userExist'");
        echo "<script>window.location.href = 'change-password.php?status=success';</script>";
      } else {
        echo "<script>window.location.href = 'change-password.php?status=error';</script>";
      }
    } else {
      echo "<script>window.location.href = 'change-password.php?status=error2';</script>";
    }
  }
}

if (isset($_POST['update'])) {
  $token = addslashes($_POST['token']);
  $user_name = addslashes($_POST['user-name']);
  $pass_word = addslashes($_POST['pass-word']);

  $sql = mysqli_query($conn, "UPDATE employee SET name='$user_name', password='$pass_word' WHERE id='$token'");

  if ($sql) {
    echo "<script>window.location.href = 'employee.php?status=success';</script>";
  } else {
    echo "<script>window.location.href = 'employee.php?status=error';</script>";
  }
}
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Change Password</h1>
        </div>
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div><!-- /.content-header -->

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-6 offset-lg-3">
          <!-- Alerts -->
          <div id="alert-container"></div>

          <form id="change-password-form" action="change-password.php" method="post">
            <div class="card">
              <div class="card-header border-0">
                <h5 class="card-title">Change Password</h5>
              </div>
              <div class="card-body">
                <p class="login-box-msg">You are only one step away from your new password. Please fill in the details below.</p>
                <div class="form-group">
                  <label for="old-password">Old Password</label>
                  <div class="input-group">
                    <input type="password" class="form-control" id="old-password" name="old-password" placeholder="Old Password" required>
                    <button type="button" class="btn btn-outline-secondary input-group-text" id="toggle-password">
                      <i class="nav-icon fas fa-eye" id="password-eye"></i>
                    </button>
                  </div>
                </div>
                <div class="form-group">
                  <label for="password">New Password</label>
                  <div class="input-group">
                    <input type="password" class="form-control" id="password" name="password" placeholder="New Password" required>
                    <button type="button" class="btn btn-outline-secondary input-group-text" id="toggle-password">
                      <i class="nav-icon fas fa-eye" id="password-eye"></i>
                    </button>
                  </div>
                  <small id="password-help" class="form-text text-muted"></small>
                </div>

                <div class="form-group">
                  <label for="confirm-password">Confirm Password</label>
                  <div class="input-group">
                    <input type="password" class="form-control" id="confirm-password" name="confirm-password" placeholder="Confirm Password" required>
                    <button type="button" class="btn btn-outline-secondary input-group-text" id="toggle-confirm-password">
                      <i class="nav-icon fas fa-eye" id="confirm-password-eye"></i>
                    </button>
                  </div>
                  <small id="confirm-password-help" class="form-text text-muted"></small>
                </div>

                <small style="color:red"> <i>
                    <ul>
                      <li>Your Password Must Contain At Least 7 Digits !</li>
                      <li> Your Password Must Contain At Least 1 Number !</li>
                      <li>Your Password Must Contain At Least 1 Capital Letter !</li>
                      <li>Your Password Must Contain At Least 1 Lowercase Letter !</li>
                      <li>Your Password Must Contain At Least 1 Special Character !</li>
                    </ul>
                  </i></small>
                <div class="form-group text-right">
                  <button type="submit" name="save" class="btn btn-primary">Change Password</button>
                </div>
              </div>

            </div>
          </form>
        </div>
      </div>
    </div>
  </div><!-- /.content -->
</div>
<!-- /.content-wrapper -->
<?php include("layouts/footer.php"); ?>



</div>
<!-- ./wrapper -->

<script>
  $(document).ready(function() {
    // Real-time password validation
    function validatePassword(password) {
      let strength = 0;
      if (password.length >= 7) strength++;
      if (/[0-9]/.test(password)) strength++;
      if (/[a-z]/.test(password)) strength++;
      if (/[A-Z]/.test(password)) strength++;
      if (/[\W_]/.test(password)) strength++;

      return strength;
    }

    $('#password').on('input', function() {
      const password = $(this).val();
      const strength = validatePassword(password);
      let message = '';
      switch (strength) {
        case 5:
          message = '<span class="text-success">Strong password</span>';
          break;
        case 4:
          message = '<span class="text-warning">Moderate password</span>';
          break;
        default:
          message = '<span class="text-danger">Weak password</span>';
          break;
      }
      $('#password-help').html(message);
    });

    $('#confirm-password').on('input', function() {
      const password = $('#password').val();
      const confirmPassword = $(this).val();
      let message = '';
      if (confirmPassword === password) {
        message = '<span class="text-success">Passwords match</span>';
      } else {
        message = '<span class="text-danger">Passwords do not match</span>';
      }
      $('#confirm-password-help').html(message);
    });

    // Toggle password visibility
    $('#toggle-password').on('click', function() {
      const passwordField = $('#password');
      const passwordEye = $('#password-eye');
      if (passwordField.attr('type') === 'password') {
        passwordField.attr('type', 'text');
        passwordEye.removeClass('bi-eye-slash').addClass('bi-eye');
      } else {
        passwordField.attr('type', 'password');
        passwordEye.removeClass('bi-eye').addClass('bi-eye-slash');
      }
    });

    $('#toggle-confirm-password').on('click', function() {
      const confirmPasswordField = $('#confirm-password');
      const confirmPasswordEye = $('#confirm-password-eye');
      if (confirmPasswordField.attr('type') === 'password') {
        confirmPasswordField.attr('type', 'text');
        confirmPasswordEye.removeClass('bi-eye-slash').addClass('bi-eye');
      } else {
        confirmPasswordField.attr('type', 'password');
        confirmPasswordEye.removeClass('bi-eye').addClass('bi-eye-slash');
      }
    });

    function showAlert(type, message) {
      $('#alert-container').html(
        '<div class="alert alert-' + type + ' alert-dismissible fade show" role="alert">' +
        '<strong>' + (type === 'danger' ? 'Failed!' : 'Success!') + '</strong> ' + message +
        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
        '</div>'
      );
    }
  });
</script>