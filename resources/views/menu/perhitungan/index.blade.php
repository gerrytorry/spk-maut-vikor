@extends('layouts.tabler')
@section('content')
    {{-- Header --}}
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <!-- Page pre-title -->
                    <h2 class="page-title">
                        Perhitungan
                    </h2>
                </div>
            </div>
        </div>
    </div>
    {{-- Header --}}
    <div class="page-body">
        <div class="container-xl">
            <div class="row mb-3">
                <div class="col-10">
                    <div class="form-group">
                        <select name="metode" id="metode" class="form-select">
                            <option value="">Pilih Metode Perhitungan</option>
                            <option value="maut">Metode MAUT</option>
                            <option value="vikor">Metode VIKOR</option>
                        </select>
                    </div>
                </div>
                <div class="col-2">
                    <div class="form-group">
                        <button type="button" id="cari" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-search"
                                width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"></path>
                                <path d="M21 21l-6 -6"></path>
                            </svg> Hitung
                        </button>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            {{-- Div untuk Perhitungan MAUT --}}
                            <div id="perhitungan-maut" style="display: none;">
                            <h1>Perhitungan MAUT</h1>
                                @include('menu.perhitungan.maut.kriteria')
                                @include('menu.perhitungan.maut.matrixKeputusan')
                                @include('menu.perhitungan.maut.normalisasiMatrix')
                                @include('menu.perhitungan.maut.nilaiAkhir')
                                @include('menu.perhitungan.maut.mseMaut')
                            </div>

                            {{-- Div untuk Perhitungan VIKOR --}}
                            <div id="perhitungan-vikor" style="display: none;">
                                <h1>Perhitungan Vikor</h1>
                                @include('menu.perhitungan.vikor.kriteria')
                                @include('menu.perhitungan.vikor.matrixKeputusan')
                                @include('menu.perhitungan.vikor.normalisasiMatrix')
                                @include('menu.perhitungan.vikor.mencariSdanR')
                                @include('menu.perhitungan.vikor.nilaiQi')
                                @include('menu.perhitungan.vikor.mseVikor')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- JavaScript --}}
    <script>
        document.getElementById('cari').addEventListener('click', function() {
            const metode = document.getElementById('metode').value;
            const mautDiv = document.getElementById('perhitungan-maut');
            const vikorDiv = document.getElementById('perhitungan-vikor');

            // Reset visibilitas
            mautDiv.style.display = 'none';
            vikorDiv.style.display = 'none';

            // Tampilkan berdasarkan metode yang dipilih
            if  (metode === 'maut') {
                mautDiv.style.display = 'block';
            } else if  (metode === 'vikor') {
                vikorDiv.style.display = 'block';
            } else {
                alert('Silakan pilih metode terlebih dahulu!');
            }
        });
    </script>
@endsection
