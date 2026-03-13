<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = MataKuliah::query();
        if ($request->has('search')) {
            $query->where('nama_mk', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_mk', 'like', '%' . $request->search . '%');
        }
        $mata_kuliahs = $query->latest()->paginate(10);

        if (auth()->user()->role === 'admin') {
            return view('admin.mata-kuliah.index', compact('mata_kuliahs'));
        }
        return view('mahasiswa.mata-kuliah.index', compact('mata_kuliahs'));
    }

    public function create()
    {
        return view('admin.mata-kuliah.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mk' => 'required|unique:mata_kuliahs',
            'nama_mk' => 'required',
            'sks' => 'required|integer|min:1',
            'dosen_pengampu' => 'required',
        ]);

        MataKuliah::create($request->all());

        return redirect()->route('admin.mata-kuliah.index')->with('success', 'Mata Kuliah berhasil ditambahkan.');
    }

    public function edit(MataKuliah $mataKuliah)
    {
        return view('admin.mata-kuliah.edit', compact('mataKuliah'));
    }

    public function update(Request $request, MataKuliah $mataKuliah)
    {
        $request->validate([
            'kode_mk' => 'required|unique:mata_kuliahs,kode_mk,' . $mataKuliah->id,
            'nama_mk' => 'required',
            'sks' => 'required|integer|min:1',
            'dosen_pengampu' => 'required',
        ]);

        $mataKuliah->update($request->all());

        return redirect()->route('admin.mata-kuliah.index')->with('success', 'Mata Kuliah berhasil diperbarui.');
    }

    public function destroy(MataKuliah $mataKuliah)
    {
        $mataKuliah->delete();
        return redirect()->route('admin.mata-kuliah.index')->with('success', 'Mata Kuliah berhasil dihapus.');
    }
}
