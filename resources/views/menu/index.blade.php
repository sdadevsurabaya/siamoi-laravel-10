@extends('layout.admin.app')
@section('content')
    {{-- resources/views/menu/index.blade.php --}}
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">{{ $title ?? 'Menu Management' }}</h1>
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            {{-- Error & flash --}}
                            @error('menu')
                                <div class="alert alert-danger" role="alert">{{ $message }}</div>
                            @enderror
                            @if (session('message'))
                                {!! session('message') !!}
                            @endif

                            <a href="#" class="btn btn-dark mb-3" data-toggle="modal" data-target="#ModalAddMenu">
                                Add New Menu
                            </a>

                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Menu</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($menu as $mn)
                                        <tr>
                                            <th scope="row">{{ $loop->iteration }}</th>
                                            <td>{{ $mn->menu }}</td>
                                            <td>
                                                <a href="#" class="badge badge-info" data-toggle="modal"
                                                    data-target="#ModalEditMenu" data-id="{{ $mn->id }}"
                                                    data-menu="{{ $mn->menu }}" data-icon="{{ $mn->icon }}">
                                                    Edit
                                                </a>
                                                <a href="#" class="badge badge-danger" data-toggle="modal"
                                                    data-target="#ModalDeleteMenu" data-id="{{ $mn->id }}">
                                                    Delete
                                                </a>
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
    </div>


    {{-- Add Modal --}}
    <div class="modal fade" id="ModalAddMenu" tabindex="-1" role="dialog" aria-labelledby="ModalAddMenuLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form method="POST" action="{{ route('menu.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="ModalAddMenuLabel">Add New Menu</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Name Menu</label>
                        <input type="text" name="menu" class="form-control" placeholder="Enter menu"
                            value="{{ old('menu') }}">
                    </div>
                    <div class="form-group">
                        <label>Icon Menu</label>
                        <input type="text" name="icon" class="form-control" placeholder="Enter Icon"
                            value="{{ old('icon') }}">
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
    <div class="modal fade" id="ModalEditMenu" tabindex="-1" role="dialog" aria-labelledby="ModalEditMenuLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form method="POST" action="{{ route('menu.update') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="ModalEditMenuLabel">Edit Menu</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit-id">
                    <div class="form-group">
                        <label>Name Menu</label>
                        <input type="text" name="menu" id="edit-menu" class="form-control" placeholder="Enter menu">
                    </div>
                    <div class="form-group">
                        <label>Icon Menu</label>
                        <input type="text" name="icon" id="edit-icon" class="form-control" placeholder="Enter icon">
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
    <div class="modal fade" id="ModalDeleteMenu" tabindex="-1" role="dialog" aria-labelledby="ModalDeleteMenuLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form method="POST" action="{{ route('menu.delete') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="ModalDeleteenuLabel">Delete Menu</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <h3 class="text-center">Are you sure want to delete?</h3>
                    <input type="hidden" name="id" id="delete-id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Delete</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            $('#ModalEditMenu').on('show.bs.modal', function(event) {
                const div = $(event.relatedTarget);
                $('#edit-id').val(div.data('id'));
                $('#edit-menu').val(div.data('menu'));
                $('#edit-icon').val(div.data('icon'));
            });

            $('#ModalDeleteMenu').on('show.bs.modal', function(event) {
                const div = $(event.relatedTarget);
                $('#delete-id').val(div.data('id'));
            });
        });
    </script>
@endsection
