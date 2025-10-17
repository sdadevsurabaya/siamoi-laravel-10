{{-- resources/views/admin/role.blade.php --}}
@extends('layout.admin.app')

@section('content')
    <!-- Begin Page Content -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <h1 class="h3 mb-4 text-gray-800" id="idx">{{ $title }}</h1>
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            @error('menu')
                                <div class="alert alert-danger" role="alert">{{ $message }}</div>
                            @enderror
                            {!! session('message') !!}

                            <div class="table-responsive">
                                <a href="#" class="btn btn-dark mb-3" data-toggle="modal"
                                    data-target="#ModalAddRole">Add
                                    New
                                    Role</a>
                                <table class="table table-bordered table-striped" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Role</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 1; @endphp
                                        @foreach ($role as $r)
                                            <tr>
                                                <th scope="row">{{ $i }}</th>
                                                <td>{{ $r['role'] }}</td>
                                                <td>
                                                    <a href="{{ url('admin/roleaccess/' . $r['id']) }}"
                                                        class="badge badge-warning">Access</a>
                                                    <a href="#" class="badge badge-info" data-toggle="modal"
                                                        data-target="#ModalEditRole" data-id="{{ $r['id'] }}"
                                                        data-role="{{ $r['role'] }}">Edit</a>
                                                    <a href="#" class="badge badge-danger" data-toggle="modal"
                                                        data-target="#ModalDelRole" data-id="{{ $r['id'] }}">Delete</a>
                                                </td>
                                            </tr>
                                            @php $i++; @endphp
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

    <!-- Modal Add-->
    <div class="modal fade" id="ModalAddRole" tabindex="-1" role="dialog" aria-labelledby="ModalAddRoleLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ModalAddRoleLabel">Add New Role</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="{{ url('admin/role') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Name Role</label>
                            <input type="text" name="role" class="form-control" placeholder="Enter role">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit-->
    <div class="modal fade" id="ModalEditRole" tabindex="-1" role="dialog" aria-labelledby="ModalEditRoleLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ModalEditRoleLabel">Edit Role</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="{{ url('admin/roleUpdate') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Name Role</label>
                            <input type="hidden" name="id" class="form-control" id="id">
                            <input type="text" name="role" class="form-control" id="role">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Delete-->
    <div class="modal fade" id="ModalDelRole" tabindex="-1" role="dialog" aria-labelledby="ModalDelRoleLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ModalDelRoleLabel">Delete Role</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="{{ url('admin/roleDelete') }}">
                    @csrf
                    <div class="modal-body">
                        <h3 class="text-center">Are you sure want to delete?</h3>
                        <div class="form-group">
                            <input type="hidden" name="id" class="form-control" id="id">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-dark" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#ModalEditRole').on('show.bs.modal', function(event) {
                var div = $(event.relatedTarget)
                var modal = $(this)
                modal.find('#id').attr("value", div.data('id'));
                modal.find('#role').attr("value", div.data('role'));
            });

            $('#ModalDelRole').on('show.bs.modal', function(event) {
                var div = $(event.relatedTarget)
                var modal = $(this)
                modal.find('#id').attr("value", div.data('id'));
            });
        });
    </script>
@endsection
