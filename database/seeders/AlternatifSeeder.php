<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AlternatifSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('alternatifs')->insert([
            [
                'kode_alternatif' => 'A1',
                'nama_alternatif' => 'Amerika Serikat'
            ],
            [
                'kode_alternatif' => 'A2',
                'nama_alternatif' => 'Prancis'
            ],
            [
                'kode_alternatif' => 'A3',
                'nama_alternatif' => 'Jerman'
            ],
            [
                'kode_alternatif' => 'A4',
                'nama_alternatif' => 'Korea Selatan'
            ],
            [
                'kode_alternatif' => 'A5',
                'nama_alternatif' => 'Jepang'
            ],
            [
                'kode_alternatif' => 'A6',
                'nama_alternatif' => 'Australia'
            ],
            [
                'kode_alternatif' => 'A7',
                'nama_alternatif' => 'Belanda'
            ],
            [
                'kode_alternatif' => 'A8',
                'nama_alternatif' => 'Spanyol'
            ],
            [
                'kode_alternatif' => 'A9',
                'nama_alternatif' => 'Inggris'
            ],
            [
                'kode_alternatif' => 'A10',
                'nama_alternatif' => 'Malaysia'
            ],

        ]);
    }
}
