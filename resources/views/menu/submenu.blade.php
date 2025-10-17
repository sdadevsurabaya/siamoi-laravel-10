@extends('layout.admin.app')
@section('content')
    {{-- resources/views/menu/submenu.blade.php --}}
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">{{ $title ?? 'Submenu Management' }}</h1>
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            @if ($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    <ul class="mb-0 pl-3">
                                        @foreach ($errors->all() as $err)
                                            <li>{{ $err }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if (session('message'))
                                {!! session('message') !!}
                            @endif

                            <div class="table-responsive">
                                <a href="#" class="btn btn-dark mb-3" data-toggle="modal"
                                    data-target="#ModalAddSubMenu">
                                    Add New Sub Menu
                                </a>

                                <table class="table table-bordered table-striped" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Title</th>
                                            <th scope="col">Menu</th>
                                            <th scope="col">Url</th>
                                            <th scope="col">Icon</th>
                                            <th scope="col">Active</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($Submenu as $sm)
                                            <tr>
                                                <th scope="row">{{ $loop->iteration }}</th>
                                                <td>{{ $sm->title }}</td>
                                                <td>{{ optional($sm->menu)->menu ?? '-' }}</td>
                                                <td>{{ $sm->url }}</td>
                                                <td>{{ $sm->icon }}</td>
                                                <td>{{ (int) $sm->is_active === 1 ? '1' : '0' }}</td>
                                                <td>
                                                    <a href="#" data-toggle="modal" data-target="#ModalEditSubMenu"
                                                        data-id="{{ $sm->id }}" data-title="{{ $sm->title }}"
                                                        data-menu_id="{{ $sm->menu_id }}" data-url="{{ $sm->url }}"
                                                        data-icon="{{ $sm->icon }}"
                                                        data-is_active="{{ (int) $sm->is_active }}"
                                                        class="badge badge-info">Edit</a>
                                                    <a href="#" data-toggle="modal" data-target="#ModalDeleteSubMenu"
                                                        data-id="{{ $sm->id }}" class="badge badge-danger">Delete</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Error & flash --}}

    </div>
    </div>

    {{-- Add Modal --}}
    <div class="modal fade" id="ModalAddSubMenu" tabindex="-1" role="dialog" aria-labelledby="ModalAddSubMenuLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form method="POST" action="{{ route('submenu.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="ModalAddSubMenuLabel">Add New SubMenu</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <input type="text" name="title" class="form-control" placeholder="Submenu title"
                            value="{{ old('title') }}">
                    </div>

                    <div class="form-group">
                        <select name="menu_id" class="form-control">
                            <option value="">Choose One</option>
                            @foreach ($menu as $m)
                                <option value="{{ $m->id }}">{{ $m->menu }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <input type="text" name="url" class="form-control" placeholder="Submenu URL"
                            value="{{ old('url') }}">
                    </div>

                    <div class="form-group">
                        <input type="text" name="icon" class="form-control" placeholder="Submenu Icon"
                            value="{{ old('icon') }}">
                    </div>

                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" id="add_is_active" class="form-check-input"
                                value="1" checked>
                            <label class="form-check-label" for="add_is_active">Active?</label>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div class="modal fade" id="ModalEditSubMenu" tabindex="-1" role="dialog" aria-labelledby="ModalEditSubMenuLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form method="POST" action="{{ route('submenu.update') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="ModalEditSubMenuLabel">Edit SubMenu</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="form-group">
                        <input type="text" name="title" id="edit_title" class="form-control"
                            placeholder="Submenu title">
                    </div>

                    <div class="form-group">
                        <select name="menu_id" id="edit_menu_id" class="form-control" required>
                            <option value="">Choose One</option>
                            @foreach ($menu as $m)
                                <option value="{{ $m->id }}">{{ $m->menu }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <input type="text" name="url" id="edit_url" class="form-control"
                            placeholder="Submenu URL">
                    </div>

                    <div class="form-group">
                        <input type="text" name="icon" id="edit_icon" class="form-control"
                            placeholder="Submenu Icon">
                    </div>

                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" id="edit_is_active" class="form-check-input"
                                value="1">
                            <label class="form-check-label" for="edit_is_active">Active?</label>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div class="modal fade" id="ModalDeleteSubMenu" tabindex="-1" role="dialog"
        aria-labelledby="ModalDeleteSubMenuLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form method="POST" action="{{ route('submenu.delete') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="ModalDelRoleLabel">Delete SubMenu</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>

                <div class="modal-body">
                    <h3 class="text-center">Are you sure want to delete?</h3>
                    <input type="hidden" name="id" id="delete_id">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // open edit modal
            $('#ModalEditSubMenu').on('show.bs.modal', function(event) {
                const div = $(event.relatedTarget);
                $('#edit_id').val(div.data('id'));
                $('#edit_title').val(div.data('title'));
                $('#edit_menu_id').val(div.data('menu_id'));
                $('#edit_url').val(div.data('url'));
                $('#edit_icon').val(div.data('icon'));
                const isActive = parseInt(div.data('is_active')) === 1;
                $('#edit_is_active').prop('checked', isActive);
            });

            // open delete modal
            $('#ModalDeleteSubMenu').on('show.bs.modal', function(event) {
                const div = $(event.relatedTarget);
                $('#delete_id').val(div.data('id'));
            });
        });
    </script>

@endsection
