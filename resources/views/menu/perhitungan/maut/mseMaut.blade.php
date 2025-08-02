<!-- CSS untuk tampilan yang lebih keren -->
<style>
    .table th,
    .table td {
        text-align: center;
        vertical-align: middle;
        font-size: 14px;
    }

    /* Tampilan untuk row Min */
    .min-row {
        background-color: #dadada;
        /* Warna latar belakang kuning */
        font-weight: bold;


    }

    .min-value {
        color: white;
        font-size: 16px;
    }

    .max-row {
        background-color: #dadada;
        font-weight: bold;

    }

    /* Tampilan untuk cell Max */
    .max-value {
        color: white;
        font-size: 16px;
    }
</style>
<div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h4 class="m-0 font-weight-bold text-primary">MSE Maut</h4>
    </div>
    <table class="table align-items-center table-hover table-bordered">
        <thead class="thead-light">
            <tr>
                <th>Nama Alternatif</th>
                <th>Nilai Akhir</th>
                <th>Nilai MSE</th>
                <th>Ranking</th>
            </tr>
        </thead>
        <tbody>
            @php
                // Urutkan nilaiAkhir berdasarkan total secara descending untuk menentukan ranking
                $rankedAlternatives = $nilaiAkhir->sortByDesc('total')->values();
                $count = 0;
                $total_mse_maut = 0;
            @endphp
            @foreach ($rankedAlternatives as $index => $item)
                <tr>
                    <th>{{ $item['nama_alternatif'] }}</th>
                    <td>{{ $item['total'] }}</td>
                    @foreach ($alternatif as $al)
                        @if ($item['nama_alternatif'] == $al->nama_alternatif)
                            @foreach ($mse as $MSE)
                                @if ($MSE->alternatif == $al->id)
                                    @php
                                    $nilai_maut = $item['total'] / 1000; // Ubah 1000 sesuai skalamu
                                    $nilai_vikor = $MSE->total / 1000;
                                    $selisih_kuadrat = pow($nilai_vikor - $nilai_maut, 2);
                                    $total_mse_maut += $selisih_kuadrat;
                                    @endphp
                                    <td>{{ round($selisih_kuadrat, 6) }}</td>


                                @endif
                            @endforeach
                        @endif
                    @endforeach
                    <td>{{ $index + 1 }}</td>
                    <!-- Ranking berdasarkan urutan setelah sorting -->
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <th colspan="3">Total MSE MAUT</th>
            <th colspan="3">{{ round($total_mse_maut / $jml_alt, 6) }}</th>
        </tfoot>
    </table>
</div>
