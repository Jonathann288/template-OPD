<?php

namespace App\Http\Controllers;

use App\Models\Katasambutan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KatasambutanController extends Controller
{
    public function index()
    {
        $katasambutan = Katasambutan::all();
        return view('admin.sambutanAdmin', compact('katasambutan'));
    }

    public function showSambutan()
    {
        $katasambutan = Katasambutan::all();
        return view('opd.sambutan', compact('katasambutan'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'nama_kepala_badan' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('katasambutan', 'public');
        }

        $simpan = Katasambutan::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'nama_kepala_badan' => $request->nama_kepala_badan,
            'image' => $imagePath,
        ]);

        if (!$simpan) {
            return back()->with('error', 'Kata Sambutan gagal ditambahkan.');
        }

        return redirect()->route('admin.sambutanAdmin')->with('success', 'Kata Sambutan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $katasambutan = Katasambutan::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'nama_kepala_badan' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['judul', 'deskripsi', 'nama_kepala_badan']);

        if ($request->hasFile('image')) {
            if ($katasambutan->image) {
                Storage::disk('public')->delete($katasambutan->image);
            }
            $data['image'] = $request->file('image')->store('katasambutan', 'public');
        }

        $katasambutan->update($data);

        return redirect()->route('admin.sambutanAdmin')->with('success', 'Kata Sambutan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $katasambutan = Katasambutan::findOrFail($id);

        if ($katasambutan->image) {
            Storage::disk('public')->delete($katasambutan->image);
        }

        $katasambutan->delete();

        return redirect()->route('admin.sambutanAdmin')->with('success', 'Kata Sambutan berhasil dihapus.');
    }

}
