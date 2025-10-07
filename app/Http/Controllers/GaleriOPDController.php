<?php

namespace App\Http\Controllers;

use App\Models\GaleriFoto;
use App\Models\GaleriVideo;
use Illuminate\Http\Request;

class GaleriOPDController extends Controller
{
    public function index()
    {
        $videos = GaleriVideo::latest()->get();
        $fotos  = GaleriFoto::latest()->get();
        return view('opd.galeriOPD', compact('videos', 'fotos'));
    }
}