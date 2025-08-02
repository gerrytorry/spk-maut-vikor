<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\Penilaian;
use App\Models\SubKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spipu\Html2Pdf\Html2Pdf;

class PerhitunganController extends Controller
{
    private function data()
    {
        $result = Penilaian::select(
            "kriterias.kode_kriteria as kode_kriteria",
            "kriterias.nama_kriteria as nama_kriteria",
            "alternatifs.nama_alternatif as nama_alternatif",
            "sub_kriterias.bobot as bobot_parameter",
            "penilaians.nilai as nilai_parameter"
        )
            ->join("kriterias", "kriterias.kode_kriteria", "=", "penilaians.kode_kriteria")
            ->join("sub_kriterias", "sub_kriterias.id", "=", "penilaians.sub_kriteria_id")
            ->join("alternatifs", "alternatifs.id", "=", "penilaians.alternatif_id")
            ->get();

        $kriteria_ = Kriteria::select('kode_kriteria', 'nama_kriteria', 'bobot')->get();
        $kriteria_->map(function ($item) use ($kriteria_) {
            $item['normalisasi'] = ($item['bobot'] / $kriteria_->pluck('bobot')->sum());
            return $item;
        });

        $nilai = collect();
        foreach ($result->groupBy('nama_alternatif') as $keys => $value) {
            $total = collect();
            $bobot = collect();
            foreach ($value as $item) {
                $bobot->push($item->bobot_parameter);
                $total->push($item->bobot_parameter * $kriteria_->firstWhere('kode_kriteria', $item->kode_kriteria)->normalisasi);
            }
            $nilai->push(collect([
                'nama_alternatif' => $keys,
                'bobot_parameter' => $bobot,
                'nilai_parameter' => $total,
                'total' => $total->sum(),
            ]));
        }
        return collect(['kriteria' => $kriteria_, 'nilai' => $nilai]);
    }
    private function dataAsli()
    {
        // ambil semua nilai dari tabel nilai
        $dataAsli = Penilaian::get();
        return $dataAsli;
    }


    private function parameter()
    {
        $nilaiParameter = Penilaian::select(
            "kriterias.kode_kriteria as kode_kriteria",
            "kriterias.nama_kriteria as nama_kriteria",
            "kriterias.jenis as tipe_kriteria",
            "alternatifs.nama_alternatif as nama_alternatif",
            "sub_kriterias.bobot as bobot_parameter",
        )
            ->join("kriterias", "kriterias.kode_kriteria", "=", "penilaians.kode_kriteria")
            ->join("sub_kriterias", "sub_kriterias.id", "=", "penilaians.sub_kriteria_id")
            ->join("alternatifs", "alternatifs.id", "=", "penilaians.alternatif_id")
            ->get();

        return $nilaiParameter;
    }

    private function normalisasi()
    {
        $kriteria_ = Kriteria::select('kode_kriteria', 'nama_kriteria', 'bobot')->get();
        $kriteria_->map(function ($item) use ($kriteria_) {
            $item['normalisasi'] = ($item['bobot'] / $kriteria_->pluck('bobot')->sum());
            return $item;
        });
    }

    // normalisasi matrix VIKOR
    private function utility()
    {
        $utility = collect([]);
        $nilaiParameter = $this->parameter();

        $nilaiMax = [];
        $nilaiMin = [];

        $nilaiParameter->groupBy('nama_kriteria')->each(function ($item, $key) use (&$nilaiMax, &$nilaiMin) {
            $nilaiMax[$key] = $item->pluck('bobot_parameter')->max();
            $nilaiMin[$key] = $item->pluck('bobot_parameter')->min();
        });

        foreach ($nilaiParameter as $parameter) {
            $max = $nilaiMax[$parameter->nama_kriteria];
            $min = $nilaiMin[$parameter->nama_kriteria];
            $denominator = ($max - $min);

            if ($denominator == 0) {
                $nilaiUtility = 0;
            } else {

                $nilaiUtility = round(($max - $parameter->bobot_parameter) / $denominator, 3);
            }

            $utility->push(collect([
                'nama_alternatif' => $parameter->nama_alternatif,
                'nama_kriteria' => $parameter->nama_kriteria,
                'nilai_utility' => $nilaiUtility,
                'max' => $max,
                'min' => $min,
                'bobot_parameter' => $parameter->bobot_parameter,
            ]));
        }

        return $utility;
    }

