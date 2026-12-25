{{-- Datepicker --}}
<script src="{{ URL::asset('admin/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js') }}"></script>

<script>
    jQuery('.datepicker-autoclose').datepicker({
        viewMode: "months",
        minViewMode: "months",
        format: "M yyyy",
        autoclose: true,
        todayHighlight: true
    });
</script>