<script src="../vendors/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="../vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<!-- FastClick -->
<script src="../vendors/fastclick/lib/fastclick.js"></script>
<!-- NProgress -->
<script src="../vendors/nprogress/nprogress.js"></script>
<!-- Chart.js -->
<script src="../vendors/Chart.js/dist/Chart.min.js"></script>
<!-- gauge.js -->
<script src="../vendors/gauge.js/dist/gauge.min.js"></script>
<!-- bootstrap-progressbar -->
<script src="../vendors/bootstrap-progressbar/bootstrap-progressbar.min.js"></script>
<!-- iCheck -->
<script src="../vendors/iCheck/icheck.min.js"></script>
<!-- Skycons -->
<script src="../vendors/skycons/skycons.js"></script>
<!-- Flot -->
<script src="../vendors/Flot/jquery.flot.js"></script>
<script src="../vendors/Flot/jquery.flot.pie.js"></script>
<script src="../vendors/Flot/jquery.flot.time.js"></script>
<script src="../vendors/Flot/jquery.flot.stack.js"></script>
<script src="../vendors/Flot/jquery.flot.resize.js"></script>
<!-- Flot plugins -->
<script src="../vendors/flot.orderbars/js/jquery.flot.orderBars.js"></script>
<script src="../vendors/flot-spline/js/jquery.flot.spline.min.js"></script>
<script src="../vendors/flot.curvedlines/curvedLines.js"></script>
<!-- DateJS -->
<script src="../vendors/DateJS/build/date.js"></script>
<!-- JQVMap -->
<script src="../vendors/jqvmap/dist/jquery.vmap.js"></script>
<script src="../vendors/jqvmap/dist/maps/jquery.vmap.world.js"></script>
<script src="../vendors/jqvmap/examples/js/jquery.vmap.sampledata.js"></script>
<!-- bootstrap-daterangepicker -->
<script src="../vendors/moment/min/moment.min.js"></script>
<script src="../vendors/bootstrap-daterangepicker/daterangepicker.js"></script>

<!-- Custom Theme Scripts -->
<script src="../build/js/custom.min.js"></script>
<script src="../vendors/bootstrap-wysiwyg/js/bootstrap-wysiwyg.min.js"></script>
<script src="../vendors/jquery.hotkeys/jquery.hotkeys.js"></script>
<script src="../vendors/google-code-prettify/src/prettify.js"></script>
<script src="../vendors/jquery.tagsinput/src/jquery.tagsinput.js"></script>
<script src="../vendors/switchery/dist/switchery.min.js"></script>
<!-- Select2 -->
<script src="../vendors/select2/dist/js/select2.full.min.js"></script>
<script src="../vendors/parsleyjs/dist/parsley.min.js"></script>
<!-- Autosize -->
<script src="../vendors/autosize/dist/autosize.min.js"></script>

<script src="../vendors/devbridge-autocomplete/dist/jquery.autocomplete.min.js"></script>
<script src="../vendors/starrr/dist/starrr.js"></script>
<!-- <script src="../vendors/datatables.net/js/jquery.dataTables.min.js"></script> -->
<script src="../build/js/jquery.dataTables.min.js"></script>
<script src="../vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<script src="../vendors/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="../vendors/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
<script src="../vendors/datatables.net-buttons/js/buttons.flash.min.js"></script>
<script src="../vendors/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="../vendors/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="../vendors/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
<script src="../vendors/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
<script src="../vendors/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="../vendors/datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
<script src="../vendors/datatables.net-scroller/js/dataTables.scroller.min.js"></script>
<script src="../vendors/jszip/dist/jszip.min.js"></script>
<script src="../vendors/pdfmake/build/pdfmake.min.js"></script>
<script src="../vendors/pdfmake/build/vfs_fonts.js"></script>
<!-- INPUT MASK -->

<script src="../build/js/inputmask.js"></script>
<script src="../build/js/quagga.min.js"></script>
<script src="../build/js/jquery-ui.js"></script>

<script src="../build/js/select2.min.js"></script>



<script>
    window.onload = function() {
        //JavaScript goes here
        $(".select2").select2();
    }

    function showToast(message, type, formId, durationInSeconds) {
        var toast = document.getElementById('productToast');
        var toastBody = toast.querySelector('.toast-body');
        toastBody.innerHTML = message;
        toast.className = 'toast ' + type;
        var bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        document.getElementById(formId).reset();

        // Delay the toast dismissal
        setTimeout(function() {
            bsToast.hide();
        }, durationInSeconds * 1000); // Convert seconds to milliseconds
    }

    $(document).ready(function() {
    // Initialize DataTables for all tables with the "display" class
    var tables = $('.display').DataTable({
        // Enable sorting
        bSort: false,
        pageLength: 25
    });

    // Add individual search filters to the second row of each table's header
    $('.display thead tr.filters th').each(function() {
        var title = $(this).text();
        var table = $(this).closest('table').DataTable(); // Get the DataTable instance for this table
        if(title=="S.No." || title=="Action"){
            $(this).html('<input type="text" class="form-control column-filter" placeholder="Search ' + title + '" style="width:70%;display:none;">');
        }else{
            $(this).html('<input type="text" class="form-control column-filter" placeholder="Search ' + title + '" style="width:70%;">');
        }
        
    });

    // Apply individual column search when input fields change
    $('.column-filter').on('keyup change', function() {
        var columnIndex = $(this).closest('th').index();
        var table = $(this).closest('table').DataTable();
        table.column(columnIndex).search(this.value).draw();
    });
});


    $(function() {
        $("#tabs").tabs();
    });
</script>