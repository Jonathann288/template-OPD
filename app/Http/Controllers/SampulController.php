<?php

namespace App\Http\Controllers;

use App\Models\Sampul;
use Illuminate\Http\Request;

class SampulController extends Controller
{
    public function index()
    {
        $sampul = Sampul::all();
        return view('admin.sampulAdmin', compact('sampul'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        $simpan = Sampul::create([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        if (!$simpan) {
            return back()->with('error', 'Kata Sambutan gagal ditambahkan.');
        }

        return redirect()->route('admin.sampulAdmin')->with('success', 'Kata Sambutan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $sampul = Sampul::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        $data = $request->only(['title', 'description']);

        $sampul->update($data);

        return redirect()->route('admin.sampulAdmin')->with('success', 'Kata Sambutan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $sampul = Sampul::findOrFail($id);

        $sampul->delete();

        return redirect()->route('admin.sampulAdmin')->with('success', 'Kata Sambutan berhasil dihapus.');
    }
}
