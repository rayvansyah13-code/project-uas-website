<?php

namespace App\Http\Controllers;

use App\Models\Dessert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class DessertController extends Controller
{
    // Menampilkan seluruh data dessert
    public function index()
    {
        $desserts = Dessert::latest()->get();

        return view('desserts.index', compact('desserts'));
    }

    // Form tambah dessert
    public function create()
    {
        return view('desserts.create');
    }

    // Menyimpan data dessert
    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_dessert' => 'required|string|max:255',
            'komposisi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'required|string|max:100',
        ]);

        $validated['gambar'] = $request->file('gambar')
            ->store('desserts', 'public');

        Dessert::create($validated);

        return redirect()->route('admin.desserts.index')
            ->with('success', 'Dessert berhasil ditambahkan!');
    }

    // Detail dessert admin
    public function show(Dessert $dessert)
    {
        return view('desserts.show', compact('dessert'));
    }

    // Form edit dessert
    public function edit(Dessert $dessert)
    {
        return view('desserts.edit', compact('dessert'));
    }

    // Memperbarui data dessert
    public function update(Request $request, Dessert $dessert)
    {
        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_dessert' => 'required|string|max:255',
            'komposisi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'required|string|max:100',
        ]);

        if ($request->hasFile('gambar')) {
            if ($dessert->gambar) {
                Storage::disk('public')->delete($dessert->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('desserts', 'public');
        }

        $dessert->update($validated);

        return redirect()->route('admin.desserts.index')
            ->with('success', 'Dessert berhasil diperbarui!');
    }

    // Menghapus data dessert
    public function destroy(Dessert $dessert)
    {
        if ($dessert->gambar) {
            Storage::disk('public')->delete($dessert->gambar);
        }

        $dessert->delete();

        return redirect()->route('admin.desserts.index')
            ->with('success', 'Dessert berhasil dihapus!');
    }

    // Export laporan dessert ke PDF
    public function exportPdf()
    {
        $desserts = Dessert::latest()->get();

        $pdf = Pdf::loadView('desserts.pdf', compact('desserts'));

        return $pdf->download('laporan-data-dessert.pdf');
    }
}