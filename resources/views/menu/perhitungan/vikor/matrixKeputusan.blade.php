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
        <h4 class="m-0 font-weight-bold text-primary">Matrix Keputusan</h4>
    </div>
    <div class="table-responsive px-3 pb-3 mt-3">
        <table class="table align-items-center table-hover table-bordered" id="alternatif" data-order="[]">
            <thead class="thead-light">
                <tr>
                    <th>Nama</th>
                    @foreach ($kriteria_ as $kriteriaItem)
                        <th data-orderable="false">{{ $kriteriaItem->nama_kriteria }}
                            ({{ $kriteriaItem->kode_kriteria }})
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <!-- Alternatif -->
                @foreach ($nilai as $value)
                    <tr>
                        <th>{{ $value['nama_alternatif'] }}</th>
                        @foreach ($value['bobot_parameter'] as $item)
                            <td>{{ $item }}</td>
                        @endforeach
                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>
</div>
