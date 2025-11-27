<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JenisController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $jenis = Jenis::when($search, function ($query, $search) {
            return $query->where('nama', 'like', '%' . $search . '%');
        })->paginate(10);

        return view('jenis.index', compact('jenis', 'search'));
    }

    public function create()
    {
        return view('jenis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // SIMPAN FOTO
        $path = null;
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('jenis', 'public');
        }

        Jenis::create([
            'nama' => $request->nama,
            'foto' => $path,
        ]);

        return redirect()->route('jenis.index')
                         ->with('success', 'Jenis berhasil ditambahkan.');
    }

    public function show(Jenis $jenis)
    {
        return view('jenis.show', compact('jenis'));
    }

    public function edit(Jenis $jenis)
    {
        return view('jenis.edit', compact('jenis'));
    }

    public function update(Request $request, Jenis $jenis)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $jenis->foto;

        // JIKA UPLOAD FOTO BARU
        if ($request->hasFile('foto')) {

            // HAPUS FOTO LAMA
            if ($jenis->foto && Storage::disk('public')->exists($jenis->foto)) {
                Storage::disk('public')->delete($jenis->foto);
            }

            // SIMPAN FOTO BARU
            $path = $request->file('foto')->store('jenis', 'public');
        }

        $jenis->update([
            'nama' => $request->nama,
            'foto' => $path,
        ]);

        return redirect()->route('jenis.index')
                         ->with('success', 'Jenis berhasil diperbarui.');
    }

    public function destroy(Jenis $jenis)
    {
        // HAPUS FOTO
        if ($jenis->foto && Storage::disk('public')->exists($jenis->foto)) {
            Storage::disk('public')->delete($jenis->foto);
        }

        $jenis->delete();

        return redirect()->route('jenis.index')
                         ->with('success', 'Jenis berhasil dihapus.');
    }
}
