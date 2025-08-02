<div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h4 class="m-0 font-weight-bold text-primary">Nilai Qi</h4>
    </div>
    <div class="table-responsive px-3 pb-3 mt-3">
        <table class="table align-items-center table-hover table-bordered" id="alternatif" data-order="[]">
            <thead class="thead-light">
                <tr>
                    <th>Nama</th>
                    <th>Nilai Qi</th>
                    {{-- <th>Ranking</th> --}}
                </tr>
            </thead>
            <tbody>
                <!-- Alternatif -->
                @foreach ($qi as $item)
                    <tr>
                        <th>{{ $item['nama_alternatif'] }}</th>
                        <td>{{ $item['qi'] }}</td>
                        {{-- <td>
                            <!-- Tampilkan ranking berdasarkan Qi -->
                            @php
                                $ranking = $qi->sortBy('qi')->values()->search($item);
                                echo $ranking + 1; // Karena indexing dimulai dari 0, tambahkan 1 untuk ranking
                            @endphp
                        </td> --}}
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
