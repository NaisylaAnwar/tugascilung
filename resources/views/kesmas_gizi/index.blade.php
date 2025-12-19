@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h4 class="mb-3">Tenaga Kesehatan Masyarakat, Lingkungan dan Gizi</h4>

    <div class="d-flex gap-2 mb-3">
        <input type="file" class="form-control w-auto">
        <button class="btn btn-success">Upload</button>
                <a href="{{ route('kesmas_gizi.create') }}" class="btn btn-success text-white">Tambah Data</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="text-center align-middle">
                <tr>
                    <th rowspan="2">No</th>
                    <th rowspan="2">Unit Kerja</th>
                    <th colspan="3">Tenaga Kesehatan Masyarakat</th>
                    <th colspan="3">Tenaga Kesehatan Lingkungan</th>
                    <th colspan="3">Tenaga Gizi</th>
                </tr>
                <tr>
                    <th>L</th><th>P</th><th>L + P</th>
                    <th>L</th><th>P</th><th>L + P</th>
                    <th>L</th><th>P</th><th>L + P</th>
                </tr>
            </thead>

            <tbody>
                <!-- DATA -->
                @php
                    $data = [
                        [2, 'Sangatta Selatan', 31,10,41, 7,7,14, 5,5,10],
                        [6, 'Sepaso', 0,0,0, 0,0,0, 0,0,0],
                        [7, 'Tepian Baru', 0,0,0, 0,0,0, 0,0,0],
                        [8, 'Sangatta Utara', 0,0,0, 0,0,0, 0,0,0],
                        [9, 'Teluk Lingga', 0,0,0, 0,0,0, 0,0,0],
                        [10, 'Rantau Pulung', 0,0,0, 0,0,0, 0,0,0],
                        [11, 'Kaliorang', 0,0,0, 0,0,0, 0,0,0],
                        [12, 'Sangkulirang', 0,0,0, 0,0,0, 0,0,0],
                        [13, 'Sandaran', 0,0,0, 0,0,0, 0,0,0],
                        [14, 'Muara Wahau I', 0,0,0, 0,0,0, 0,0,0],
                        [15, 'Muara Wahau II', 0,0,0, 0,0,0, 0,0,0],
                        [16, 'Kongbeng', 0,0,0, 0,0,0, 0,0,0],
                        [17, 'Telen', 0,0,0, 0,0,0, 0,0,0],
                        [18, 'Muara Bengkal', 0,0,0, 0,0,0, 0,0,0],
                        [19, 'Muara Ancalong', 0,0,0, 0,0,0, 0,0,0],
                        [20, 'Busang', 0,0,0, 0,0,0, 0,0,0],
                        [21, 'Teluk Pandan', 0,0,0, 0,0,0, 0,0,0],
                        [22, 'Kaubun', 0,0,0, 0,0,0, 0,0,0],
                        [23, 'Karangan', 0,0,0, 0,0,0, 0,0,0],
                        [24, 'Long Mesangat', 0,0,0, 0,0,0, 0,0,0],
                        [25, 'Batu Ampar', 0,0,0, 0,0,0, 0,0,0],
                    ];
                @endphp

                @foreach ($data as $row)
                <tr class="text-center">
                    <td>{{ $row[0] }}</td>
                    <td class="text-start">{{ $row[1] }}</td>

                    <td>{{ $row[2] }}</td>
                    <td>{{ $row[3] }}</td>
                    <td>{{ $row[4] }}</td>

                    <td>{{ $row[5] }}</td>
                    <td>{{ $row[6] }}</td>
                    <td>{{ $row[7] }}</td>

                    <td>{{ $row[8] }}</td>
                    <td>{{ $row[9] }}</td>
                    <td>{{ $row[10] }}</td>
                </tr>
                @endforeach

            </tbody>
        </table>
    </div>

</div>
@endsection
