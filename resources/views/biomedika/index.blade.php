@extends('layouts.app')

@section('content')
    <!-- Content -->
    <div class="flex-grow-1 p-4">
        <h3 class="fw-bold">Tenaga Biomedika, keterapian fisik dan keteknisan medik</h3>

        <div class="card mt-3 p-3">
            <div class="d-flex gap-2 mb-3">
                <input type="file" class="form-control" style="max-width: 300px;">
                <button class="btn btn-success">Upload</button>
                <a href="#" class="btn btn-primary">Export</a>
                 <a href="{{ route('biomedika.create') }}" class="btn btn-warning text-white">Tambah Data</a>            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Unit Kerja</th>
                            <th colspan="3" class="text-center">Ahli Teknologi Lab Medik</th>
                            <th colspan="3" class="text-center">Teknik Biomedika Lainnya</th>
                            <th colspan="3" class="text-center">Keterapian Fisik</th>
                            <th colspan="3" class="text-center">Keteknisan Medik</th>
                        </tr>
                        <tr class="table-light text-center">
                            <tr>
                                <th></th><th></th>
                                <th>L</th><th>P</th><th>L + P</th>
                                <th>L</th><th>P</th><th>L + P</th>
                                <th>L</th><th>P</th><th>L + P</th>
                                <th>L</th><th>P</th><th>L + P</th>
                            </tr>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>2</td>
                            <td>Sangatta Selatan</td>
                            <td>4</td><td>3</td><td>7</td>
                            <td>41</td><td>5</td><td>46</td>
                            <td>8</td><td>8</td><td>16</td>
                            <td>9</td><td>9</td><td>18</td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td>Sepaso</td>
                            <td>0</td><td>0</td><td>0</td>
                            <td>5</td><td>0</td><td>5</td>
                            <td>0</td><td>0</td><td>0</td>
                            <td>0</td><td>0</td><td>0</td>
                        </tr>
                        <tr>
                            <td>7</td>
                            <td>Tepian Baru</td>
                            <td>0</td><td>0</td><td>0</td>
                            <td>0</td><td>0</td><td>0</td>
                            <td>0</td><td>0</td><td>0</td>
                            <td>0</td><td>0</td><td>0</td>
                        </tr>
                                            <tr>
                            <td>12</td><td>Sangkulirang</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td>
                        </tr>
                        <tr>
                            <td>13</td><td>Sandaran</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td>
                        </tr>
                        <tr>
                            <td>14</td><td>Muara Wahau I</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td>
                        </tr>
                        <tr>
                            <td>15</td><td>Muara Wahau II</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td>
                        </tr>
                        <tr>
                            <td>16</td><td>Kongbeng</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td>
                        </tr>
                        <tr>
                            <td>17</td><td>Telen</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td>
                        </tr>
                        <tr>
                            <td>18</td><td>Muara Bengkal</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td>
                        </tr>
                        <tr>
                            <td>19</td><td>Muara Ancalong</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td>
                        </tr>
                        <tr>
                            <td>20</td><td>Busang</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td>
                        </tr>
                        <tr>
                            <td>21</td><td>Teluk Pandan</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td>
                        </tr>
                        <tr>
                            <td>22</td><td>Kaubun</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td>
                        </tr>
                        <tr>
                            <td>23</td><td>Karangan</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td>
                        </tr>
                        <tr>
                            <td>24</td><td>Long Mesangat</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td>
                        </tr>
                        <tr>
                            <td>25</td><td>Batu Ampar</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection