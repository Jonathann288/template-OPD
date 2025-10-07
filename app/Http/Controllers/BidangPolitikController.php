<?php

namespace App\Http\Controllers;

use App\Models\Bidangpolitik;
use Illuminate\Http\Request;

class BidangPolitikController extends Controller
{
    public function index()
    {
        $bidangpolitik = Bidangpolitik::all();
        return view('admin.bidangPolitikAdmin', compact('bidangpolitik'));
    }

    public function showBidangpolitik()
    {
        $bidangpolitik = Bidangpolitik::all();
        return view('opd.bidang-politik', compact('bidangpolitik'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        $simpan = Bidangpolitik::create([
            'description' => $request->description,
        ]);

        if (!$simpan) {
            return back()->with('error', 'Bidang Politik gagal ditambahkan.');
        }

        return redirect()->route('admin.bidangPolitikAdmin')->with('success', 'Bidang Politik berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $bidangpolitik = Bidangpolitik::findOrFail($id);

        $request->validate([
            'description' => 'required',
        ]);

        $data = $request->only(['description']);

        $bidangpolitik->update($data);

        if (!$bidangpolitik) {
            return back() - with('error', 'Bidang Politik gagal ditambahkan.');
        }

        return redirect()->route('admin.bidangPolitikAdmin')->with('success', 'Bidang Politik berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $bidangpolitik = Bidangpolitik::findOrFail($id);
        $bidangpolitik->delete();

        return redirect()->route('admin.bidangPolitikAdmin')->with('success', 'Bidang Politik berhasil dihapus.');
    }
}
