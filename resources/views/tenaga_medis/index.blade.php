@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h4 class="mb-3">Jumlah Tenaga Medis di Fasilitas Kesehatan</h4>

    <div class="d-flex gap-2 mb-3">
        <input type="file" class="form-control w-auto">
        <button class="btn btn-success">Upload</button>
        <a href="#" class="btn btn-warning text-white">Export</a>
            <a href="{{ route('tenaga_medis.create') }}" class="btn btn-primary text-white">Tambah Data</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center">
            <thead>
                <tr>
                    <th rowspan="2">No</th>
                    <th rowspan="2" class="text-start">Unit Kerja</th>

                    <th colspan="3">Dr. Spesialis</th>
                    <th colspan="3">Dokter</th>
                    <th colspan="3">Total</th>

                    <th colspan="3">Dokter Gigi</th>
                    <th colspan="3">Dokter Gigi Spesialis</th>
                    <th colspan="3">Total</th>
                </tr>
                <tr>
                    <th>L</th><th>P</th><th>L + P</th>
                    <th>L</th><th>P</th><th>L + P</th>
                    <th>L</th><th>P</th><th>L + P</th>

                    <th>L</th><th>P</th><th>L + P</th>
                    <th>L</th><th>P</th><th>L + P</th>
                    <th>L</th><th>P</th><th>L + P</th>
                </tr>
            </thead>

            <tbody>

                @php
                    $data = [
                        [2,'Sangatta Selatan',31,31,62,4,7,11,35,38,73,10,3,13,1,2,3,11,5,16],
                        [6,'Sepaso',1,1,2,0,0,0,1,2,0,0,0,0,0,0,0,0,0,0],
                        [7,'Tepian Baru',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [8,'Sangatta Utara',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [9,'Teluk Lingga',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [10,'Rantau Pulung',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [11,'Kaliorang',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [12,'Sangkulirang',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [13,'Sandaran',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [14,'Muara Wahau I',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [15,'Muara Wahau II',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [16,'Kongbeng',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [17,'Telen',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [18,'Muara Bengkal',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [19,'Muara Ancalong',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [20,'Busang',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [21,'Teluk Pandan',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [22,'Kaubun',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [23,'Karangan',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [24,'Long Mesangat',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                        [25,'Batu Ampar',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
                    ];
                @endphp

                @foreach($data as $row)
                <tr>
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

                    <td>{{ $row[11] }}</td>
                    <td>{{ $row[12] }}</td>
                    <td>{{ $row[13] }}</td>

                    <td>{{ $row[14] }}</td>
                    <td>{{ $row[15] }}</td>
                    <td>{{ $row[16] }}</td>

                    <td>{{ $row[17] }}</td>
                    <td>{{ $row[18] }}</td>
                    <td>{{ $row[19] }}</td>
                </tr>
                @endforeach

            </tbody>

        </table>
    </div>

</div>
@endsection
