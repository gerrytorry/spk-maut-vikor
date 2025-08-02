{{-- <div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h4 class="m-0 font-weight-bold text-primary">Perhitungan Normalisasi</h4>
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
                    <th>Total</th>
                    <th>Ranking</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($nilai as $value)
                    <tr>
                        <th>{{ $value['nama_alternatif'] }} (A{{ $i++ }})</th>
                        @foreach ($nilaiAkhir as $srItem)
                            @if ($srItem['nama_alternatif'] == $value['nama_alternatif'])
                                @foreach ($srItem['t_tiapkriteria'] as $kriteriaKontribusi)
                                    <td>{{ $kriteriaKontribusi['nilai'] ?? '-' }}</td>
                                @endforeach
                            @endif
                        @endforeach
                        @php
                            $srItem = $nilaiAkhir->firstWhere('nama_alternatif', $value['nama_alternatif']);
                        @endphp
                        <td>{{ $srItem['total'] ?? '-' }}</td>
                        <td></td>
                    </tr>
                @endforeach

            </tbody>

        </table>
    </div>
</div> --}}
<div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h4 class="m-0 font-weight-bold text-primary">Perkalian Normalisasi Matrix dengan Normalisasi Bobot</h4>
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
                    <th>Total</th>
                    {{-- <th>Ranking</th> --}}
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                    // Sort nilaiAkhir berdasarkan total secara descending untuk menentukan ranking
                    $rankedAlternatives = $nilaiAkhir->sortByDesc('total')->values();
                @endphp
                @foreach ($nilai as $value)
                    <tr>
                        <th>{{ $value['nama_alternatif'] }} (A{{ $i++ }})</th>
                        @foreach ($nilaiAkhir as $srItem)
                            @if ($srItem['nama_alternatif'] == $value['nama_alternatif'])
                                @foreach ($srItem['t_tiapkriteria'] as $kriteriaKontribusi)
                                    <td>{{ $kriteriaKontribusi['nilai'] ?? '-' }}</td>
                                @endforeach
                            @endif
                        @endforeach
                        @php
                            $srItem = $nilaiAkhir->firstWhere('nama_alternatif', $value['nama_alternatif']);
                            // Cari ranking berdasarkan urutan dalam $rankedAlternatives
                            $rank =
                                $rankedAlternatives->search(function ($item) use ($srItem) {
                                    return $item['nama_alternatif'] == $srItem['nama_alternatif'];
                                }) + 1;
                        @endphp
                        <td>{{ $srItem['total'] ?? '-' }}</td>
                        {{-- <td>{{ $rank }}</td> --}}
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
