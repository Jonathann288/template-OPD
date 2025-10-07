<?php

namespace App\Http\Controllers;

use App\Models\StrukturOrganisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StrukturOrganisasiController extends Controller
{
    public function index()
    {
        $strukturorganisasi = StrukturOrganisasi::all();
        return view('admin.strukturOrganisasiAdmin', compact('strukturorganisasi'));
    }

     public function showStruktur()
    {
        $strukturorganisasi = StrukturOrganisasi::all();
        return view('opd.struktur-organisasiOPD', compact('strukturorganisasi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:10000',
        ]);

        $imagePath = $request->file('image')->store('StrukturOrganisasi', 'public');

        StrukturOrganisasi::create([
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.strukturOrganisasiAdmin')->with('success', 'Struktur Organisasi berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $strukturorganisasi = StrukturOrganisasi::findOrFail($id);

        $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:10000',
        ]);

        $data = [];

        if ($request->hasFile('image')) {
            if ($strukturorganisasi->image) {
                Storage::disk('public')->delete($strukturorganisasi->image);
            }
            $data['image'] = $request->file('image')->store('StrukturOrganisasi', 'public');
        }

        if (!empty($data)) {
            $strukturorganisasi->update($data);
        }

        return redirect()->route('admin.strukturOrganisasiAdmin')->with('success', 'Struktur Organisasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $strukturorganisasi = StrukturOrganisasi::findOrFail($id);

        if ($strukturorganisasi->image) {
            Storage::disk('public')->delete($strukturorganisasi->image);
        }

        $strukturorganisasi->delete();

        return redirect()->route('admin.strukturOrganisasiAdmin')->with('success', 'Struktur Organisasi berhasil dihapus.');
    }
}
