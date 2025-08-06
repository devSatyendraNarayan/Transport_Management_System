<?php
session_start();
include("../inc/check_login.php");
include("../inc/db_conn.php");
$head = "masters";
$head1 = "employee";
$page = "user";
include("layouts/header.php");
$submit=$_REQUEST['submit'];
$unit=$_REQUEST['unit'];
$force=$_REQUEST['force_sync'];
$role=$_REQUEST['role'];
$name=$_REQUEST['B1'];

if($unit){
    if($unit!="ALL")
    {
        $a .=" AND unit.id='$unit'";
    }
    }else{
        $unit = 'ALL';
    }
	
if($force){
    if($force != "ALL"){
		if($force == "checked"){
			 $a .=" AND force_sync ='$force'";
		}else{
			 $a .=" AND force_sync != 'checked'";
		}
    }
}else{
    $force = 'ALL';
}
if($role){
    if($role != "Both"){
    $a .=" AND role='$role'";
    }
}else{
    $role = 'Both';
}
if($name){
    $a .=" AND user_name LIKE '%$name%'";
}else{
    $name = '';
}
	

?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="m-0">Masters/User</h3>
                </div>
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div><!-- /.content-header -->
<style>
--button-secondary-color: var(--white);
</style>
    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header border-0">
						
                            <div class="d-flex justify-content-between">
                                User
                                <div style="float:right">
                                    <a href="#" class="btn btn-success btn-sm" data-toggle="modal" data-target="#exampleModal">Add New</a>
                                </div>
							

                            </div>
  
                        <form method="POST" action="" autocomplete="off">
                            <div class="form-row">
                             <div class="col-lg-3">
                                   <div class="form-group" >
                                   <label for="exampleInputPassword1">Unit </label>
                                   <select name="unit" id="unit" class="form-control select2" required>
                                   <?php 
							 if($_SESSION['role']=='1'){
							     ?>
							     <option value="">--Select--</option>
							     <?php
							 }else{
							     ?>
							     <option value="ALL">ALL</option>
							     <?php
							 }
							 ?>
                            <?php
							  if($_SESSION['role']=='1'){
  	                         $u1="AND id='".$_SESSION['unit']."'";
                            }else{
	                         $u1="";
                             }
							 $sqld=sqlsrv_query($conn,"select * from unit where is_deleted='N' $u1");
                              while($rowu=sqlsrv_fetch_array($sqld))
	                           {
		                       ?>
	                              <option value="<?=$rowu['id'];?>" <?php if($rowu['id'] == $unit) { echo 'selected'; } ?>><?=$rowu['unit_name'];?></option>
	                      <?php }
	                         ?>
                                   </select>
                                   </div>
                             </div>
							 
							 
						
							
							<div class="col-lg-3">
                                   <div class="form-group" >
                                   <label for="">Role </label>
                                   <select name="role" id="role" class="form-control">
								   <option <?php if(@$role == 'ALL'){ echo "selected";} ?> value="ALL">ALL</option>
								   <option <?php if(@$role == '0'){ echo "selected";} ?> value="0">Super Admin</option>
								   <option <?php if(@$role == '1'){ echo "selected";} ?> value="1">Admin</option>
								   <option <?php if(@$role == '2'){ echo "selected";} ?> value="2">User</option>
								   </select>
								   </div>
							</div>
							
						
							<div class="col-lg-3">
                                   <div class="form-group" >
                                   <label for="">Force Sync </label>
                                   <select name="force_sync" id="force_sync" class="form-control select2" >
								   <option <?php if($force == ''){echo "selected";} ?> value="ALL">ALL</option>
								   <option <?php if($force == 'checked'){echo "selected";} ?> value="checked">Yes</option>
								   <option <?php if($force == 'un_checked'){echo "selected";} ?> value="un_checked">No</option>
								     </select>
								   </div>
							</div>
							
							</div>
							  <div class="form-row">
							 
                              <div class="col-lg-12">
							 
							    <label for="">  </label>
                             <input type="hidden" value="ok" name="sub">
							   <input type="submit" id="submit" class="btn btn-primary" name="submit" value="submit"> 
							 
							 <button type="button" id="export_excel" class="btn btn-warning">Export To Excel</button>
							  
	
	
							  
							 </div>

							<!-- <div class="form-group col-lg-3">
							 <button type="button" id="export_excel" class="btn btn-primary">Export To Excel</button>
							 <!--<a href="export_user.php?unit=<?= $unit ?>&role=<?= $role ?>&force_sync=<?= $force ?>" class="btn btn-success" target="_blank">Export To Excel</a>-->
							<!--  </div> -->
                            </div>
							
                            
                        </div>

                         </form> 


                        <div class="card-body">
                            <div class="alert alert-success alert-dismissible" id="success" style="display:none;">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                            </div>
			
                            <table id="example1" class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th>Sl No.</th>
                                        <th>User name</th>
                                        <th>Email</th>
                                        <th>Mobile</th>
                                        <th>Role</th>
                                        <th>Force Sync</th>
                                        <th>Reset Password</th>
                                        <th>Login Logs</th>
										<th>Sync</th>
                                        <th>Edit </th>
                                        <th>Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                
