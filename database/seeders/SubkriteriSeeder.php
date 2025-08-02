<?php

namespace Database\Seeders;

use App\Models\SubKriteria;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SubkriteriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        foreach (['C1', 'C2', 'C3', 'C4', 'C5', 'C6', 'C7'] as $kode_kriteria) {
            SubKriteria::insert([
                [
                    'kode_kriteria' => $kode_kriteria,
                    'nama_sub' => 'Sangat Baik',
                    'bobot' => 100,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'kode_kriteria' => $kode_kriteria,
                    'nama_sub' => 'Baik',
                    'bobot' => 80,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'kode_kriteria' => $kode_kriteria,
                    'nama_sub' => 'Cukup',
                    'bobot' => 60,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'kode_kriteria' => $kode_kriteria,
                    'nama_sub' => 'Kurang',
                    'bobot' => 40,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
