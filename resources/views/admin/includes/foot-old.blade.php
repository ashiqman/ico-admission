<!-- jQuery 3 -->
<script src="{{ asset("/public/bower_components/jquery/dist/jquery.min.js") }}"></script>
<!-- jQuery 3 -->
<script src="{{ asset("/public/bower_components/jquery/dist/jquery.min.js") }}"></script>
<!-- Bootstrap 3.3.7 -->
<script src="{{ asset("/public/bower_components/bootstrap/dist/js/bootstrap.min.js") }}"></script>
<!-- DataTables -->
<script src="{{ asset("/public/bower_components/datatables.net/js/jquery.dataTables.min.js") }}"></script>
<script src="{{ asset("/public/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js") }}"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
<!-- SlimScroll -->
<script src="{{ asset("/public/bower_components/jquery-slimscroll/jquery.slimscroll.min.js") }}"></script>
<!-- FastClick -->
<script src="{{ asset("/public/bower_components/fastclick/lib/fastclick.js") }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset("/public/dist/js/adminlte.min.js") }}"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{ asset("/public/dist/js/demo.js") }}"></script>
<!-- jquery Toastr JS -->
<script src="{{ URL::asset('public/js/toastr.min.js') }}"></script>
<script>
    $(document).ready(function () {
        $('#loading').hide();
        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": false,
            "positionClass": "toast-bottom-left",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "3000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };
    });
    function changeStatus(id){
        event.preventDefault();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            method: "GET",
            url: '{{url('change-status')}}',
            data: {
                'id': id,
            },
            success: function (data) {
                if (data.status != null) {
                    if (data.status.code == 406) {
                        toastr.error("One or more required field is invalid or empty");
                    }
                    if (data.status.code == 200) {
                        toastr.success("Successfully activated the student!");
                        window.setTimeout(function(){location.reload()},3000);
                    }
                    if (data.status.code == 404) {
                        toastr.error("An error occurred, please try again!");
                    }

                }
            },
            error: function (xhr, textStatus, error) {
                toastr.error("An error occurred, please try again!");
            }

        });
    }
</script>
<!-- page script -->
<script>
  $(function () {
    $('#example1').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'print'
        ]
    });
    $('#example2').DataTable({
      'paging'      : true,
      'lengthChange': false,
      'searching'   : false,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false,
      'print'       : true
    });
  })
</script>

<script>
    function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;
}
</script>

<script>
 $('#date').datepicker({
    format: 'mm/dd/yyyy'
 });

</script>