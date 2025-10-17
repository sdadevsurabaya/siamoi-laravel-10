@extends('layout.admin.app')
@section('content')
    {{-- resources/views/master/company_view.blade.php --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">{{ $title ?? 'Perusahaan' }}</h1>

        <button class="btn btn-dark mb-3" onclick="add_company()">
            <i class="fa fa-plus"></i> Tambah Baru
        </button>

        <table id="table" class="table table-striped table-bordered w-100">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Perusahaan</th>
                    <th>Alamat</th>
                    <th>Telp</th>
                    <th style="width:150px;">Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    {{-- Modal Add / Edit --}}
    <div class="modal fade" id="modal_form" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="close" data-dismiss="modal"
                        aria-label="Close"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <form id="form" class="form-horizontal">
                        @csrf
                        <input type="hidden" name="id" />
                        <div class="form-group row">
                            <label class="control-label col-md-2">Kode Perusahaan</label>
                            <div class="col-sm-10">
                                <input type="text" name="company_kode" class="form-control" placeholder="Kode Perusahaan"
                                    required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="control-label col-md-2">Nama Perusahaan</label>
                            <div class="col-sm-10">
                                <input type="text" name="company_name" class="form-control" placeholder="Nama Perusahaan"
                                    required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="control-label col-md-2">Alamat Perusahaan</label>
                            <div class="col-sm-10">
                                <input type="text" name="company_address" class="form-control"
                                    placeholder="Alamat Perusahaan" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="control-label col-md-2">Tlp Perusahaan</label>
                            <div class="col-sm-10">
                                <input type="text" name="company_telp" class="form-control"
                                    placeholder="No Tlp Perusahaan" required>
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

    <script>
        let save_method = 'add';
        let table;

        const ROUTES = {
            list: @json(route('api.master.ajax_list_company')),
            add: @json(route('api.master.ajax_add_company')),
            edit: @json(route('api.master.ajax_edit_company', ['id' => '__ID__'])),
            update: @json(route('api.master.ajax_update_company')),
            del: @json(route('api.master.ajax_delete_company', ['id' => '__ID__'])),
        };

        $.ajaxSetup({
            headers: {
                'Accept': 'application/json'
            }
        });

        $(document).ready(function() {
            table = $('#table').DataTable({
                processing: true,
                serverSide: true,
                order: [],
                ajax: {
                    url: ROUTES.list,
                    type: 'POST',
                    error: function(xhr) {
                        console.error('DT Ajax error', xhr.status, xhr.responseText);
                        Swal.fire('Error ' + xhr.status, xhr.responseText || 'Ajax error', 'error');
                    }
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

        function add_company() {
            save_method = 'add';
            $('#form')[0].reset();
            $('#modal_form').modal('show');
            $('.modal-title').text('Tambah Perusahaan');
        }

        function edit_company(id) {
            save_method = 'update';
            $('#form')[0].reset();
            $.get(ROUTES.edit.replace('__ID__', id))
                .done(function(data) {
                    $('[name="id"]').val(data.id);
                    $('[name="company_kode"]').val(data.company_kode);
                    $('[name="company_name"]').val(data.company_name);
                    $('[name="company_address"]').val(data.company_address);
                    $('[name="company_telp"]').val(data.company_telp);
                    $('#modal_form').modal('show');
                    $('.modal-title').text('Edit company');
                })
                .fail(function(xhr) {
                    Swal.fire('Error ' + xhr.status, xhr.responseText || 'Gagal ambil data', 'error');
                });
        }

        function save() {
            $('#btnSave').prop('disabled', true).text('saving...');
            const url = (save_method === 'add') ? ROUTES.add : ROUTES.update;

            $.post(url, $('#form').serialize())
                .done(function(resp) {
                    if (resp.status) {
                        Swal.fire('Sukses', save_method === 'add' ? 'Data inserted' : 'Data updated', 'success');
                        $('#modal_form').modal('hide');
                        reload_table();
                    } else {
                        Swal.fire('Validasi', JSON.stringify(resp.errors || {}), 'warning');
                    }
                })
                .fail(function(xhr) {
                    Swal.fire('Error ' + xhr.status, xhr.responseText || 'Ajax error', 'error');
                })
                .always(function() {
                    $('#btnSave').prop('disabled', false).text('Save');
                });
        }

        function delete_company(id) {
            Swal.fire({
                title: 'Hapus?',
                text: 'Data akan dihapus permanen',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus'
            }).then((res) => {
                if (!res.isConfirmed) return;
                $.ajax({
                        url: ROUTES.del.replace('__ID__', id),
                        type: 'DELETE'
                    })
                    .done(function() {
                        Swal.fire('Deleted', 'Data terhapus', 'success');
                        reload_table();
                    })
                    .fail(function(xhr) {
                        Swal.fire('Error ' + xhr.status, xhr.responseText || 'Ajax error', 'error');
                    });
            });
        }
    </script>
@endsection
