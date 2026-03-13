<x-app-layout>
    @section('header', 'Data KRS Mahasiswa')

    <div class="mb-10 max-w-lg">
        <form action="{{ route('admin.krs.index') }}" method="GET" class="relative group">
            <input type="text" name="search" value="{{ request('search') }}" 
                class="w-full pl-14 pr-6 py-4 bg-white border-transparent rounded-[2rem] focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 shadow-sm group-hover:shadow-md transition-all duration-300 text-sm font-medium" 
                placeholder="Cari Mahasiswa atau Mata Kuliah...">
            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-slate-400 group-focus-within:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100/50 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Mahasiswa</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Mata Kuliah</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Semester</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Tanggal</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($krs_list as $krs)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-8 py-5">
                            <p class="text-sm font-black text-slate-800">{{ $krs->mahasiswa->nama }}</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $krs->mahasiswa->nim }}</p>
                        </td>
                        <td class="px-8 py-5">
                            <p class="text-sm font-bold text-slate-700">{{ $krs->mataKuliah->nama_mk }}</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $krs->mataKuliah->kode_mk }} ({{ $krs->mataKuliah->sks }} SKS)</p>
                        </td>
                        <td class="px-8 py-5">
                            <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-[10px] font-black uppercase tracking-wider">{{ $krs->semester }}</span>
                        </td>
                        <td class="px-8 py-5 text-sm font-bold text-slate-500 italic">{{ $krs->created_at->format('d M Y') }}</td>
                        <td class="px-8 py-5 text-right">
                            <form action="{{ route('admin.krs.destroy', $krs) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus KRS ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-xl transition-all duration-300 opacity-0 group-hover:opacity-100">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-8 py-10 text-center text-slate-400 italic text-sm font-medium">Data KRS tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-10">
        {{ $krs_list->links() }}
    </div>
</x-app-layout>
