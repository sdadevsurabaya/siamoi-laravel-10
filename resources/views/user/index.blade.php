@extends('layout.admin.app')

@section('content')
    {{-- resources/views/user/index.blade.php --}}
    {{-- Jika pakai layout, ganti <div class="container-fluid"> dgn @section('content') dsb. --}}

    <style type="text/css">
        .card {
            background-color: #fff;
            border: none;
            border-radius: 0.625rem;
        }

        .card-small {
            box-shadow: 0 2px 0 rgb(90 97 105 / 11%), 0 4px 8px rgb(90 97 105 / 12%), 0 10px 10px rgb(90 97 105 / 6%), 0 7px 70px rgb(90 97 105 / 10%);
        }

        .upload-img {
            position: absolute;
            right: 22px;
            z-index: 1;
            top: 10px;
        }

        .upload-img input {
            display: none;
        }

        .upload-img input+label {
            display: inline-block;
            width: 34px;
            height: 34px;
            padding: 4px;
            margin-bottom: 0;
            border-radius: 100%;
            background: #FFFFFF;
            border: 1px solid transparent;
            box-shadow: 0px 2px 4px 0px rgb(0 0 0 / 12%);
            cursor: pointer;
            font-weight: normal;
            transition: all 0.2s ease-in-out;
        }

        .avatar {
            position: relative;
            max-width: 205px;
        }

        .avatar-img img {
            width: 125px;
            height: 125px;
            position: relative;
            border-radius: 100%;
            box-shadow: 0px 2px 4px 0px rgb(0 0 0 / 10%);
        }
    </style>

    <!-- Begin Page Content -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <h1 class="h3 mb-4 text-gray-800 col-12 col-sm-4 text-center text-sm-left">{{ $title ?? 'My Profile' }}</h1>

        <div class="row">
            <div class="col-lg-8 pr-1">
                {{-- Flash message (HTML) dari controller --}}
                @if (session('message'))
                    {!! session('message') !!}
                @endif
            </div>
        </div>

        {{-- detail account and update profile --}}
        <form method="POST" action="{{ route('user.updateProfile') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-lg-4">
                    <div class="card card-small mb-4 pt-3">
                        <div class="border-bottom text-center">
                            <div class="avatar mb-5 mx-auto">
                                <div class="upload-img">
                                    <input type="file" name="image" id="imageUpload" accept="image/*">
                                    <label for="imageUpload">
                                        <i class="fa fa-camera upload-button"></i>
                                    </label>
                                </div>
                                <div class="avatar-img">
                                    <img class="rounded-circle img-fluid"
                                        src="{{ asset('assets/img/profile/' . ($user->image ?? 'default.jpg')) }}"
                                        alt="user" width="110">
                                </div>
                            </div>
                            <h4 class="mb-1 text-dark">{{ $user->name }}</h4>
                            <div class="d-flex justify-content-center">
                                <span class="mr-2">
                                    <p class="d-block mb-2">{{ $user->department }}</p>
                                </span>
                                <span class="mr-2">
                                    <p class="d-block mb-2">{{ $user->bagian }}</p>
                                </span>
                                <span>
                                    <p class="d-block mb-2">{{ $user->jabatan }}</p>
                                </span>
                            </div>
                        </div>
                    </div>
                </div><!-- /.col-left -->

                <div class="col-lg-8">
                    <div class="card card-small mb-4">
                        <div class="card-header border-bottom">
                            <h6 class="m-0 text-dark">Detail Akun</h6>
                        </div>

                        <ul class="list-group list-group-flush">
                            <li class="list-group-item p-3">
                                <div class="row">
                                    <div class="col">
                                        <div class="form-row">
                                            {{-- di controller updateProfile, email dipakai untuk where --}}
                                            <input type="hidden" name="email" id="email" value="{{ $user->email }}"
                                                readonly>

                                            <div class="form-group col-md-6">
                                                <label for="feFirstName">Nama</label>
                                                <input type="text" class="form-control" name="name"
                                                    value="{{ old('name', $user->name) }}" placeholder="Nama" readonly>
                                                @error('name')
                                                    <small class="text-danger pl-1">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="tlp">Telp</label>
                                                <input type="text" class="form-control" name="no_telp"
                                                    value="{{ old('no_telp', $user->no_telp) }}" placeholder="Tlp">
                                                @error('no_telp')
                                                    <small class="text-danger pl-1">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="nik">Nomor Induk Karyawan</label>
                                                <input type="text" class="form-control" name="nik"
                                                    value="{{ old('nik', $user->nik) }}" placeholder="NIK" readonly>
                                                @error('nik')
                                                    <small class="text-danger pl-1">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="dept">Departemen</label>
                                                <input type="text" class="form-control" name="department"
                                                    value="{{ old('department', $user->department) }}"
                                                    placeholder="Departemen">
                                                @error('department')
                                                    <small class="text-danger pl-1">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="bagian">Bagian</label>
                                                <input type="text" class="form-control" name="bagian"
                                                    value="{{ old('bagian', $user->bagian) }}" placeholder="Bagian">
                                                @error('bagian')
                                                    <small class="text-danger pl-1">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="jabatan">Jabatan</label>
                                                <select name="jabatan" class="form-control">
                                                    <option value="">Choose One</option>
                                                    <option value="Manager" @selected(old('jabatan', $user->jabatan) === 'Manager')>Manager</option>
                                                    <option value="Supervisor"@selected(old('jabatan', $user->jabatan) === 'Supervisor')>Supervisor
                                                    </option>
                                                    <option value="Staff" @selected(old('jabatan', $user->jabatan) === 'Staff')>Staff</option>
                                                    <option value="OS" @selected(old('jabatan', $user->jabatan) === 'OS')>OS</option>
                                                </select>
                                                @error('jabatan')
                                                    <small class="text-danger pl-1">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="text-right">
                                            <button type="submit" class="btn btn-dark">Update Account</button>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>

                    </div>
                </div><!-- /.col-right -->
            </div>
        </form>

        {{-- change password --}}
        <form method="POST" action="{{ route('user.changePassword') }}">
            @csrf
            <div class="row">
                <div class="col-lg-4"></div>

                <div class="col-lg-8">
                    <div class="card card-small mb-4">
                        <div class="card-header border-bottom">
                            <h6 class="m-0 text-dark">Ganti Password</h6>
                        </div>

                        <ul class="list-group list-group-flush">
                            <li class="list-group-item p-3">
                                <div class="row">
                                    <div class="col">
                                        <div class="form-row">
                                            <div class="form-group col-md-4">
                                                <label>Password Sebelumnya</label>
                                                <input type="password" name="currentpassword" id="currentpassword"
                                                    class="form-control" placeholder="Masukan password sebelumnya">
                                                @error('currentpassword')
                                                    <small class="text-danger pl-3">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label>Password Baru</label>
                                                <input type="password" name="password1" id="password1"
                                                    class="form-control" placeholder="Masukan password baru">
                                                @error('password1')
                                                    <small class="text-danger pl-3">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label>Ulangi Password</label>
                                                <input type="password" name="password2" id="password2"
                                                    class="form-control" placeholder="Ulangi password">
                                                <span id="messagePass"></span>
                                                @error('password2')
                                                    <small class="text-danger pl-3">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="text-right">
                                            <button type="submit" class="btn btn-dark" id="submitChangePass">Update
                                                Password</button>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>

                    </div>
                </div>
            </div>
        </form>
    </div>
    </div>
    <!-- /.container-fluid -->

    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            var p1 = document.getElementById('password1');
            var p2 = document.getElementById('password2');
            var msg = document.getElementById('messagePass');
            var btn = document.getElementById('submitChangePass');

            function check() {
                if (!p1 || !p2) return;
                if (p1.value === p2.value) {
                    if (msg) {
                        msg.innerHTML = 'Password match !';
                        msg.style.color = 'green';
                    }
                    if (btn) {
                        btn.disabled = false;
                    }
                } else {
                    if (msg) {
                        msg.innerHTML = 'Password not match !';
                        msg.style.color = 'red';
                    }
                    if (btn) {
                        btn.disabled = true;
                    }
                }
            }

            if (p1) p1.addEventListener('keyup', check);
            if (p2) p2.addEventListener('keyup', check);
        });
    </script>
@endsection