</tbody>
</table>
<center><div style="text-align:center;padding:20px" id="page" class="d-flex align-items-center justify-content-center"><?= $pagination ?></div> </center>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- /.content -->
    <!-- /.content-wrapper -->
</div>
</div>

</body>


<script>

$(document).ready(function() {
 
	$.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
			
	$('#example1').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    "method": "POST",
                    "url": "user_pagination.php"
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    }, {
                        data: 'user_name',
                        name: 'user_name'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'mobile',
                        name: 'mobile'
                    },
                    {
                        data: 'role',
                        name: 'role'
                    },
                    {
                        data: 'force_sync',
                        name: 'force_sync'
                    },
                    {
                        data: 'reset_password',
                        name: 'reset_password'
                    },
                    {
                        data: 'logout',
                        name: 'logout'
                    },
					{
                        data: 'sync_logs',
                        name: 'sync_logs'
                    },
                    {
                        data: 'edit',
                        name: 'edit'
                    },
                    {
                        data: 'delete',
                        name: 'delete'
                    },
                ],

                columnDefs: [{
                    targets: 0,
                    orderable: false,
                    searchable: true,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                }],
                
            });
	
});
$('#export_excel').on('click', function(event) {
        event.preventDefault();
        var zid = $('#unit').val();
        var role = $('#role').val();
        var force = $('#force_sync').val();
		window.location = 'export_user.php?unit=' + zid + "&role=" + role + "&force_sync=" + force;
		
  });
$('#submit').on('click', function(event) {
        event.preventDefault();
        var zid = $('#unit').val();
        var role = $('#role').val();
        var force = $('#force_sync').val();
		var submit = $('#submit').val();
		$('#example1').DataTable().destroy();
        $('#example1').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    "method": "POST",
                    "url": "user_pagination.php?unit=" + zid + "&role=" + role + "&force_sync=" + force + "&submit=" + submit,
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    }, {
                        data: 'user_name',
                        name: 'user_name'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'mobile',
                        name: 'mobile'
                    },
                    {
                        data: 'role',
                        name: 'role'
                    },
                    {
                        data: 'force_sync',
                        name: 'force_sync'
                    },
                    {
                        data: 'reset_password',
                        name: 'reset_password'
                    },
                    {
                        data: 'logout',
                        name: 'logout'
                    },
					{
                        data: 'sync_logs',
                        name: 'sync_logs'
                    },
                    {
                        data: 'edit',
                        name: 'edit'
                    },
                    {
                        data: 'delete',
                        name: 'delete'
                    },
                ],

                columnDefs: [{
                    targets: 0,
                    orderable: false,
                    searchable: true,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                }],
                
            });
    });
   
   function setRowColor(season, th) {
	    if($(th).is(":checked")){
			 $(th).closest('tr').css('background-color', 'orange');
		}else{
		 $(th).closest('tr').css('background-color', 'white');
		}
   }

</script>


