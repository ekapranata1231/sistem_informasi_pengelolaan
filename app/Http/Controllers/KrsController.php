<?php

namespace App\Http\Controllers;

use App\Models\Krs;
use Illuminate\Http\Request;

class KrsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Krs::with(['mahasiswa', 'mataKuliah']);
        if ($request->has('search')) {
            $query->whereHas('mahasiswa', function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            })->orWhereHas('mataKuliah', function($q) use ($request) {
                $q->where('nama_mk', 'like', '%' . $request->search . '%');
            });
        }
        $krs_list = $query->latest()->paginate(10);
        return view('admin.krs.index', compact('krs_list'));
    }

    public function mahasiswaKrs()
    {
        $mahasiswa = auth()->user()->mahasiswa;
        $krs_list = Krs::with('mataKuliah')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->get();
        return view('mahasiswa.krs.index', compact('krs_list'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'semester' => 'required',
        ]);

        $mahasiswa = auth()->user()->mahasiswa;

        // Check if already taken
        $exists = Krs::where('mahasiswa_id', $mahasiswa->id)
            ->where('mata_kuliah_id', $request->mata_kuliah_id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Mata Kuliah sudah diambil.');
        }

        Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'mata_kuliah_id' => $request->mata_kuliah_id,
            'semester' => $request->semester,
        ]);

        return redirect()->route('mahasiswa.krs.index')->with('success', 'Mata Kuliah berhasil diambil.');
    }

    public function destroy(Krs $krs)
    {
        // Ensure user can only delete their own KRS if they are mahasiswa
        if (auth()->user()->role === 'mahasiswa' && $krs->mahasiswa_id !== auth()->user()->mahasiswa->id) {
            abort(403);
        }

        $krs->delete();

        $route = auth()->user()->role === 'admin' ? 'admin.krs.index' : 'mahasiswa.krs.index';
        return redirect()->route($route)->with('success', 'KRS berhasil dihapus.');
    }
}
