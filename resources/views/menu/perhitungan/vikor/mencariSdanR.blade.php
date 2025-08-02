<div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h4 class="m-0 font-weight-bold text-primary">Mencari Nilai S dan R</h4>
    </div>
    <div class="table-responsive px-3 pb-3 mt-3">
        <table class="table align-items-center table-hover table-bordered" id="alternatif" data-order="[]">
            <thead class="thead-light">
                <tr>
                    <th>Alternatif</th>
                    @php
                        $i = 1;
                    @endphp
                    @foreach ($kriteria_ as $kriteria)
                        <th data-orderable="false">{{ $kriteria->nama }} (C{{ $i++ }})</th>
                    @endforeach
                    <th>Nilai S</th>
                    <th>Nilai R</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($nilai as $value)
                    <tr>
                        <th>{{ $value['nama_alternatif'] }} (A{{ $i++ }})</th>
                        @foreach ($sr as $srItem)
                            @if ($srItem['nama_alternatif'] == $value['nama_alternatif'])
                                @foreach ($srItem['s_tiapkriteria'] as $kriteriaKontribusi)
                                    <td>{{ $kriteriaKontribusi['nilai'] ?? '-' }}</td>
                                @endforeach
                            @endif
                        @endforeach
                        @php
                            $srItem = $sr->firstWhere('nama_alternatif', $value['nama_alternatif']);
                        @endphp
                        <td>{{ $srItem['nilai_s'] ?? '-' }}</td>
                        <td>{{ $srItem['nilai_r'] ?? '-' }}</td>
                    </tr>
                @endforeach

                {{-- <tr class="min-row">
                    <th>Min</th>
                    <td>

                    </td>

                </tr>


                <tr class="max-row">
                    <th>Max</th>
                    <td>
                        b
                    </td>
                </tr> --}}
            </tbody>

        </table>
    </div>
</div>
