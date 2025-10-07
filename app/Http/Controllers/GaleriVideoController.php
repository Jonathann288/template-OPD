<?php

namespace App\Http\Controllers;

use App\Models\GaleriVideo;
use Illuminate\Http\Request;

class GaleriVideoController extends Controller
{
    public function index()
    {
        $videos = GaleriVideo::latest()->get();
        return view('admin.galeri-VideoAdmin', compact('videos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'link' => 'required|string',
        ]);

        GaleriVideo::create([
            'link' => $request->link,
        ]);

        return redirect()->route('admin.galeri-VideoAdmin')->with('success', 'Video berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $video = GaleriVideo::findOrFail($id);
        $video->delete();

        return redirect()->route('admin.galeri-VideoAdmin')->with('success', 'Video berhasil dihapus!');
    }
}