<div class="modal" id="modal-loader" style="z-index:1000000000">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body" style="z-index:1000000000">
                <img class="mx-auto d-block" src="dist/img/loader.gif" />
                <p class="text-center">Please Wait</p>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal" id="exampleModal">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form class="form-horizontal" role="form" method="post" autocomplete="off" id="userForm" action="">
                <div class="modal-body">
                    <input type="hidden" value="<?= @$data['id'] ?>" name="token">
                    <div class="form-group">
                        <label for="exampleInputPassword1">User Name</label>
                        <input type="text" name="user_name" class="form-control rec" id="" placeholder="User Name" required>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1"> Email ID.</label>
                        <input type="email" name="email" class="form-control rec" value="<?= @$data['email'] ?>" id="" placeholder="Email ID" required>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1"> Mobile No.</label>
                        <input type="number" name="phone" class="form-control rec" id="mobile_check" placeholder="Mobile" required min="1" oninput="myFunction();">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1"> Role</label>
                        <select name="role" class="form-control rec" id="role" placeholder="Role" required>
                            <option value="">Select Role</option>
                            <?php if($_SESSION['role']=='0'){ ?>
                            <option value="0">Super Admin</option>
                            <option value="1">Admin</option>
                            <option value="2">User</option>
                            <?php }elseif($_SESSION['role']=='1'){
								?>
							<option value="1">Admin</option>
                            <option value="2">User</option>
								<?php
							} ?>
                            <?php
                            $result1 = sqlsrv_query($conn, "SELECT id,rolename  FROM role_master WHERE is_deleted='N'");
                            while ($row1 = sqlsrv_fetch_array($result1)) {
                            ?>
                                <option value="<?= $row1['id']; ?>"><?= $row1['rolename']; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
					 <div class="form-group" id="unit">
                        <label for="exampleInputEmail1"> Unit</label>
                        <select name="unit" class="form-control rec" id="" placeholder="Unit">
                            <option value="">Select Unit</option>
                            <?php 
							if($_SESSION['role']=='1'){
							$result1 = sqlsrv_query($conn, "SELECT id,unit_name  FROM unit WHERE is_deleted='N' AND id='".$_SESSION['unit']."'");
							}else{
							$result1 = sqlsrv_query($conn, "SELECT id,unit_name  FROM unit WHERE is_deleted='N'");	
							}
                            while ($row1 = sqlsrv_fetch_array($result1)) {
                            ?>
                                <option value="<?= $row1['id']; ?>"><?= $row1['unit_name']; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
					  
                   
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="submit_request">Submit</button>
                </div>
        </div>
        </form>
    </div>
</div>
</div>
<script type="text/javascript">

function myFunction() {
    var phone = $('#mobile_check').val();
	//alert(phone);
	$.ajax({
            url: "api_new.php",
            type: "POST",
            cache: false,
            data: {
                api: 'check_duplicasy',
                phone: phone,
            },
            success: function(dataResult) {
                var dataResult = JSON.parse(dataResult);
                if (dataResult.statusCode == 200) {
                alert('Phone Number Already Exist');
				 $("#mobile_check").val('');
                }
            }
        });
    
}

function setForceSync(value, th) {
	var check = '';
   if($(th).is(':checked')){
      check = 'checked';
    } else {
        check = 'un_checked';	
    }
	$.ajax({
            url: "api_new.php",
            type: "POST",
            cache: false,
            data: {
                api: 'force_sync_update',
                id: value,
                value: check,
            },
            success: function(dataResult) {
				
                var dataResult = JSON.parse(dataResult);
				
                if (dataResult.statusCode == 200) {
                    swal("Force Sync Updated!", "", "success");
                }
            }
        });
	}

$("#role").on('change',function (){
      var modeval =$(this).val();
         //alert(modeval);
      if(modeval == '0'){
            $('#unit').hide(); 
      }
      else {
          $('#unit').show(); 
       }
    }); 
</script>   

<script>
    $(document).on('submit', '#userForm', function(e) {
        $('#modal-loader').modal('show');
        $('#submit_request').prop('disabled', true);
        e.preventDefault();
        $.ajax({
            method: "POST",
            url: "user_add.php",
            data: $(this).serialize(),
			 success: function(dataResult) {
                var dataResult = JSON.parse(dataResult);
                if (dataResult.statusCode == 200) {
                    $('#modal-loader').modal('hide');
                    $('#modal-update').modal('hide');
                   swal("User Saved!", "", "success");
                    $('#submit_request').prop('disabled', false);
					location.reload();
                }else if (dataResult.statusCode == 201) {
                    $('#modal-loader').modal('hide');
                    $('#modal-update').modal('hide');
                   swal("User Not Saved!", "", "error");
                }
            }
            
        });
    });
</script>
<!-- UPATE  DATA -->
<!-- Modal Update-->
<div class="modal fade" id="modal-update">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update user</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
			<form name="myForm" action="" onsubmit="return validateForm()" method="post">
            <div class="modal-body">
                <input type="hidden" name="id_modal" id="id_modal" class="form-control" required>
                <!--1-->
                <div class="form-group">
                    <label for="exampleInputPassword1">Name</label>
                    <input type="text" name="name_modal" id="name_modal" class="form-control">
                </div>
                <!--2-->
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email_modal" id="email_modal" class="form-control" required>
                </div>

                <!--3-->
                <div class="form-group">
                    <label>Phone</label>
                    <input type="number" name="phone_modal" id="phone_modal" class="form-control" required min="1" oninput="myFunctionEdit();">
                </div>
                <!-- 4 -->
                 <div class="form-group">
                    <label for="exampleInputEmail1"> Role</label>
                    <select id="role_modal" class="form-control rec role" id="role1" name="role1" placeholder="Role" required>
                        <option value="">Select Role</option>
						<?php if($_SESSION['role']=='0'){ ?>
                        <option value="0">Super Admin</option>
                        <option value="1">Admin</option>
						<option value="2">User</option>
           <?php }elseif($_SESSION['role']=='1'){
								?>
							<option value="1">Admin</option>
                            <option value="2">User</option>
								<?php
							} ?>
                    </select>
                 </div>
				 <div class="form-group" id="unit1">
                        <label for="exampleInputEmail1"> Unit</label>
                        <select name="unit" class="form-control rec" id="unit_id" placeholder="Unit">
                            <option value="">Select Unit</option>
                            <?php
								if($_SESSION['role']=='1'){
                            $result1 = sqlsrv_query($conn, "SELECT id,unit_name  FROM unit WHERE is_deleted='N' AND id='".$_SESSION['unit']."'");
								}else{
							$result1 = sqlsrv_query($conn, "SELECT id,unit_name  FROM unit WHERE is_deleted='N'");
								}
                            while ($row1 = sqlsrv_fetch_array($result1)) {
                            ?>
                                <option value="<?= $row1['id']; ?>"><?= $row1['unit_name']; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                  </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary button" id="update_data">Update</button>
                </div>
				</form>
            </div>
        </div>
    </div>
</div>



<div class="modal fade" id="modal-login_logs">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">User Login Logs</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div id="table_app_login_logs">
            </div>
              
            
            </div>
        </div>
    </div>
</div>
<script>
function validateForm() {
  let name = document.forms["myForm"]["name_modal"].value;
  let email = document.forms["myForm"]["email_modal"].value;
  let phone = document.forms["myForm"]["phone_modal"].value;
  let role = document.forms["myForm"]["role1"].value;
  if (name == "") {
    alert("Name must be filled out");
	$("#name_modal").focus();
    return false;
  }
  
  if (email == "") {
    alert("Email must be filled out");
	$("#email_modal").focus();
    return false;
  }


if (phone == "") {
    alert("Phone must be filled out");
	$("#phone_modal").focus();
    return false;
  }
  if (role == "") {
    alert("Role must be filled out");
	$("#phone_modal").focus();
    return false;
  }
}
</script>
<script>

    $(document).ready(function() {
      $('#modal-login_logs').on('show.bs.modal', function(e) {
            $('#table_app_login_logs').html("");
            var iddetails = $(e.relatedTarget).data('id');
         //   alert(iddetails);
            
             $.ajax({
                method: 'GET',
                url: "api_new.php",
                data: {
                    id: iddetails,
					api:'login_log_details'
                }
            }).done(function(data) {
                // console.log(data);
                $('#table_app_login_logs').append('<div class="modal-body1">');
                $('#table_app_login_logs').append(data);
                $('#table_app_login_logs').append('</div>');
            });
        });
    });
</script>
<div class="modal fade" id="modal-sync_logs">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">User Sync Logs</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div id="table_app_sync_logs">
            </div>
              
            
            </div>
        </div>
    </div>
</div>

<script>

    $(document).ready(function() {
      $('#modal-sync_logs').on('show.bs.modal', function(e) {
            $('#table_app_sync_logs').html("");
            var iddetails = $(e.relatedTarget).data('id');
         //   alert(iddetails);
            
             $.ajax({
                method: 'GET',
                url: "api_new.php",
                data: {
                    id: iddetails,
					api:'sync_log_details'
                }
            }).done(function(data) {
                // console.log(data);
                $('#table_app_sync_logs').append('<div class="modal-body1">');
                $('#table_app_sync_logs').append(data);
                $('#table_app_sync_logs').append('</div>');
            });
        });
    });
</script>


<!-- Modal End-->
<script type="text/javascript">
$(".role").on('change',function (){
      var modeval =$(this).val();
         //alert(modeval);
      if(modeval == '0'){
            $('#unit1').hide(); 
      }
      else {
          $('#unit1').show(); 
       }
    }); 
	function myFunctionEdit() {
    var phone = $('#phone_modal').val();
	//alert(phone);
	$.ajax({
            url: "api_new.php",
            type: "POST",
            cache: false,
            data: {
                api: 'check_duplicasy',
                phone: phone,
            },
            success: function(dataResult) {
                var dataResult = JSON.parse(dataResult);
                if (dataResult.statusCode == 200) {
                alert('Phone Number Already Exist');
				 $("#phone_modal").val('');
                }
            }
        });
    
}

</script>   
<script>
    $(function() {
        $('#modal-update').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget); /*Button that triggered the modal*/
            var id = button.data('id');
            var name = button.data('name');
            var email = button.data('email');
            var phone = button.data('phone');
            var role = button.data('role');
            var department = button.data('department');
            var unit = button.data('unit');
            //var type_of_user = button.data('type_of_user');

            var modal = $(this);
            modal.find('#id_modal').val(id);
            modal.find('#name_modal').val(name);
            modal.find('#email_modal').val(email);
            modal.find('#phone_modal').val(phone);
            modal.find('#role_modal').val(role);
            modal.find('#department1').val(department);
            modal.find('#unit_id').val(unit);
           // modal.find('#type_of_user').val(type_of_user);
        });
    });

    $(document).on("click", "#update_data", function() {
		
		
  
  
        $('#modal-loader').modal('show');
        // alert($('#id_modal').val());
        $.ajax({
            url: "user_update.php",
            type: "POST",
            cache: false,
            data: {
                id: $('#id_modal').val(),
                user_name: $('#name_modal').val(),
                email: $('#email_modal').val(),
                phone: $('#phone_modal').val(),
                role: $('#role_modal').val(),
                department: $('#department1').val(),
                unit: $('#unit_id').val(),
               
            },
            success: function(dataResult) {
                var dataResult = JSON.parse(dataResult);
                if (dataResult.statusCode == 200) {
                    $('#modal-loader').modal('hide');
                    $('#modal-update').modal('hide');
                    swal("User Updated!", "", "success");
                   location.reload();
                }else if(dataResult.statusCode == 202){
					$('#modal-loader').modal('hide');
					swal("Please Fill all the details");

				}
            }
        });
  
		
    });