    // Hitung Nilai SR VIKOR
    private function hitungSR($utility, $kriteria)
    {
        $alternatifGrouped = $utility->groupBy('nama_alternatif');
        $result = collect();

        foreach ($alternatifGrouped as $namaAlternatif => $values) {
            $s = 0;
            $r = 0;
            $sTiapKriteria = []; // Menyimpan kontribusi untuk tiap kriteria

            foreach ($values as $value) {
                // Cari bobot dari kriteria
                $bobot = $kriteria->firstWhere('nama_kriteria', $value['nama_kriteria'])->normalisasi;

                // Hitung kontribusi nilai untuk tiap kriteria (utility * normalisasi bobot)
                $kontribusi = $value['nilai_utility'] * $bobot;

                // Tambahkan kontribusi ke S
                $s += $kontribusi;

                // Tentukan nilai maksimum untuk R
                $r = max($r, $kontribusi);

                // Simpan kontribusi untuk tiap kriteria
                $sTiapKriteria[] = [
                    'kriteria' => $value['nama_kriteria'],
                    'nilai' => round($kontribusi, 3),
                ];
            }

            // Simpan hasil S dan R untuk alternatif ini
            $result->push([
                'nama_alternatif' => $namaAlternatif,
                's_tiapkriteria' => $sTiapKriteria, // Menyimpan kontribusi tiap kriteria
                'nilai_s' => round($s, 3),
                'nilai_r' => round($r, 3),
            ]);
            // dd($result);
        }

        return $result;
    }

    // Hitung Nilai Qi VIKOR
    private function hitungQi($sr)
    {
        $v = 0.7; // Bobot preferensi (Anda bisa sesuaikan nilainya)

        // Cari nilai S* (min), S_max, R* (min), R_max
        $minS = $sr->min('nilai_s');
        $maxS = $sr->max('nilai_s');
        $minR = $sr->min('nilai_r');
        $maxR = $sr->max('nilai_r');

        // Hitung Qi untuk setiap alternatif
        $qiResults = collect();

        foreach ($sr as $srItem) {
            $si = $srItem['nilai_s'];
            $ri = $srItem['nilai_r'];

            // Hitung Qi berdasarkan rumus VIKOR
            $qi = $v * (($si - $minS) / ($maxS - $minS)) + (1 - $v) * (($ri - $minR) / ($maxR - $minR));

            $qiResults->push([
                'nama_alternatif' => $srItem['nama_alternatif'],
                'qi' => round($qi, 3),
            ]);
        }

        return $qiResults;
    }

    // normalisasi matrix MAUT
    private function maut()
    {
        $maut = collect([]);
        $nilaiParameter = $this->parameter();

        $nilaiMax = [];
        $nilaiMin = [];

        $nilaiParameter->groupBy('nama_kriteria')->each(function ($item, $key) use (&$nilaiMax, &$nilaiMin) {
            $nilaiMax[$key] = $item->pluck('bobot_parameter')->max();
            $nilaiMin[$key] = $item->pluck('bobot_parameter')->min();
        });

        foreach ($nilaiParameter as $parameter) {
            $max = $nilaiMax[$parameter->nama_kriteria];
            $min = $nilaiMin[$parameter->nama_kriteria];
            $denominator = ($max - $min);

            if ($denominator == 0) {
                $nilaiUtility = 0;
            } else {
                $nilaiUtility = round(($parameter->bobot_parameter - $min) / $denominator, 3);
            }

            $maut->push(collect([
                'nama_alternatif' => $parameter->nama_alternatif,
                'nama_kriteria' => $parameter->nama_kriteria,
                'nilai_utility' => $nilaiUtility,
                'max' => $max,
                'min' => $min,
                'bobot_parameter' => $parameter->bobot_parameter,
            ]));
        }

        return $maut;
    }

    // Nilai Akhir MAUT
    private function hitungakhirMaut($maut, $kriteria)
    {
        $alternatifGrouped = $maut->groupBy('nama_alternatif');
        $result = collect();

        foreach ($alternatifGrouped as $namaAlternatif => $values) {
            $t = 0;

            $tiapKriteria = []; // Menyimpan kontribusi untuk tiap kriteria

            foreach ($values as $value) {
                // Cari bobot dari kriteria
                $bobot = $kriteria->firstWhere('nama_kriteria', $value['nama_kriteria'])->normalisasi;

                // Hitung kontribusi nilai untuk tiap kriteria (utility * normalisasi bobot)
                $kontribusi = $value['nilai_utility'] * $bobot;

                // Tambahkan kontribusi ke S
                $t += $kontribusi;

                // Simpan kontribusi untuk tiap kriteria
                $tiapKriteria[] = [
                    'kriteria' => $value['nama_kriteria'],
                    'nilai' => round($kontribusi, 3),
                ];
            }

            $result->push([
                'nama_alternatif' => $namaAlternatif,
                't_tiapkriteria' => $tiapKriteria,
                'total' => round($t, 3),

            ]);
            // dd($result);
        }

        return $result;
    }

