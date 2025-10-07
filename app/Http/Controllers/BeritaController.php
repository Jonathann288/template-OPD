<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index()
    {
        $berita = Berita::all();
        return view('admin.beritaAdmin', compact('berita'));
    }

    public function showBerita()
    {
        $berita = Berita::all();

        // daftar kategori tetap (statis)
        $categories = [
            'Agenda',
            'Artikel',
            'Berita',
            'Berita Lain',
            'Budaya',
            'Info Umum',
            'Informasi Masyarakat',
            'Kemasyarakatan',
            'Kesehatan',
            'Olahraga',
            'Pemerintahan',
            'Potensi',
            'Produk Hukum',
            'SKPD',
            'Wisata',
        ];

        // hitung jumlah berita per kategori
        $counts = [];
        foreach ($categories as $cat) {
            $counts[$cat] = Berita::where('category', $cat)->count();
        }

        return view('opd.berita-terbaru', compact('berita', 'categories', 'counts'));
    }

    public function dashboard()
    {
        $berita = Berita::all(); // ambil 1 data
        return view('opd.dashboard', compact('berita'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'category' => 'required',
            'date' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('berita', 'public');
        }

        $simpan = Berita::create([
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'date' => $request->date,
            'image' => $imagePath,
        ]);

        if (!$simpan) {
            return back()->with('error', 'Berita gagal ditambahkan.');
        }

        return redirect()->route('admin.beritaAdmin')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'category' => 'required',
            'date' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $data = $request->only(['title', 'description', 'category', 'date']);

        if ($request->hasFile('image')) {
            if ($berita->image) {
                Storage::disk('public')->delete($berita->image);
            }
            $data['image'] = $request->file('image')->store('berita', 'public');
        }

        $berita->update($data);

        if (!$berita) {
            return back()->with('error', 'Berita gagal diperbarui.');
        }

        return redirect()->route('admin.beritaAdmin')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);

        if ($berita->image) {
            Storage::disk('public')->delete($berita->image);
        }

        $berita->delete();

        if (!$berita) {
            return back()->with('error', 'Berita gagal dihapus.');
        }

        return redirect()->route('admin.beritaAdmin')->with('success', 'Berita berhasil dihapus.');
    }

}
