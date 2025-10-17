{{-- resources/views/admin/schedule.blade.php --}}
@extends('layout.admin.app')

@section('content')
    <style type="text/css">
        .nav-tabs a.nav-link {
            border: solid 4px rgba(0, 0, 0, .25) !important;
            border-left-width: 0 !important;
            border-top-width: 0 !important;
            border-right-width: 0 !important;
            color: rgba(0, 0, 0, .5);
            font-size: 1.25rem;
        }
    </style>

    @php
        $seret = '<span class="badge badge-danger">' . count($dscheduleopen) . '</span>';
    @endphp

    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Privacy</h1>

        <nav class="mb-4">
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <a class="nav-link active" id="nav-schedule-tab" data-toggle="tab" href="#nav-schedule" role="tab"
                    aria-controls="nav-schedule" aria-selected="false">
                    Schedule {!! count($dscheduleopen) > 0 ? $seret : '' !!}
                </a>
                <a class="nav-link" id="nav-asuransi-tab" data-toggle="tab" href="#nav-asuransi" role="tab"
                    aria-controls="nav-asuransi" aria-selected="false">Asuransi</a>
            </div>
        </nav>

        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="nav-schedule" role="tabpanel" aria-labelledby="nav-schedule-tab">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <button class="btn btn-dark mr-3" style="float: left;" onclick="add_newSchedule()">
                                    <i class="fa fa-plus"></i> Add New
                                </button>
                                <table id="table-schedule" class="table table-bordered table-striped" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th style="text-transform: capitalize;">schedule status</th>
                                            <th style="text-transform: capitalize;">schedule date</th>
                                            <th style="text-transform: capitalize;">schedule reminder</th>
                                            <th style="text-transform: capitalize;">schedule type</th>
                                            <th style="text-transform: capitalize;">schedule notes</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /tab schedule -->

            <div class="tab-pane fade" id="nav-asuransi" role="tabpanel" aria-labelledby="nav-asuransi-tab">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <button class="btn btn-dark mr-3" style="float: left;" onclick="add_dataAsuransi()">
                                    <i class="fa fa-plus"></i> Add New
                                </button>
                                <table id="table-asuransi" class="table table-bordered table-striped" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th style="text-transform: capitalize;">nama asuransi</th>
                                            <th style="text-transform: capitalize;">tlp asuransi</th>
                                            <th style="text-transform: capitalize;">no asuransi / polis</th>
                                            <th style="text-transform: capitalize;">jenis asuransi</th>
                                            <th style="text-transform: capitalize;">masa berlaku</th>
                                            <th style="text-transform: capitalize;">sisa hari</th>
                                            <th style="text-transform: capitalize;">keterangan</th>
                                            <th style="text-transform: capitalize;">status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /tab asuransi -->
        </div>
    </div>

    <!-- modal add Schedule-->
    <div class="modal fade" id="modal_formSchedule" role="dialog">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body form-services" style="margin-bottom: 30px;">
                    <form id="form-schedule" class="form-horizontal">
                        <input type="hidden" name="fsc_dibuat_oleh" id="fsc_dibuat_oleh" value="{{ $user['name'] }}">
                        <div class="form-group row">
                            <label class="control-label col-md-2">Tanggal Schedule</label>
                            <div id="datepicker_schedule" class="input-group date col-md-10" data-date-format="dd-mm-yyyy">
                                <input class="form-control" type="text" name="schedule_date">
                                <div class="input-group-append">
                                    <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="control-label col-md-2">Schedule Type</label>
                            <div class="col-sm-10">
                                <select name="schedule_type" id="schedule_type" class="form-control">
                                    <option value="">Choose One</option>
                                    <option value="inspection">Inspection</option>
                                    <option value="maintenance">Maintenance</option>
                                    <option value="repair">Repair</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="control-label col-md-2">Schedule Status</label>
                            <div class="col-sm-10">
                                <input type="text" name="schedule_status" id="schedule_status" class="form-control"
                                    value="Open" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="control-label col-md-2">Notes</label>
                            <div class="col-sm-10">
                                <textarea type="text" rows="3" name="schedule_notes" id="schedule_notes" class="form-control"
                                    placeholder="Add your notes here" required></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick='scheduleSubmitForm()' class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
    <!-- end modal add Schedule -->

    <!-- modal add Asuransi -->
    <div class="modal fade" id="modal_formAsuransi" role="dialog">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body form" style="margin-bottom: 30px;">
                    <form action="#" id="form-asuransi" class="form-horizontal">
                        <input type="hidden" name="fasu_dibuat_oleh" id="fasu_dibuat_oleh" value="{{ $user['name'] }}">
                        <div class="form-group row">
                            <label class="control-label col-md-2">From Schedule</label>
                            <div class="col-sm-10">
                                <select class="form-control" id="fasu_id_schedule" name="fasu_id_schedule">
                                    <option value="">Choose One</option>
                                    @foreach ($dschedule as $dsch)
                                        <option value="{{ $dsch['id'] }}">{{ $dsch['schedule_notes'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="colFormLabel" class="col-sm-2 col-form-label">Nama Asuransi</label>
                            <div class="col-sm-10">
                                <select class="form-control" id="asuransi_name" name="asuransi_name">
                                    <option value="">Choose One</option>
                                    @foreach ($dvendor as $dvn)
                                        <option value="{{ $dvn['id'] }}">{{ $dvn['vendor_name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="colFormLabel" class="col-sm-2 col-form-label">Telp Asuransi</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="asuransi_telp"
                                    placeholder="Telp Asuransi">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="colFormLabel" class="col-sm-2 col-form-label">No Asuransi / Polis</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="asuransi_polis"
                                    placeholder="No Asuransi / Polis">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="colFormLabel" class="col-sm-2 col-form-label">Jenis Asuransi</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="asuransi_jenis"
                                    placeholder="Jenis Asuransi">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="colFormLabel" class="col-sm-2 col-form-label">Masa Berlaku Asuransi</label>
                            <div id="datepicker_jatuh_tempo_asuransi" class="input-group date col-sm-10">
                                <input type="text" class="form-control" name="asuransi_masaberlaku"
                                    placeholder="Masa Berlaku Asuransi">
                                <div class="input-group-append">
                                    <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="colFormLabel" class="col-sm-2 col-form-label">Keterangan Asuransi</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="asuransi_notes"
                                    placeholder="Keterangan Asuransi">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" id="btnasuransiSubmitForm" onclick="asuransiSubmitForm()"
                        class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <!-- modal update status pelaksanaan asuransi -->
    <div class="modal fade" id="modal_formupdate_statusPelAsu" role="dialog">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body form" style="margin-bottom: 30px;">
                    <form action="#" id="formupdate_statusPelAsu" class="form-horizontal">
                        <input type="hidden" value="" name="id" />
                        <input type="hidden" value="" name="id_schedule" />
                        <div class="form-group row">
                            <label class="control-label col-md-2">Status</label>
                            <div class="col-sm-10">
                                <select class="form-control" name="asuransi_done" required="required">
                                    <option value="pending">Pending</option>
                                    <option value="selesai">Selesai</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" id="btnSaveupdate_statusPelAsu" onclick="saveupdate_statusPelAsu()"
                        class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Scripts khusus halaman ini --}}
    <script type="text/javascript">
        $(function() {
            $("#datepicker_schedule").datepicker({
                autoclose: true,
                todayHighlight: true,
                format: 'dd-mm-yyyy'
            }).datepicker('update', new Date());

            $("#datepicker_jatuh_tempo_asuransi").datepicker({
                autoclose: true,
                todayHighlight: true,
                format: 'dd-mm-yyyy'
            }).datepicker('update', new Date());
        });

        var table;
        var base_url = '{{ url('') }}/';

        function reload_table() {
            table.ajax.reload(null, false);
        }
        // load table schedule
        $(document).ready(function() {
            table = $('#table-schedule').DataTable({
                "processing": true,
                "serverSide": true,
                "order": [],
                "ajax": {
                    "url": "{{ url('api/admin/ajax_list_schedule') }}",
                    "type": "POST"
                },
                "columnDefs": [{
                    "targets": [-1],
                    "orderable": false,
                    "className": "text-center",
                }, ],
            });
        });

        function add_newSchedule() {
            $('#modal_formSchedule').modal('show');
            $('.modal-title').text('Add New Schedule');
        }

        function scheduleSubmitForm() {
            var form = $("#form-schedule").serialize();
            $.ajax({
                type: "POST",
                url: "{{ url('api/admin/ajax_insert_formschedule') }}",
                data: form,
                success: function(data) {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: 'Your data has been inserted',
                        showConfirmButton: false,
                        timer: 1500
                    })
                    $('#modal_formSchedule').modal('hide');
                    location.reload();
                }
            });
        }

        $(document).ready(function() {
            table = $('#table-asuransi').DataTable({
                "processing": true,
                "serverSide": true,
                "order": [],
                "ajax": {
                    "url": "{{ url('api/admin/ajax_list_asuransi') }}",
                    "type": "POST"
                },
                "columnDefs": [{
                        "targets": [-1],
                        "orderable": false,
                        "className": "text-center",
                    },
                    {
                        "targets": [-2],
                        "orderable": false,
                        "className": "text-center",
                    }
                ],
            });
        });

        function delete_schedule(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger'
                },
                buttonsStyling: true
            })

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
                    $.ajax({
                        url: "{{ url('api/admin/ajax_delete_schedule') }}/" + id,
                        type: "POST",
                        dataType: "JSON",
                        success: function(data) {
                            swalWithBootstrapButtons.fire('Deleted!', 'Your data has been deleted.',
                                'success')
                            location.reload();
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'center',
                                showConfirmButton: false,
                                timer: 1500,
                                timerProgressBar: true,
                                didOpen: (toast) => {
                                    toast.addEventListener('mouseenter', Swal.stopTimer)
                                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                                }
                            })
                            Toast.fire({
                                icon: 'error',
                                title: 'Error deleting data !'
                            })
                        }
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    swalWithBootstrapButtons.fire('Cancelled', 'Your data is safe :)', 'info')
                }
            })
        }

        function add_dataAsuransi() {
            $('#modal_formAsuransi').modal('show');
            $('.modal-title').text('Tambah Data Asuransi');
        }

        function asuransiSubmitForm() {
            var form = $("#form-asuransi").serialize();
            $.ajax({
                type: "POST",
                url: "{{ url('api/admin/ajax_insert_formasuransi') }}",
                data: form,
                success: function(data) {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: 'Your data has been inserted',
                        showConfirmButton: false,
                        timer: 1500
                    })
                    $('#modal_formAsuransi').modal('hide');
                    location.reload();
                }
            });
        }

        function edit_asuransi_statusPel(id) {
            $('.modal-title').text('Update Status Pembayaran Asuransi');
            $.ajax({
                url: "{{ url('api/admin/ajax_edit_asuransi_status') }}/" + id,
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                    $('[name="id"]').val(data.id);
                    $('[name="id_schedule"]').val(data.id_schedule);
                    $('[name="asuransi_done"]').val(data.asuransi_done);
                    $('#modal_formupdate_statusPelAsu').modal('show');
                }
            });
        }

        function saveupdate_statusPelAsu() {
            $('#btnSaveupdate_statusPelAsu').text('saving...');
            $('#btnSaveupdate_statusPelAsu').attr('disabled', true);
            var url = "{{ url('api/admin/ajax_update_asuransistatusPelAsu') }}";
            var titlenotif = "Data updated successfully";

            $.ajax({
                url: url,
                type: "POST",
                data: $('#formupdate_statusPelAsu').serialize(),
                dataType: "JSON",
                success: function(data) {
                    if (data.status) {
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'center',
                            showConfirmButton: false,
                            timer: 1500,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                                toast.addEventListener('mouseenter', Swal.stopTimer)
                                toast.addEventListener('mouseleave', Swal.resumeTimer)
                            }
                        })
                        Toast.fire({
                            icon: 'success',
                            title: titlenotif
                        })
                        $('#modal_formupdate_statusPelAsu').modal('hide');
                        location.reload();
                    }
                    $('#btnSaveupdate_statusPelAsu').text('save');
                    $('#btnSaveupdate_statusPelAsu').attr('disabled', false);
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'center',
                        showConfirmButton: false,
                        timer: 1500,
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer)
                            toast.addEventListener('mouseleave', Swal.resumeTimer)
                        }
                    })
                    Toast.fire({
                        icon: 'error',
                        title: 'Fill cannot empty!'
                    })
                    $('#btnSaveupdate_statusPelAsu').text('save');
                    $('#btnSaveupdate_statusPelAsu').attr('disabled', false);
                }
            });
        }
    </script>
@endsection
