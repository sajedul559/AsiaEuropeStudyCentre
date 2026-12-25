<!-- Required datatable js -->
<script src="{{ URL::asset('admin/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ URL::asset('admin/plugins/datatables/dataTables.bootstrap4.min.js') }}"></script>
<!-- Responsive examples -->
<script src="{{ URL::asset('admin/plugins/datatables/dataTables.responsive.min.js') }}"></script>
<script src="{{ URL::asset('admin/plugins/datatables/responsive.bootstrap4.min.js') }}"></script>

<script>
    $('.datatable').DataTable({
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]]
    });
</script>
