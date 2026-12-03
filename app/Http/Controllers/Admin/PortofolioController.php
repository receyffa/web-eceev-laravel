<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portofolio;
use Illuminate\Http\Request;

class PortofolioController extends Controller
{
    // Menampilkan semua data portofolio
    public function index()
    {
        $portofolio = Portofolio::all();

        return view('admin.portofolio.index', compact('portofolio'));
    }

    // Menampilkan form tambah portofolio
    public function create()
    {
        return view('admin.portofolio.create');
    }

    // Menyimpan data portofolio baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_proyek' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|string|max:255',
            'link_proyek' => 'nullable|string|max:255',
        ]);

        Portofolio::create($validated);

        return redirect()
            ->route('admin.portofolio.index')
            ->with('success', 'Portofolio berhasil ditambahkan.');
    }

    // Menampilkan form detail (tidak digunakan pada route saat ini)
    public function show(Portofolio $portofolio)
    {
        return view('admin.portofolio.show', compact('portofolio'));
    }

    // Menampilkan form edit portofolio
    public function edit(Portofolio $portofolio)
    {
        return view('admin.portofolio.edit', compact('portofolio'));
    }

    // Memperbarui data portofolio
    public function update(Request $request, Portofolio $portofolio)
    {
        $validated = $request->validate([
            'nama_proyek' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|string|max:255',
            'link_proyek' => 'nullable|string|max:255',
        ]);

        $portofolio->update($validated);

        return redirect()
            ->route('admin.portofolio.index')
            ->with('success', 'Portofolio berhasil diperbarui.');
    }

    // Menghapus data portofolio
    public function destroy(Portofolio $portofolio)
    {
        $portofolio->delete();

        return redirect()
            ->route('admin.portofolio.index')
            ->with('success', 'Portofolio berhasil dihapus.');
    }
}
