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
        <h4 class="m-0 font-weight-bold text-primary">MSE Vikor</h4>
    </div>
    <table class="table align-items-center table-hover table-bordered">
        <thead class="thead-light">
            <tr>
                <th>Nama Alternatif</th>
                <th>Nilai MSE</th>
                <th>Nilai Akhir</th>
                <th>Ranking</th>
            </tr>
        </thead>
       <tbody>
    @php
        $total_mse_vikor = 0;
    @endphp
    @foreach ($qi as $index => $item)
        <tr>
            <th>{{ $item['nama_alternatif'] }}</th>

            @php
                // Cari nilai MAUT dengan nama yang sama
                $mautItem = $nilaiAkhir->firstWhere('nama_alternatif', $item['nama_alternatif']);
                $nilai_maut = $mautItem ? $mautItem['total'] / 1000 : 0;  // Penyesuaian skala (jika diperlukan)
                $nilai_vikor = $item['qi'];
                $selisih_kuadrat = pow($nilai_maut - $nilai_vikor, 2);
                $total_mse_vikor += $selisih_kuadrat;
            @endphp

            <td>{{ number_format($selisih_kuadrat, 6, '.', ',') }}</td>
            <td>{{ $item['qi'] }}</td>
            <td>{{ $index + 1 }}</td>


        </tr>
    @endforeach
</tbody>
<tfoot>
    <tr>
        <th colspan="3">Total MSE Vikor</th>
        <th>{{ number_format($total_mse_vikor / $jml_alt, 6, '.', ',') }}</th>
    </tr>
</tfoot>

    </table>
</div>
