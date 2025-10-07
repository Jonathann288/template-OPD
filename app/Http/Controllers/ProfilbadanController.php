<?php

namespace App\Http\Controllers;

use App\Models\ProfilBadan;
use Illuminate\Http\Request;

class ProfilbadanController extends Controller
{
    public function index()
    {
        $profilbadan = ProfilBadan::all();
        return view('admin.profil-badanAdmin', compact('profilbadan'));
    }

    public function showProfilbadan()
    {
        $profilbadan = ProfilBadan::all();
        return view('opd.profil-badanOPD', compact('profilbadan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'deskripsi' => 'required',
            'visi' => 'required',
            'misi' => 'required',
        ]);

        $simpan = ProfilBadan::create([
            'deskripsi' => $request->deskripsi,
            'visi' => $request->visi,
            'misi' => $request->misi,
        ]);

        if (!$simpan) {
            return back()->with('error', 'Kata Sambutan gagal ditambahkan.');
        }

        return redirect()->route('admin.profil-badanAdmin')->with('success', 'Profil Badan Berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $profilbadan = ProfilBadan::findOrFail($id);

        $request->validate([
            'deskripsi' => 'required',
            'visi' => 'required',
            'misi' => 'required',
        ]);

        $data = $request->only(['deskripsi', 'visi', 'misi']);

        $profilbadan->update($data);

        if (!$profilbadan) {
            return back()->with('error', 'Kata Sambutan gagal diperbarui.');
        }

        return redirect()->route('admin.profil-badanAdmin')->with('success', 'Kata Sambutan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $profilbadan = ProfilBadan::findOrFail($id);
        $profilbadan->delete();

        if (!$profilbadan) {
            return back()->with('error', 'Kata Sambutan gagal dihapus.');
        }

        return redirect()->route('admin.profil-badanAdmin')->with('success', 'Kata Sambutan berhasil dihapus.');
    }
}