</script>

<!-- DELETE DATA  -->
<script>
    $(document).on("click", "#delete", function() {
		
        var dataId = $(this).attr("data-id");
        swal({
                title: "Are you sure?",
                text: "Once deleted, you will not be able to recover this !",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        url: "user_delete.php",
                        type: "POST",
                        cache: false,
                        data: {
                            id: dataId,
                        },
                        success: function(dataResult) {
                            var dataResult = JSON.parse(dataResult);
                        }
                    });

                   
                    swal("Deleted Successfully!", {
                        icon: "success",
                    });
					location.reload();
                } else {
                    swal("Delete Action Cancelled by User!");
                }
            });
      
    });
</script>

<!-- Reset Password  -->
<script>
    $(document).on("click", "#reset_password", function() {
        var dataId = $(this).attr("data-id");
        swal({
                title: "Are you sure?",
                text: "Once Reset, you will not be able to recover this imaginary Password!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        url: "user_reset_password.php",
                        type: "POST",
                        cache: false,
                        data: {
                            id: dataId,
                        },
                        success: function(dataResult) {
                            var dataResult = JSON.parse(dataResult);
                        }
                    });

                    
                    swal("Password Reset Successfully", {
                        icon: "success",
                    });
                } else {
                    swal("Password Reset Action Cancelled by User!");
                }
            });
        loaddata();
    });
</script>

<script>
    $(document).on("click", "#update_login_logs", function() {
		
        var dataId = $('#crp_id_login_logs').val();
        
        swal({
                title: "Are you sure?",
                text: "Once Logout, All the Master and Farmer data will be deleted from the CRPs mobile applications!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        url: "api_new.php",
                        type: "POST",
                        cache: false,
                        data: {
                            id: dataId,
                            api : 'close_all_login_logs',
                        },
                        success: function(dataResult) {
                            var dataResult = JSON.parse(dataResult);
                        }
                    });

                   
                    swal("Logout From All Devices Successfully!", {
                        icon: "success",
                    });
					location.reload();
                } else {
                    swal("Action Cancelled by User!");
                }
            });
      
    });
</script>

<?php
include("layouts/footer.php");
?>