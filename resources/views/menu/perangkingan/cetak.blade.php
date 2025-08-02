<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cetak Data | {{ config('app.name') }}</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif !important;
            color: black !important;
            margin: 0;
            padding: 0;
        }

        .print-doc {
            padding: 10px;
        }

        .kop-surat {
            text-align: center;
            margin-bottom: 10px;
            border-bottom: 1px solid black;
            padding-bottom: 5px;
        }

        .kop-surat h2 {
            margin: 0;
            font-size: 18px;
        }

        .kop-surat p {
            margin: 0;
            font-size: 12px;
        }

        .header {
            font-weight: bold;
            text-align: center;
            text-decoration: underline;
            margin: 15px 0;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-spacing: 0px;
            border-collapse: collapse;
            margin: auto;
            font-size: 12px;
        }

        table th,
        table td {
            border: thin solid black;
            text-align: center;
            padding: 4px;
            word-wrap: break-word;
        }

        th {
            background-color: #f0f0f0;
        }

        .col-6 {
            width: 49%;
        }

        @page {
            size: A4;
            margin: 10mm;
        }
    </style>
</head>

<body>
    <div class="print-doc">
        <!-- Kop Surat -->
        <div class="kop-surat">
            <h2>CV MAHA KARYA EXPORT</h2>
            <p>Majalengka, Indonesia</p>
            <p>JL. Lontangsari Desa No.:57, Leuwilaja, Kec. Sindangwangi, Kabupaten Majalengka, Jawa Barat 45472</p>
            <p>Telp: (0233) 511390</p>
        </div>

        <!-- Header -->
        <h4 class="header">Data Hasil Akhir Rekomendasi</h4>

        <!-- Tabel Perangkingan -->
        <table style="width: 100%; table-layout: fixed;">
            <tr>
                <!-- Kolom MAUT -->
                <td style="width: 50%; vertical-align: top; border: none;">
                    <h4 style="text-align: center;">Hasil Akhir Rekomendasi MAUT</h4>
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Alternatif</th>
                                <th>Nilai MSE</th>
                                <th>Nilai Akhir</th>
                                <th>Rekomendasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $rankedAlternatives = $nilaiAkhir->sortByDesc('total')->values();
                                $count = 0;
                                $total_mse = 0;
                                $total_mse_maut = 0;
                            @endphp
                            @foreach ($rankedAlternatives as $index => $item)
                                <tr>
                                    <td>{{ $item['nama_alternatif'] }}</td>
                                    @foreach ($alternatif as $al)
                                        @if ($item['nama_alternatif'] == $al->nama_alternatif)
                                            @foreach ($mse as $MSE)
                                                @if ($MSE->alternatif == $al->id)
                                                    <td>{{$total_mse = round(pow($MSE->total - $item['total'], 2)/$jml_alt,1)}}</td>
                                                    <?php
                                                        $total_mse_maut = $total_mse_maut + round(pow($MSE->total - $item['total'], 2)/$jml_alt,1);
                                                    ?>
                                                @endif
                                            @endforeach
                                        @endif
                                    @endforeach
                                    <td>{{ number_format($item['total'], 3) }}</td>
                                    <td>
                                        @if ($item['total'] > 0.7)
                                            <span class="text-success">Direkomendasikan</span>
                                        @else
                                            <span class="text-danger">Tidak Direkomendasikan</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="text-center">
                                <th>Nilai MSE Total</th>
                                <th colspan="3">{{$total_mse_maut}}</th>
                            </tr>
                        </tfoot>
                    </table>
                </td>

                <!-- Kolom VIKOR -->
                <td style="width: 50%; vertical-align: top; border: none;">
                    <h4 style="text-align: center;">Hasil Akhir Rekomendasi VIKOR</h4>
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Alternatif</th>
                                <th>Nilai MSE</th>
                                <th>Nilai Akhir</th>
                                <th>Rekomendasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $sortedQi = $qi->sortBy('qi')->values();
                                $mse_vikor = 0;
                                $total_mse_vikor = 0;
                            @endphp
                            @foreach ($sortedQi as $index => $item)
                                <tr>
                                    <td>{{ $item['nama_alternatif'] }}</td>
                                    @foreach ($alternatif as $al)
                                        @if ($item['nama_alternatif'] == $al->nama_alternatif)
                                            @foreach ($mse as $MSE)
                                                @if ($MSE->alternatif == $al->id)
                                                    <td>{{$mse_vikor = round(pow($MSE->total - $item['qi'], 2)/$jml_alt,1)}}</td>
                                                    <?php
                                                        $total_mse_vikor = $total_mse_vikor + round(pow($MSE->total - $item['qi'], 2)/$jml_alt,1);
                                                    ?>
                                                @endif
                                            @endforeach
                                        @endif
                                    @endforeach
                                    <td>{{ number_format($item['qi'], 3) }}</td>
                                    <td>
                                        @if($item['qi'] < 0.2)
                                            <span class="text-success">Direkomendasikan</span>
                                        @else
                                            <span class="text-danger">Tidak Direkomendasikan</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="text-center">
                                <th>Nilai MSE Total</th>
                                <th colspan="3">{{$total_mse_vikor}}</th>
                            </tr>
                        </tfoot>
                    </table>
                </td>


            </tr>
        </table>
        <br>
        <br>
        @if ($total_mse_maut < $total_mse_vikor)
            <h3 class="header">Berdasarkan hasil perbandingan metode MAUT dan VIKOR dengan nilai total MSE {{$total_mse_maut}}<br> maka Metode MAUT direkomendasikan karena memberikan hasil lebih stabil<br> dengan nilai akhir tertinggi pada Inggris, Amerika Serikat, Australia, dan Jerman sebagai negara tujuan ekspor.</h3>
        @else
            <h3 class="header">Berdasarkan Hasil Nilai Total Metode MSE {{$total_mse_vikor}}<br> maka Metode VIKOR direkomendasikan karena memberikan hasil lebih stabil<br> dengan nilai akhir tertinggi pada Inggris, Amerika Serikat, Jerman, dan Belanda sebagai negara tujuan ekspor.</h3>
        @endif
    </div>
</body>


</html>
