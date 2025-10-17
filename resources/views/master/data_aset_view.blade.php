@extends('layout.admin.app')
@section('content')
    <!-- Begin Page Content -->
    <style type="text/css">
        .dataTables_length {
            margin-top: 0.75em !important;
        }

        .select2-container .select2-selection--single {
            height: 38px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px !important;
        }

        .select2 {
            width: 100% !important;
        }
    </style>

    @php
        // fallback agar view aman saat controller belum mengirim data
        $user = $user ?? auth()->user();
        $dstatus = $dstatus ?? [];
        $dlokasi = $dlokasi ?? [];
        $dpic = $dpic ?? [];
    @endphp

    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">{{ $title ?? 'Data Aset' }}</h1>

        <div class="row">
            <div class="col-md-4 mb-2">
                <a href="{{ route('master.page_insert_aset') }}">
                    <button class="btn btn-dark">
                        <i class="fa fa-plus"></i> Data Aset
                    </button>
                </a>
                <a href="{{ route('master.page_insert_audit_by_location') }}">
                    <button class="btn btn-dark">
                        <i class="fa fa-plus"></i> Audit Berdasarkan Lokasi
                    </button>
                </a>
            </div>

            <div class="col-md-4 mb-2" style="float: right;">
                <form action="{{ route('master.import') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="input-group">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" name="fileExcel" required>
                            <label class="custom-file-label">Pilih file excel</label>
                        </div>
                        <button class="btn btn-success" type="submit">
                            <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>
                            Import
                        </button>
                    </div>
                </form>
            </div>

            <div class="col-md-4 mb-2" style="float: right;">
                <div class="form-group">
                    <select class="form-control" id="table-filter">
                        <option value="">Filter</option>
                        <option>NOT</option>
                        <option>LVA</option>
                    </select>
                </div>
            </div>
        </div>

        <a href="{{ route('master.export_data_aset') }}" class="btn btn-success mb-3">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
        <a href="{{ route('master.export_pdf_data_aset') }}" class="btn btn-danger mb-3">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>

        <table id="table" class="table table-striped table-responsive table-bordered" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th style="text-transform: capitalize;">image aset</th>
                    <th style="text-transform: capitalize;">ref aset</th>
                    <th style="text-transform: capitalize;">tag/kode aset</th>
                    <th style="text-transform: capitalize;">nama group jenis aset</th>
                    <th style="text-transform: capitalize;">nama</th>
                    <th style="text-transform: capitalize;">lokasi</th>
                    <th style="text-transform: uppercase;">lva</th>
                    <th style="text-transform: capitalize;">P I C Aset</th>
                    <th style="width:250px;">Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
    <!-- /.container-fluid -->
    </div>
    <!-- End of Main Content -->

    {{-- modal add audit (global) --}}
    <div class="modal fade" id="modal_add_audit" role="dialog">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Form Tambah Data Audit</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body" style="margin-bottom: 30px;">
                    <form id="formAudit" action="#">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="input">Audited on date</label>
                                <input type="date" name="ar_audit_date" id="ar_audit_date" class="form-control" required>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="input">Set Status</label>
                                <select class="form-control" id="ar_audit_status" name="ar_audit_status">
                                    <option value="">Choose One</option>
                                    @foreach ($dstatus as $sts)
                                        <option value="{{ $sts['id'] ?? $sts->id }}">
                                            {{ $sts['status_name'] ?? $sts->status_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="input">Set Location</label>
                                <select class="form-control" id="ar_audit_locations" name="ar_audit_locations">
                                    <option value="">Choose One</option>
                                    @foreach ($dlokasi as $lks)
                                        <option value="{{ $lks['id'] ?? $lks->id }}">
                                            {{ $lks['lokasi_nama'] ?? $lks->lokasi_nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="input">Asset Tag Numbers</label>
                                <select class="form-control" id="ar_audit_asetnumber" name="ar_audit_asetnumber"></select>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="input">Comments</label>
                                <textarea class="form-control" name="ar_audit_comments" id="ar_audit_comments"></textarea>
                            </div>
                        </div>
                        <input type="hidden" name="ar_created_by" id="ar_created_by" value="{{ $user->name ?? '' }}">
                        <input type="hidden" name="ar_userid" id="ar_userid" value="{{ $user->id ?? '' }}">
                    </form>
                </div>
                <div class="modal-footer">
                    <div class="text-right">
                        <button id="btnSaveAudit" onclick="saveAudit()" class="btn btn-outline-dark"
                            type="button">SUBMIT</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- modal add audit by ID --}}
    <div class="modal fade" id="modal_formAuditById" role="dialog">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Form Tambah Data Audit</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body" style="margin-bottom: 30px;">
                    <form id="formAuditById" action="#">
                        <input type="hidden" value="" name="id" />
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label>Tag/Kode Aset</label>
                                <input type="text" name="aset_tag" id="aset_tag" class="form-control" readonly>
                            </div>
                            <div class="form-group col-md-12">
                                <label>Nama Aset</label>
                                <input type="text" name="aset_name" id="aset_name" class="form-control" readonly>
                            </div>
                            <div class="form-group col-md-12">
                                <label>Audited on date</label>
                                <div id="datepicker" class="input-group date" data-date-format="dd-mm-yyyy">
                                    <input class="form-control" type="text" name="ar_audit_date">
                                    <div class="input-group-append">
                                        <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label>Set Status</label>
                                <select class="form-control" id="ar_audit_status" name="ar_audit_status">
                                    <option value="">Choose One</option>
                                    @foreach ($dstatus as $sts)
                                        <option value="{{ $sts['id'] ?? $sts->id }}">
                                            {{ $sts['status_name'] ?? $sts->status_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-12 ">
                                <label>Set Location</label>
                                <select class="form-control" id="ar_audit_locations" name="ar_audit_locations" disabled>
                                    <option value="">Choose One</option>
                                    @foreach ($dlokasi as $lks)
                                        <option value="{{ $lks['id'] ?? $lks->id }}">
                                            {{ $lks['lokasi_nama'] ?? $lks->lokasi_nama }} -
                                            {{ $lks['lokasi_ruangan'] ?? $lks->lokasi_ruangan }} -
                                            {{ $lks['lokasi_lantai'] ?? $lks->lokasi_lantai }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-12">
                                <label>Comments</label>
                                <textarea class="form-control" name="ar_audit_comments" id="ar_audit_comments"></textarea>
                            </div>
                        </div>
                        <input type="hidden" name="ar_created_by" id="ar_created_by" value="{{ $user->name ?? '' }}">
                        <input type="hidden" name="ar_userid" id="ar_userid" value="{{ $user->id ?? '' }}">
                    </form>
                </div>
                <div class="modal-footer">
                    <div class="text-right">
                        <button id="btnSaveAuditById" onclick="saveAuditByid()" class="btn btn-outline-dark"
                            type="button">SUBMIT</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- modal add mutasi --}}
    <div class="modal fade" id="modal_formMutasiById" role="dialog">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Form Tambah Perpindahan & Mutasi Aset</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body" style="margin-bottom: 30px;">
                    <input type="hidden" value="" name="id" id="id_data_aset">
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label>Tag/Kode Aset</label>
                            <input type="text" name="mutasi_tag" id="mutasi_tag" class="form-control" readonly>
                        </div>
                        <div class="form-group col-md-12">
                            <label>Nama Aset</label>
                            <input type="text" name="mutasi_name" id="mutasi_name" class="form-control" readonly>
                        </div>
                        <div class="form-group col-md-12">
                            <label>Tanggal Perpindahan & Mutasi Aset</label>
                            <div id="datepicker_mutasi" class="input-group date" data-date-format="dd-mm-yyyy" required>
                                <input class="form-control" type="text" name="mutasi_date" id="mutasi_date">
                                <div class="input-group-append">
                                    <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-12">
                            <label>Lokasi</label>
                            <select class="form-control" id="mutasi_locations" name="mutasi_locations">
                                <option value="">Choose One</option>
                                @foreach ($dlokasi as $lks)
                                    <option value="{{ $lks['id'] ?? $lks->id }}">
                                        {{ $lks['lokasi_nama'] ?? $lks->lokasi_nama }} -
                                        {{ $lks['lokasi_ruangan'] ?? $lks->lokasi_ruangan }} -
                                        {{ $lks['lokasi_lantai'] ?? $lks->lokasi_lantai }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label>PIC</label>
                            <select class="form-control" id="mutasi_pic" name="mutasi_pic" disabled>
                                <option value="">Choose One</option>
                                @foreach ($dpic as $pic)
                                    <option value="{{ $pic['id'] ?? $pic->id }}">{{ $pic['name'] ?? $pic->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label>Set Kategori Perpindahan/Mutasi</label>
                            <select class="form-control" id="mutasi_kategori" name="mutasi_kategori" required>
                                <option value="">Choose One</option>
                                <option value="Dijual">Dijual</option>
                                <option value="Rusak">Rusak</option>
                                <option value="Hibah">Hibah</option>
                                <option value="Waris">Waris</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                            <input type="text" name="mutasi_kategorilainnya" id="mutasi_kategorilainnya"
                                style="display: none;margin: 5px 0;" class="form-control"
                                placeholder="Tuliskan kategori lainnya">
                        </div>
                        <div class="form-group col-md-12">
                            <label>Number Of Document</label>
                            <input type="text" name="mutasi_numberofdocument" id="mutasi_numberofdocument"
                                class="form-control" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label>Notes/Remarks</label>
                            <textarea class="form-control" name="mutasi_notes" id="mutasi_notes"></textarea>
                        </div>
                        <div class="form-group row col-md-12" id="attach">
                            <label class="control-label col-md-2">Attachments</label>
                            <div class="col-sm-5 input_imglist" id="imglist">
                                <input type="file" name="files[]" class="form-control d-lg-block" multiple
                                    onchange='addinput()' id="inputimg0">
                            </div>
                            <div class="col-sm-5 input_imgdesc" id="imgdesc">
                                <input type="text" name="filesdesc[]" class="form-control" multiple id="inputdesc0"
                                    placeholder="Keterangan file">
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="mutasi_createdby" id="mutasi_createdby"
                        value="{{ $user->name ?? '' }}">
                    <input type="hidden" name="mutasi_userid" id="mutasi_userid" value="{{ $user->id ?? '' }}">
                </div>
                <div class="modal-footer">
                    <div class="text-right">
                        <button id="btnSaveMutasiById" onclick="saveMutasiByid()" class="btn btn-outline-dark"
                            type="button">SUBMIT</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // CSRF untuk semua AJAX POST
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            // Routing helper (Blade -> JS)
            const ROUTES = {
                list: "{{ route('api.master.ajax_list_data_aset') }}",
                select2_asetnumber: "{{ route('api.master.ajax_audit_asetnumber_select2js') }}",
                delete_tpl: "{{ route('api.master.ajax_delete_data_aset', ['id' => '___ID___']) }}",
                add_audit: "{{ route('api.master.ajax_add_audit') }}",
                add_audit_id_tpl: "{{ route('api.master.ajax_add_audit_id', ['id' => '___ID___']) }}",
                insert_audit_byid: "{{ route('api.master.ajax_insert_audit_byid') }}",
                add_mutasi_id_tpl: "{{ route('api.master.ajax_add_mutasi_id', ['id' => '___ID___']) }}",
                insert_mutasi_byid: "{{ route('api.master.ajax_insert_mutasi_byid') }}",
            };

            $(function() {
                $("#datepicker").datepicker({
                    autoclose: true,
                    todayHighlight: true,
                    enableOnReadonly: false,
                    format: 'dd-mm-yyyy'
                }).datepicker('setDate', '{{ now()->format('d-m-Y') }}');

                $("#datepicker_mutasi").datepicker({
                    autoclose: true,
                    todayHighlight: true,
                    enableOnReadonly: false,
                    format: 'dd-mm-yyyy'
                }).datepicker('update', new Date());
            });

            var table;
            var imgcount = 1;

            $(document).ready(function() {
                $('#mutasi_kategori').on('change', function() {
                    if (this.value === 'Lainnya') {
                        $("#mutasi_kategorilainnya").show();
                    } else {
                        $("#mutasi_kategorilainnya").hide();
                    }
                });

                table = $('#table').DataTable({
                    processing: true,
                    serverSide: true,
                    order: [],
                    ajax: {
                        url: ROUTES.list,
                        type: "POST"
                    },
                    columnDefs: [{
                            targets: [-1],
                            orderable: false,
                            className: 'text-center'
                        },
                        {
                            targets: [0],
                            orderable: false,
                            className: 'text-center'
                        },
                    ],
                    // 9 kolom sesuai thead
                    columns: [{
                            data: 0
                        }, // image aset (HTML <img> dari API)
                        {
                            data: 1
                        }, // ref aset
                        {
                            data: 2
                        }, // tag
                        {
                            data: 3
                        }, // group
                        {
                            data: 4
                        }, // nama aset
                        {
                            data: 5
                        }, // lokasi (dirangkai: nama - ruangan - lantai)
                        {
                            data: 6
                        }, // LVA
                        {
                            data: 7
                        }, // PIC Aset
                        {
                            data: 8,
                            orderable: false,
                            searchable: false
                        } // Action (HTML tombol)
                    ]
                });

                $('#table-filter').on('change', function() {
                    table.search(this.value).draw();
                });

                // select2 for aset numbers
                $('#ar_audit_asetnumber').select2({
                    placeholder: '--- Choose One ---',
                    ajax: {
                        url: ROUTES.select2_asetnumber,
                        dataType: 'json',
                        delay: 250,
                        processResults: function(data) {
                            return {
                                results: data
                            };
                        },
                        cache: true
                    }
                });
            });

            function delete_data_aset(id) {
                const swalWithBootstrapButtons = Swal.mixin({
                    customClass: {
                        confirmButton: 'btn btn-success',
                        cancelButton: 'btn btn-danger'
                    },
                    buttonsStyling: true
                });

                swalWithBootstrapButtons.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = ROUTES.delete_tpl.replace('___ID___', id);
                        $.ajax({
                            url: url,
                            type: "POST",
                            dataType: "JSON",
                            success: function() {
                                swalWithBootstrapButtons.fire('Deleted!', 'Your data has been deleted.',
                                    'success');
                                reload_table();
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error deleting data !',
                                    toast: true,
                                    position: 'center',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                            }
                        });
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        swalWithBootstrapButtons.fire('Cancelled', 'Your data is safe :)', 'info');
                    }
                });
            }

            function reload_table() {
                table.ajax.reload(null, false);
            }

            function audit_data_aset() {
                $('#modal_add_audit').modal('show');
            }

            function saveAudit() {
                $('#btnSaveAudit').text('saving...').attr('disabled', true);
                $.ajax({
                    url: ROUTES.add_audit,
                    type: "POST",
                    data: $('#formAudit').serialize(),
                    dataType: "JSON",
                    success: function(data) {
                        if (data.status) {
                            Swal.fire({
                                    icon: 'success',
                                    title: 'Data inserted successfully',
                                    toast: true,
                                    position: 'center',
                                    timer: 1500,
                                    showConfirmButton: false
                                })
                                .then(function() {
                                    window.location.href = "{{ route('master.data_aset_view') }}";
                                });
                        }
                        $('#btnSaveAudit').text('save').attr('disabled', false);
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Fill cannot empty!',
                            toast: true,
                            position: 'center',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        $('#btnSaveAudit').text('save').attr('disabled', false);
                    }
                });
            }

            function audit_data_aset_byid(id) {
                const url = ROUTES.add_audit_id_tpl.replace('___ID___', id);
                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: "JSON",
                    success: function(data) {
                        $('[name="id"]').val(data.id);
                        $('[name="aset_tag"]').val(data.aset_tag);
                        $('[name="aset_name"]').val(data.aset_name);
                        $('[name="ar_audit_status"]').val(data.id_status);
                        $('[name="ar_audit_locations"]').val(data.id_lokasi);
                        $('#modal_formAuditById').modal('show');
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Fill cannot empty!',
                            toast: true,
                            position: 'center',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                });
            }

            function saveAuditByid() {
                $('#btnSaveAuditById').text('saving...').attr('disabled', true);
                $.ajax({
                    url: ROUTES.insert_audit_byid,
                    type: "POST",
                    data: $('#formAuditById').serialize(),
                    dataType: "JSON",
                    success: function(data) {
                        if (data.status) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Data inserted successfully',
                                toast: true,
                                position: 'center',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            $('#formAuditById')[0].reset();
                            $('#modal_formAuditById').modal('hide');
                            reload_table();
                        }
                        $('#btnSaveAuditById').text('save').attr('disabled', false);
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Fill cannot empty!',
                            toast: true,
                            position: 'center',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        $('#btnSaveAuditById').text('save').attr('disabled', false);
                    }
                });
            }

            function addinput() {
                const idx = imgcount;
                const html = `
            <label class="control-label col-md-2">Attachments</label>
            <div class="col-sm-5">
                <input type="file" name="files[]" class="form-control d-lg-block" multiple onchange="addinput()" id="inputimg${idx}">
            </div>
            <div class="col-sm-5 input_imgdesc">
                <input type="text" name="filesdesc[]" class="form-control" multiple id="inputdesc${idx}" placeholder="Keterangan file">
            </div>`;
                $('#attach').append($(html));
                imgcount++;
            }

            function form_mutasi_byid(id) {
                const url = ROUTES.add_mutasi_id_tpl.replace('___ID___', id);
                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: "JSON",
                    success: function(data) {
                        $('#id_data_aset').val(data.id);
                        $('#mutasi_tag').val(data.aset_tag);
                        $('#mutasi_name').val(data.aset_name);
                        $('#mutasi_locations').val(data.id_lokasi);
                        $('#mutasi_pic').val(data.checked_out_to);
                        $('#modal_formMutasiById').modal('show');
                    }
                });
            }

            function saveMutasiByid() {
                var id_data_aset = $("#id_data_aset").val();
                var formData = new FormData();
                formData.append('id_data_aset', id_data_aset);
                formData.append('mutasi_date', $("#mutasi_date").val());
                formData.append('mutasi_locations', $("#mutasi_locations").val());
                formData.append('mutasi_numberofdocument', $("#mutasi_numberofdocument").val());
                formData.append('mutasi_kategori', $("#mutasi_kategori").val());
                formData.append('mutasi_kategorilainnya', $("#mutasi_kategorilainnya").val());
                formData.append('mutasi_pic', $("#mutasi_pic").val());
                formData.append('mutasi_notes', $("#mutasi_notes").val());
                formData.append('mutasi_createdby', $("#mutasi_createdby").val());
                formData.append('formdesc0', $("#inputdesc0").val());
                formData.append('formimage0', $("#inputimg0")[0].files[0]);

                for (let i = 1; i < imgcount; i++) {
                    formData.append('formdesc' + i, $("#inputdesc" + i).val());
                    const img = $("#inputimg" + i)[0]?.files?.[0] ?? null;
                    if (img) formData.append('formimage' + i, img);
                }

                $.ajax({
                    url: ROUTES.insert_mutasi_byid,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function() {
                        Swal.fire({
                            position: 'top-end',
                            icon: 'success',
                            title: 'Your data has been inserted',
                            showConfirmButton: false,
                            timer: 1500
                        });
                        $('#modal_formMutasiById').modal('hide');
                        location.reload();
                    },
                    error: function(error) {
                        console.log(error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Failed to insert data',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                });
            }
        </script>
    @endpush
@endsection
