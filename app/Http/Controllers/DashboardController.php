<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\GaleriFoto;
use App\Models\Katasambutan;
use App\Models\Sampul;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $berita = Berita::orderBy('created_at', 'desc')->take(3)->get();

        $katasambutan = Katasambutan::latest()->first();

        $sampul = Sampul::latest()->first();

        $fotos = GaleriFoto::orderBy('created_at', 'desc')->take(6)->get();

        // Kirim ke view
        return view('opd.dashboard', compact('berita', 'katasambutan', 'fotos', 'sampul'));
    }
}
