<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sekolah;
use App\Models\Desa;
use Illuminate\Http\Request;

class SekolahController extends Controller
{
    public function index()
    {
        $sekolahs = Sekolah::with('desa')->latest()->get();
        return view('admin.sekolahs.index', compact('sekolahs'));
    }

    public function create()
    {
        $desas = Desa::all();
        return view('admin.sekolahs.create', compact('desas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'npsn' => 'required|unique:sekolahs',
            'nama' => 'required',
            'alamat' => 'required',
            'desa_id' => 'required',
            'kepala_sekolah' => 'required',
        ]);

        Sekolah::create($request->all());

        return redirect()->route('admin.sekolahs.index')
            ->with('success', 'Sekolah berhasil ditambahkan');
    }

    public function edit(Sekolah $sekolah)
    {
        $desas = Desa::all();
        return view('admin.sekolahs.edit', compact('sekolah', 'desas'));
    }

    public function update(Request $request, Sekolah $sekolah)
    {
        $request->validate([
            'npsn' => 'required|unique:sekolahs,npsn,' . $sekolah->id,
            'nama' => 'required',
            'alamat' => 'required',
            'desa_id' => 'required',
            'kepala_sekolah' => 'required',
        ]);

        $sekolah->update($request->all());

        return redirect()->route('admin.sekolahs.index')
            ->with('success', 'Sekolah berhasil diperbarui');
    }

    public function destroy(Sekolah $sekolah)
    {
        $sekolah->delete();
        return back()->with('success', 'Sekolah berhasil dihapus');
    }
}
