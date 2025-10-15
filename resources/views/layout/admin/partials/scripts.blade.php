{{-- Bootstrap core JavaScript --}}
<script src="{{ asset('assets/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

{{-- Core plugin JavaScript --}}
<script src="{{ asset('assets/jquery-easing/jquery.easing.min.js') }}"></script>

{{-- Custom scripts for all pages --}}
<script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>
<script src="{{ asset('assets/js/lightbox.js') }}"></script>

{{-- Page level plugins --}}
<script src="{{ asset('assets/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/datatables/dataTables.bootstrap4.min.js') }}"></script>

<script src="{{ asset('assets/select2/dist/js/select2.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"
    integrity="sha512-T/tUfKSV1bihCnd+MxKD0Hm1uBBroVYBOYSk1knyvQ9VyZJpc/ALb4P0r6ubwVPSGB2GvjeoMAJJImBG12TiaQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script type="text/javascript">
    $(document).ready(function() {
        $('.custom-file-input').on('change', function() {
            let fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').addClass("selected").html(fileName);
        });

        $('.form-check-input').on('click', function() {
            const roleId = $(this).data('role');
            const menuId = $(this).data('menu');

            $.ajax({
                url: "{{ url('admin/changesaccess') }}",
                type: "POST",
                data: {
                    roleId,
                    menuId
                },
                success: function() {
                    document.location.href = "{{ url('admin/roleaccess') }}/" + roleId;
                }
            });
        });
    });
</script>
