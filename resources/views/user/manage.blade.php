@extends('layout.admin.app')
@section('content')
    {{-- resources/views/user/manage.blade.php --}}
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <div class="container-fluid">
        <div class="table-responsive">
            <h1 class="h3 mb-4 text-gray-800">{{ $title ?? 'User Management' }}</h1>

            <button class="btn btn-dark mr-3" style="float:left;" onclick="add_user()">
                <i class="fa fa-plus"></i> Add New
            </button>

            <table id="table" class="table table-striped table-bordered" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>NIK</th>
                        <th>Unit</th>
                        <th>Name</th>
                        <th>Telp</th>
                        <th>Department</th>
                        <th>Bagian</th>
                        <th>Jabatan</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Active</th>
                        <th style="width:150px;">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    {{-- Modal Add/Edit --}}
    <div class="modal fade cokmodal" id="modal_form" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="close" data-dismiss="modal"
                        aria-label="Close"><span>&times;</span></button>
                </div>

                <div class="modal-body form" style="margin-bottom:30px;">
                    <form id="form" class="form-horizontal">
                        @csrf
                        <input type="hidden" name="id" />

                        <div class="form-group row uppassword">
                            <label class="control-label col-md-2">Password</label>
                            <div class="col-sm-10">
                                {{-- optional saat EDIT --}}
                                <input type="password" name="uppassword" class="form-control"
                                    placeholder="Biarkan kosong jika tidak ingin diubah">
                            </div>
                        </div>

                        <div class="form-group row xemail">
                            <label class="control-label col-md-2">Email</label>
                            <div class="col-sm-10">
                                <input type="email" name="email" class="form-control" placeholder="Email">
                            </div>
                        </div>

                        <div class="form-group row xpassword">
                            <label class="control-label col-md-2">Password</label>
                            <div class="col-sm-10">
                                <input type="password" name="password" class="form-control"
                                    placeholder="Password min. 3 karakter">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-2">Nama</label>
                            <div class="col-sm-10">
                                <input type="text" name="name" class="form-control" placeholder="Nama" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-2">No. Telephone</label>
                            <div class="col-sm-10">
                                <input type="text" name="no_telp" class="form-control" placeholder="No. Telephone">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-2">NIK</label>
                            <div class="col-sm-10">
                                <input type="text" name="nik" class="form-control" placeholder="NIK" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-2">Departement</label>
                            <div class="col-sm-10">
                                <input type="text" name="department" class="form-control" placeholder="Departement">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-2">Bagian</label>
                            <div class="col-sm-10">
                                <input type="text" name="bagian" class="form-control" placeholder="Bagian">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-2">Jabatan</label>
                            <div class="col-sm-10">
                                <select name="jabatan" class="form-control">
                                    <option value="">Choose One</option>
                                    <option value="Manager">Manager</option>
                                    <option value="Supervisor">Supervisor</option>
                                    <option value="Staff">Staff</option>
                                    <option value="OS">OS</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-2">User Role</label>
                            <div class="col-sm-10">
                                <select name="role_id" class="form-control">
                                    <option value="">Choose One</option>
                                    @foreach ($drole as $dr)
                                        <option value="{{ $dr->id }}">{{ $dr->role }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-2">Is Active</label>
                            <div class="col-sm-10">
                                <select name="is_active" class="form-control">
                                    <option value="">Choose One</option>
                                    <option value="1">Activated</option>
                                    <option value="0">Not Activated</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" id="btnSave" onclick="save()" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    {{-- JS (butuh jQuery, DataTables, SweetAlert2 sudah di-include di layout) --}}
    <script>
        let save_method;
        let table;

        const ROUTES = {
            list: @json(url('api/user/ajax/list')),
            add: @json(url('api/user/ajax/add')),
            edit: @json(url('api/user/ajax/edit')), // + '/{id}'
            update: @json(url('api/user/ajax/update')),
            del: @json(url('api/user/ajax/delete')) // + '/{id}'
        };

        // CSRF untuk semua AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        $(document).ready(function() {
            table = $('#table').DataTable({
                processing: true,
                serverSide: true,
                order: [],
                ajax: {
                    url: ROUTES.list,
                    type: 'POST'
                },
                columnDefs: [{
                    targets: [-1],
                    orderable: false,
                    className: 'text-center'
                }]
            });
        });

        function reload_table() {
            table.ajax.reload(null, false);
        }

        function add_user() {
            save_method = 'add';
            $('#form')[0].reset();
            $('.form-group').removeClass('has-error');
            $('.help-block').empty();
            $('#modal_form').modal('show');
            $('.modal-title').text('Add User');

            // field yang tampil saat ADD
            $('.xemail').show();
            $('[name="email"]').attr('required', true);
            $('.xpassword').show();
            $('[name="password"]').attr('required', true);
            $('.uppassword').hide();
            $('[name="uppassword"]').attr('required', false).val('');
        }

        function edit_user(id) {
            save_method = 'update';
            $('#form')[0].reset();
            $('.form-group').removeClass('has-error');
            $('.help-block').empty();

            // field yang tampil saat EDIT
            $('.xemail').hide();
            $('[name="email"]').attr('required', false).val('');
            $('.xpassword').hide();
            $('[name="password"]').attr('required', false).val('');
            $('.uppassword').show();
            $('[name="uppassword"]').attr('required', false).val('');

            $.ajax({
                url: ROUTES.edit + '/' + id,
                type: 'GET',
                dataType: 'JSON',
                success: function(data) {
                    $('[name="id"]').val(data.id);
                    $('[name="name"]').val(data.name);
                    $('[name="no_telp"]').val(data.no_telp);
                    $('[name="nik"]').val(data.nik);
                    $('[name="department"]').val(data.department);
                    $('[name="bagian"]').val(data.bagian);
                    $('[name="jabatan"]').val(data.jabatan);
                    $('[name="role_id"]').val(data.role_id);
                    $('[name="is_active"]').val(data.is_active);

                    $('#modal_form').modal('show');
                    $('.modal-title').text('Edit User');
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops',
                        text: 'Gagal mengambil data.'
                    });
                    $('#btnSave').text('Save').prop('disabled', false);
                }
            });
        }

        function save() {
            $('#btnSave').text('Saving...').prop('disabled', true);

            let url, titleNotif;
            if (save_method === 'add') {
                url = ROUTES.add;
                titleNotif = 'Data inserted successfully';
            } else {
                url = ROUTES.update;
                titleNotif = 'Data updated successfully';
            }

            $.ajax({
                url: url,
                type: 'POST',
                data: $('#form').serialize(),
                dataType: 'JSON',
                success: function(data) {
                    if (data.status) {
                        Swal.fire({
                            toast: true,
                            position: 'center',
                            timer: 1500,
                            showConfirmButton: false,
                            icon: 'success',
                            title: titleNotif
                        });
                        $('#modal_form').modal('hide');
                        reload_table();
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Validation',
                            text: 'Periksa kembali input Anda.'
                        });
                    }
                    $('#btnSave').text('Save').prop('disabled', false);
                },
                error: function() {
                    Swal.fire({
                        toast: true,
                        position: 'center',
                        timer: 1500,
                        showConfirmButton: false,
                        icon: 'error',
                        title: 'Email sudah terdaftar atau password terlalu pendek!'
                    });
                    $('#btnSave').text('Save').prop('disabled', false);
                }
            });
        }

        function delete_user(id) {
            const swalBtns = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger'
                },
                buttonsStyling: true
            });

            swalBtns.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, cancel!',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: ROUTES.del + '/' + id,
                        type: 'DELETE',
                        dataType: 'JSON',
                        success: function() {
                            swalBtns.fire('Deleted!', 'Your data has been deleted.', 'success');
                            reload_table();
                        },
                        error: function() {
                            Swal.fire({
                                toast: true,
                                position: 'center',
                                timer: 1500,
                                showConfirmButton: false,
                                icon: 'error',
                                title: 'Error deleting data!'
                            });
                        }
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    swalBtns.fire('Cancelled', 'Your data is safe :)', 'info');
                }
            });
        }
    </script>
@endsection
