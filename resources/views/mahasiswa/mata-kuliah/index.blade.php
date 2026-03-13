<x-app-layout>
    @section('header', 'Pilih Mata Kuliah')

    <div class="mb-10 max-w-lg">
        <form action="{{ route('mahasiswa.mata-kuliah.index') }}" method="GET" class="relative group">
            <input type="text" name="search" value="{{ request('search') }}" 
                class="w-full pl-14 pr-6 py-4 bg-white border-transparent rounded-[2rem] focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 shadow-sm group-hover:shadow-md transition-all duration-300 text-sm font-medium" 
                placeholder="Cari Kode atau Nama Mata Kuliah...">
            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-slate-400 group-focus-within:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100/50 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Kode MK</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Nama Mata Kuliah</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">SKS</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Dosen</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($mata_kuliahs as $mk)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-8 py-5 text-sm font-bold text-slate-900">{{ $mk->kode_mk }}</td>
                        <td class="px-8 py-5 text-sm font-medium text-slate-600">{{ $mk->nama_mk }}</td>
                        <td class="px-8 py-5 text-sm font-medium">
                            <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-full text-[10px] font-black">{{ $mk->sks }} SKS</span>
                        </td>
                        <td class="px-8 py-5 text-sm font-medium text-slate-600 italic">{{ $mk->dosen_pengampu }}</td>
                        <td class="px-8 py-5 text-right">
                            <form action="{{ route('mahasiswa.krs.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="mata_kuliah_id" value="{{ $mk->id }}">
                                <input type="hidden" name="semester" value="Ganjil 2024/2025">
                                <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-blue-600 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-500/30 transition-all duration-300 active:scale-95">
                                    Ambil MK
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-8 py-10 text-center text-slate-400 italic text-sm font-medium">Mata kuliah tidak tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-10">
        {{ $mata_kuliahs->links() }}
    </div>
</x-app-layout>
