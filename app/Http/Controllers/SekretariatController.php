<?php

namespace App\Http\Controllers;

use App\Models\Sekretariat;
use Illuminate\Http\Request;

class SekretariatController extends Controller
{
    public function index()
    {
        $sekretariat = Sekretariat::all();
        return view('admin.sekretariatAdmin', compact('sekretariat'));
    }

    public function showSekretariat()
    {
        $sekretariat = Sekretariat::all();
        return view('opd.sekretariat', compact('sekretariat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        $simpan = Sekretariat::create([
            'description' => $request->description,
        ]);

        if (!$simpan) {
            return back()->with('error', 'Sekretariat gagal ditambahkan.');
        }

        return redirect()->route('admin.sekretariatAdmin')->with('success', 'Sekretariat berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $sekretariat = Sekretariat::findOrFail($id);

        $request->validate([
            'description' => 'required',
        ]);

        $data = $request->only(['description']);

        $sekretariat->update($data);

        if (!$sekretariat) {
            return back() - with('error', 'Tupoksi gagal ditambahkan.');
        }

        return redirect()->route('admin.sekretariatAdmin')->with('success', 'Tupoksi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $sekretariat = Sekretariat::findOrFail($id);
        $sekretariat->delete();

        return redirect()->route('admin.sekretariatAdmin')->with('success', 'Sekretariat berhasil dihapus.');
    }
}
