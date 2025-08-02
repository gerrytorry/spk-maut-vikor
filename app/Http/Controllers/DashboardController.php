<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\SubKriteria;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = User::count();
        $alternatif = Alternatif::count();
        $kriteria = Kriteria::count();
        $subkriteria = SubKriteria::count();



        return view('menu.dashboard', compact('alternatif', 'kriteria', 'subkriteria', 'user'));
    }
}
