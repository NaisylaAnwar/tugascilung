@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">

    <h3 class="mt-4">Tenaga Penunjang dan Pendukung</h3>

    <div class="card shadow-sm mt-3">
        <div class="card-body">

            <div class="d-flex gap-2 mb-3">
                <input type="file" class="form-control w-auto">
                <button class="btn btn-success">Upload</button>
                <button class="btn btn-warning">Report</button>
                <a href="{{ route('penunjang.create') }}" class="btn btn-secondary text-white">Tambah Data</a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">Unit Kerja</th>

                            <th colspan="3" class="text-center">Pejabat Struktural</th>
                            <th colspan="3" class="text-center">Tenaga Pendidik</th>
                            <th colspan="3" class="text-center">Tenaga Pendukung Manajemen</th>
                            <th colspan="3" class="text-center">Total</th>
                        </tr>

                        <tr>
                            <th>L</th><th>P</th><th>L + P</th>
                            <th>L</th><th>P</th><th>L + P</th>
                            <th>L</th><th>P</th><th>L + P</th>
                            <th>L</th><th>P</th><th>L + P</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr><td>12</td><td>Sangkulirang</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td></tr>
                        <tr><td>13</td><td>Sandaran</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td></tr>
                        <tr><td>14</td><td>Muara Wahau I</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td></tr>
                        <tr><td>15</td><td>Muara Wahau II</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td></tr>
                        <tr><td>16</td><td>Kongbeng</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td></tr>
                        <tr><td>17</td><td>Telen</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td></tr>
                        <tr><td>18</td><td>Muara Bengkal</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td></tr>
                        <tr><td>19</td><td>Muara Ancalong</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td></tr>
                        <tr><td>20</td><td>Busang</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td></tr>
                        <tr><td>21</td><td>Teluk Pandan</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td></tr>
                        <tr><td>22</td><td>Kaubun</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td></tr>
                        <tr><td>23</td><td>Karangan</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td></tr>
                        <tr><td>24</td><td>Long Mesangat</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td></tr>
                        <tr><td>25</td><td>Batu Ampar</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td></tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>
@endsection
