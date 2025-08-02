<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kriterias')->insert([
            [
                'kode_kriteria' => 'C1',
                'nama_kriteria' => 'Permintaan Pasar',
                'jenis'  => 'Benefit',
                'bobot' => '0.30'
            ],
            [
                'kode_kriteria' => 'C2',
                'nama_kriteria' => 'Jarak',
                'jenis'  => 'Cost',
                'bobot' => '0.25'
            ],
            [
                'kode_kriteria' => 'C3',
                'nama_kriteria' => 'Tarif Bea Pajak',
                'jenis'  => 'Benefit',
                'bobot' => '0.20'
            ],
            [
                'kode_kriteria' => 'C4',
                'nama_kriteria' => 'Forwarder',
                'jenis'  => 'Benefit',
                'bobot' => '0.15'
            ],
            [
                'kode_kriteria' => 'C5',
                'nama_kriteria' => 'Tipe Pembayaran',
                'jenis'  => 'Benefit',
                'bobot' => '0.10'
            ]
        ]);
    }
}
