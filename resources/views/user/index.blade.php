@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-semibold mb-0">User</h5>
        <small class="text-muted">Master Data &nbsp;›&nbsp; User</small>
    </div>

    {{-- CARD --}}
    <div class="card shadow-sm">
        <div class="card-body">

            {{-- TOP TABLE --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    Show
                    <select class="form-select d-inline-block w-auto mx-1">
                        <option>10</option>
                    </select>
                    entries
                </div>

                <div class="d-flex gap-2">
                    <input type="text" class="form-control" placeholder="Search">
                    <button class="btn btn-warning text-white">
            <a href="{{ route('user.create') }}" class="btn btn-primary text-white">Tambah</a>
                    </button>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="table-responsive">
                <table class="table align-middle table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Username</th>
                            <th>User Level</th>
                            <th>Created At</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>superadmin</td>
                            <td>-</td>
                            <td>superadmin</td>
                            <td>superadmin</td>
                            <td>2024-11-01 09:38:29</td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm text-white mb-1">
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-danger btn-sm">
                                    <i class="fa fa-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>Sepaso</td>
                            <td>-</td>
                            <td>sepaso</td>
                            <td>Puskesmas</td>
                            <td>2023-11-06 18:45:56</td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm text-white mb-1">
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-danger btn-sm">
                                    <i class="fa fa-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>Sangatta Utara</td>
                            <td>asdasd</td>
                            <td>sangattautara</td>
                            <td>Puskesmas</td>
                            <td>2024-12-20 20:47:39</td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm text-white mb-1">
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-danger btn-sm">
                                    <i class="fa fa-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>Sangatta Selatan</td>
                            <td>-</td>
                            <td>sangatta</td>
                            <td>Puskesmas</td>
                            <td>2023-10-19 11:51:24</td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm text-white mb-1">
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-danger btn-sm">
                                    <i class="fa fa-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>Admin</td>
                            <td>-</td>
                            <td>dalevadmin</td>
                            <td>Admin</td>
                            <td>2022-01-05 03:34:55</td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm text-white mb-1">
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-danger btn-sm">
                                    <i class="fa fa-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- FOOT TABLE --}}
            <div class="d-flex justify-content-between align-items-center mt-3">
                <small>Showing 1 to 5 of 5 entries</small>

                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled">
                            <a class="page-link">Previous</a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link">1</a>
                        </li>
                        <li class="page-item disabled">
                            <a class="page-link">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>

        </div>
    </div>

</div>
@endsection
