<!-- Main Footer -->

<footer class="main-footer position-relative" style="z-index: 9999;">
  <strong>Copyright &copy; GGR TRANSPORT</strong>
  <div class="float-right d-none d-sm-inline-block">
    Proudly Powered by <a href="http://anmoul.com/">Anmoul Infomatics Pvt. Ltd.</a>
  </div>
</footer>
</div>
</body>

</html>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>

<!-- Bootstrap -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Select2 -->
<script src="plugins/select2/js/select2.full.min.js"></script>


<!-- AdminLTE -->
<script src="dist/js/adminlte.js"></script>

<!-- OPTIONAL SCRIPTS -->
<script src="plugins/chart.js/Chart.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="dist/js/pages/dashboard3.js"></script>


<!-- DataTables  & Plugins -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="plugins/jszip/jszip.min.js"></script>
<script src="plugins/pdfmake/pdfmake.min.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<script src="plugins/pdfmake/vfs_fonts.js"></script>
<script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<!-- pagination -->
<link rel="stylesheet" href="dist/css/pagination.css">
<script>
  function form_validate() {
    var flag = true;
    $(".rec").each(function(e) {
      if ($(this).val() == "") {
        $(this).addClass("verror");
        flag = false;
      } else {
        $(this).removeClass("verror");
      }
    })
    if (flag == true) {
      var c = confirm("Are you sure want to save.");
      if (c) {
        return true;
      } else {
        return false;
      }
    } else {
      return false;
    }
  }

  function confirm_delete() {
    var c = confirm("Are you sure want to delete.");
    if (c) {
      return true;
    } else {
      return false;
    }
  }
</script>
</body>

</html>