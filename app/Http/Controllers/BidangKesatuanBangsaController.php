<?php

namespace App\Http\Controllers;

use App\Models\BidangKesatuanBangsa;
use Illuminate\Http\Request;

class BidangKesatuanBangsaController extends Controller
{
    public function index()
    {
        $bidangkesatuanbangsa = BidangKesatuanBangsa::all();
        return view('admin.bidangKesatuanAdmin', compact('bidangkesatuanbangsa'));
    }

    public function showBidangkesatuan()
    {
        $bidangkesatuanbangsa = BidangKesatuanBangsa::all();
        return view('opd.bidang-kesatuan-bangsa', compact('bidangkesatuanbangsa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        $simpan = BidangKesatuanBangsa::create([
            'description' => $request->description,
        ]);

        if (!$simpan) {
            return back()->with('error', 'Bidang Kesatuan Bangsa gagal ditambahkan.');
        }

        return redirect()->route('admin.bidangKesatuanAdmin')->with('success', 'Bidang Kesatuan Bangsa berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $bidangkesatuanbangsa = BidangKesatuanBangsa::findOrFail($id);

        $request->validate([
            'description' => 'required',
        ]);

        $data = $request->only(['description']);

        $bidangkesatuanbangsa->update($data);

        if (!$bidangkesatuanbangsa) {
            return back() - with('error', 'Bidang Kesatuan Bangsa gagal ditambahkan.');
        }

        return redirect()->route('admin.bidangKesatuanAdmin')->with('success', 'Bidang Kesatuan Bangsa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $bidangkesatuanbangsa = BidangKesatuanBangsa::findOrFail($id);
        $bidangkesatuanbangsa->delete();

        return redirect()->route('admin.bidangKesatuanAdmin')->with('success', 'Bidang Kesatuan Bangsa berhasil dihapus.');
    }
}
