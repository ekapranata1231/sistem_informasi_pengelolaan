<x-app-layout>
    @section('header', 'Data Mata Kuliah')

    <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="flex-1 max-lg">
            <form action="{{ route('admin.mata-kuliah.index') }}" method="GET" class="relative group">
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="w-full pl-14 pr-6 py-4 bg-white border-transparent rounded-[2rem] focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 shadow-sm group-hover:shadow-md transition-all duration-300 text-sm font-medium" 
                    placeholder="Cari Kode atau Nama Mata Kuliah...">
                <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-400 group-focus-within:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </form>
        </div>
        <a href="{{ route('admin.mata-kuliah.create') }}" class="inline-flex items-center px-8 py-4 bg-blue-600 text-white rounded-[1.5rem] font-bold text-xs uppercase tracking-[0.1em] hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-500/30 transition-all duration-300 active:scale-95">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Mata Kuliah
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100/50 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Kode MK</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Nama Mata Kuliah</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">SKS</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Dosen Pengampu</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($mata_kuliahs as $mk)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-8 py-5 text-sm font-bold text-slate-900">{{ $mk->kode_mk }}</td>
                        <td class="px-8 py-5 text-sm font-medium text-slate-600">{{ $mk->nama_mk }}</td>
                        <td class="px-8 py-5 text-sm font-medium text-slate-600">
                            <span class="px-3 py-1 bg-slate-100 rounded-full text-[10px] font-black">{{ $mk->sks }} SKS</span>
                        </td>
                        <td class="px-8 py-5 text-sm font-medium text-slate-600">{{ $mk->dosen_pengampu }}</td>
                        <td class="px-8 py-5 text-right">
                            <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('admin.mata-kuliah.edit', $mk) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-xl transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('admin.mata-kuliah.destroy', $mk) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-xl transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-8 py-10 text-center text-slate-400 italic text-sm font-medium">Data mata kuliah tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-10">
        {{ $mata_kuliahs->links() }}
    </div>
</x-app-layout>
