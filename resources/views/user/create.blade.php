@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h5 class="mb-3">Tambah Pengguna</h5>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="/user/store" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Induk OPD</label>
                    <input type="text" name="induk_opd" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Unit Kerja</label>
                    <input type="text" name="unit_kerja" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Alamat</label>
                    <input type="text" name="alamat" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Pengguna</label>
                    <select name="user_level" class="form-select">
                        <option>Admin</option>
                        <option>Puskesmas</option>
                    </select>
                </div>

                <button class="btn btn-primary float-end">Submit</button>
            </form>

        </div>
    </div>

</div>
@endsection
