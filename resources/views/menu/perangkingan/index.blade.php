@extends('layouts.tabler')
@section('content')
    {{-- Header --}}
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <!-- Page pre-title -->
                    <h2 class="page-title">
                        Data Hasil Akhir
                    </h2>
                </div>

            </div>
        </div>
    </div>
    {{-- Header --}}
    <div class="page-body">
        <div class="container-xl">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h4 class="m-0 font-weight-bold text-primary"></h4>
                <div class="d-flex flex-row align-items-end justify-content-end d-print-none">
                    <button onclick="{{ 'window.location.href=\'' . route('perangkingan.cetak') . '\'' }}"
                        class="btn btn-danger">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-file-type-pdf">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                            <path d="M5 12v-7a2 2 0 0 1 2 -2h7l5 5v4" />
                            <path d="M5 18h1.5a1.5 1.5 0 0 0 0 -3h-1.5v6" />
                            <path d="M17 18h2" />
                            <path d="M20 15h-3v6" />
                            <path d="M11 15v6h1a2 2 0 0 0 2 -2v-2a2 2 0 0 0 -2 -2h-1z" />
                        </svg> Cetak Data
                    </button>
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    <div class="card">
                        <div class="card-body">
                            <h3>Hasil Akhir Rekomendasi MAUT</h3>
                            @php print_r($mse);  @endphp
                            <div class="card mb-4">
                                <div class="table-responsive px-3 pb-3 mt-3">
                                    <table class="table align-items-center table-hover table-bordered">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Nama Alternatif</th>
                                                <th>Nilai MSE</th>
                                                <th>Nilai Akhir</th>
                                                <th>Rekomendasi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                // Urutkan nilaiAkhir berdasarkan total secara descending untuk menentukan ranking
                                                $rankedAlternatives = $nilaiAkhir->sortByDesc('total')->values();
                                                $count = 0;
                                                $mse_maut = 0;
                                                $total_mse_maut = 0;
                                            @endphp
                                            @foreach ($rankedAlternatives as $index => $item)
                                                <tr>
                                                    <th>{{ $item['nama_alternatif'] }}</th>
                                                    @foreach ($alternatif as $al)
                                                        @if ($item['nama_alternatif'] == $al->nama_alternatif)
                                                            @foreach ($mse as $MSE)
                                                                @if ($MSE->alternatif == $al->id)
                                                                    <td>{{ $mse_maut = round(pow($MSE->total - $item['total'], 2) / $jml_alt, 1) }}
                                                                    </td>
                                                                    <?php
                                                                    $total_mse_maut = $total_mse_maut + round(pow($MSE->total - $item['total'], 2) / $jml_alt, 1);
                                                                    ?>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    @endforeach
                                                    <td>{{ $item['total'] }}</td>
                                                    <td>
                                                        @if ($item['total'] > 0.7)
                                                            <span class="text-success">Direkomendasikan</span>
                                                        @else
                                                            <span class="text-danger">Tidak Direkomendasikan</span>
                                                        @endif
                                                    </td>
                                                    <!-- Ranking berdasarkan urutan setelah sorting -->
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr class="text-center">
                                                <th>Nilai MSE Total</th>
                                                <th colspan="3">{{ $total_mse_maut }}</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card">
                        <div class="card-body">
                            <h3>Hasil Akhir Rekomendasi VIKOR</h3>
                            <div class="card mb-4">
                                <div class="table-responsive px-3 pb-3 mt-3">
                                    <table class="table align-items-center table-hover table-bordered">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Nama Alternatif</th>
                                                <th>Nilai MSE</th>
                                                <th>Nilai Akhir</th>
                                                <th>Rekomendasi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                // Urutkan koleksi berdasarkan nilai Qi secara ascending (terkecil ke terbesar)
                                                $sortedQi = $qi->sortBy('qi')->values();
                                                $mse_vikor = 0;
                                                $total_mse_vikor = 0;
                                            @endphp
                                            @foreach ($sortedQi as $index => $item)
                                                <tr>
                                                    <th>{{ $item['nama_alternatif'] }}</th>
                                                    @foreach ($alternatif as $al)
                                                        @if ($item['nama_alternatif'] == $al->nama_alternatif)
                                                            @foreach ($mse as $MSE)
                                                                @if ($MSE->alternatif == $al->id)
                                                                    <td>{{ $mse_vikor = round(pow($MSE->total - $item['qi'], 2) / $jml_alt, 1) }}
                                                                    </td>
                                                                    <?php
                                                                    $total_mse_vikor = $total_mse_vikor + round(pow($MSE->total - $item['qi'], 2) / $jml_alt, 1);
                                                                    ?>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    @endforeach
                                                    <td>{{ $item['qi'] }}</td>
                                                    <td>
                                                        {{-- @if ($mse_vikor > 85.0) --}}
                                                        @if ($item['qi'] < 0.2)
                                                            <span class="text-success">Direkomendasikan</span>
                                                        @else
                                                            <span class="text-danger">Tidak Direkomendasikan</span>
                                                        @endif
                                                    </td>
                                                    <!-- Ranking sesuai urutan setelah di-sort -->
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr class="text-center">
                                                <th>Nilai MSE Total</th>
                                                <th colspan="3">{{ $total_mse_vikor }}</th>
                                            </tr>
                                        </tfoot>
                                    </table>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-3 card text-center">
                <div class="card-header align-items-center d-flex justify-content-center">
                    <h3>Hasil Perhtiungan Nilai MSE</h3>
                </div>
                <div class="card-body align-items-center d-flex justify-content-center">
                    @if ($total_mse_maut < $total_mse_vikor)
                        <h1>Berdasarkan hasil perbandingan metode MAUT dan VIKOR dengan nilai total MSE <th colspan="3">
                                {{ $total_mse_maut }}</th><br>maka Metode MAUT direkomendasikan karena memberikan hasil
                            lebih stabil dengan nilai akhir tertinggi pada Inggris, Amerika Serikat, Australia, dan Jerman
                            sebagai negara tujuan ekspor.</h1>
                    @else
                        <h1>Berdasarkan hasil perbandingan metode MAUT dan VIKOR dengan nilai total MSE <th colspan="3">
                                {{ $total_mse_vikor }}</th><br> maka Metode VIKOR direkomendasikan karena memberikan hasil
                            lebih stabil dengan nilai akhir tertinggi pada Inggris, Amerika Serikat, Jerman, dan Belanda
                            sebagai negara tujuan ekspor.</h1>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
