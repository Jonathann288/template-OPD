<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        $kontak = Kontak::all();
        return view('admin.kontakOPD-Admin', compact('kontak'));
    }

    public function showKontak()
    {
        $kontak = Kontak::all();
        return view('opd.kontakOPD', compact('kontak'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'embed_maps' => 'required',
            'alamat' => 'required',
            'notlp' => 'required',
            'email' => 'required',
        ]);

        $simpan = Kontak::create([
            'embed_maps' => $request->embed_maps,
            'alamat' => $request->alamat,
            'notlp' => $request->notlp,
            'email' => $request->email,
        ]);

        if (!$simpan) {
            return back()->with('error', 'kontak gagal ditambahkan.');
        }

        return redirect()->route('admin.kontakOPD-Admin')->with('success', 'kontak berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $kontak = Kontak::findOrFail($id);

        $request->validate([
            'embed_maps' => 'required',
            'alamat' => 'required',
            'notlp' => 'required',
            'email' => 'required',
        ]);

        $data = $request->only(['alamat', 'notlp', 'email', 'embed_maps']);

        $kontak->update($data);

        return redirect()->route('admin.kontakOPD-Admin')->with('success', 'Kontak berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kontak = Kontak::findOrFail($id);

        $kontak->delete();

        return redirect()->route('admin.kontakOPD-Admin')->with('success', 'Kontak berhasil dihapus.');
    }
}