    public function index()
    {
        $data = $this->data();
        $utility = $this->utility();
        $maut = $this->maut();
        $sr = $this->hitungSR($utility, $data['kriteria']);
        $qi = $this->hitungQi($sr); // Menambahkan perhitungan Qi
        $normalisasi = $this->normalisasi();
        $nilaiAkhir = $this->hitungakhirMaut($maut, $data['kriteria']);

        $alternatif = DB::select('SELECT id, nama_alternatif FROM `alternatifs` WHERE 1');
        $mse = DB::select('SELECT alternatif_id as alternatif, SUM(nilai) as total FROM penilaians GROUP BY alternatif_id');
        $jml_alt = DB::select('SELECT count(DISTINCT(alternatif_id)) as jml_alt FROM penilaians');
        foreach($jml_alt as $jml){
            $jml_alternatif = $jml->jml_alt;
        }

        foreach ($data as $value) {
            if (count($value) == 0) {
                return redirect()->back()->with('status', 'warning')->with('pesan', "Tidak dapat melihat data Perhitungan jika terdapat data yang masih kosong!");
            }
        };

        return view('menu.perhitungan.index', [
            'kriteria_' => $data['kriteria'],
            'nilai' => $data['nilai'],
            'dataAsli' => $this->dataAsli(),
            'normalisasi' => $normalisasi,
            'parameter' => $this->parameter(),
            'utility' => $utility,
            'maut' => $maut,
            'sr' => $sr,
            'qi' => $qi,
            'nilaiAkhir' => $nilaiAkhir,
            'mse' => $mse,
            'alternatif' => $alternatif,
            'jml_alt' => $jml_alternatif
        ]);
    }

    public function perankingan()
    {
        $data = $this->data();
        $utility = $this->utility();
        $maut = $this->maut();
        $sr = $this->hitungSR($utility, $data['kriteria']);
        $qi = $this->hitungQi($sr);
        $nilaiAkhir = $this->hitungakhirMaut($maut, $data['kriteria']);
        $alternatif = DB::select('SELECT id, nama_alternatif FROM `alternatifs` WHERE 1');
        $mse = DB::select('SELECT alternatif_id as alternatif, SUM(nilai) as total FROM penilaians GROUP BY alternatif_id');
        $jml_alt = DB::select('SELECT count(DISTINCT(alternatif_id)) as jml_alt FROM penilaians');
        foreach($jml_alt as $jml){
            $jml_alternatif = $jml->jml_alt;
        }

        return view(
            'menu.perangkingan.index',
            [
                'qi' => $qi,
                'nilai' => $data['nilai'],
                'nilaiAkhir' => $nilaiAkhir,
                'mse' => $mse,
                'alternatif' => $alternatif,
                'jml_alt' => $jml_alternatif
            ]
        );
    }

    public function cetak()
    {
        $data = $this->data();
        $utility = $this->utility();
        $maut = $this->maut();
        $sr = $this->hitungSR($utility, $data['kriteria']);
        $qi = $this->hitungQi($sr);
        $nilaiAkhir = $this->hitungakhirMaut($maut, $data['kriteria']);
        $alternatif = DB::select('SELECT id, nama_alternatif FROM `alternatifs` WHERE 1');
        $mse = DB::select('SELECT alternatif_id as alternatif, SUM(nilai) as total FROM penilaians GROUP BY alternatif_id');
        $jml_alt = DB::select('SELECT count(DISTINCT(alternatif_id)) as jml_alt FROM penilaians');
        foreach($jml_alt as $jml){
            $jml_alternatif = $jml->jml_alt;
        }

        foreach ($data as $value) {
            if (count($value) == 0) {
                return redirect()->back()->with('status', 'warning')->with('pesan', "Tidak dapat mencetak data Perhitungan jika terdapat data yang masih kosong!");
            }
        };

        $content = view(
            'menu.perangkingan.cetak',
            [
                'qi' => $qi,
                'nilai' => $data['nilai'],
                'nilaiAkhir' => $nilaiAkhir,
                'mse' => $mse,
                'alternatif' => $alternatif,
                'jml_alt' => $jml_alternatif
            ]
        );

        // $html2pdf = new Html2Pdf('P', 'A4', 'en', true, 'UTF-8', [10, 5, 10, 0]);
        $html2pdf = new Html2Pdf('L', 'A4', 'en', true, 'UTF-8', [10, 5, 10, 0]);
        $html2pdf->pdf->SetTitle('Cetak Data Hasil Akhir');
        $html2pdf->writeHTML($content);
        $html2pdf->output("Perangkingan Hasil Akhir.pdf");
    }
}
