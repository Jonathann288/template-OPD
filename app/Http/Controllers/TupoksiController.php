<?php

namespace App\Http\Controllers;

use App\Models\Tupoksi;
use Illuminate\Http\Request;

class TupoksiController extends Controller
{
    public function index()
    {
        $tupoksi = Tupoksi::all();
        return view('admin.tupoksiAdmin', compact('tupoksi'));
    }

    public function showSambutan()
    {
        $tupoksi = Tupoksi::all();
        return view('opd.tupoksiOPD', compact('tupoksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        $simpan = Tupoksi::create([
            'description' => $request->description,
        ]);

        if (!$simpan) {
            return back()->with('error', 'Tupoksi gagal ditambahkan.');
        }

        return redirect()->route('admin.tupoksiAdmin')->with('success', 'Tupoksi berhasil ditambahkan.');
    }


    public function update(Request $request, $id)
    {
        $tupoksi = Tupoksi::findOrFail($id);

        $request->validate([
            'description' => 'required',
        ]);

        $data = $request->only(['description']);

        $tupoksi->update($data);

        if (!$tupoksi) {
            return back() - with('error', 'Tupoksi gagal ditambahkan.');
        }

        return redirect()->route('admin.tupoksiAdmin')->with('success', 'Tupoksi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $tupoksi = Tupoksi::findOrFail($id);
        $tupoksi->delete();

        return redirect()->route('admin.tupoksiAdmin')->with('success', 'Tupoksi berhasil dihapus.');
    }
}
