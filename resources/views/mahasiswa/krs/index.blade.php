<x-app-layout>
    @section('header', 'KRS Saya')

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100/50 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Mata Kuliah</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">SKS</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Semester</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @php $totalSks = 0; @endphp
                @forelse($krs_list as $krs)
                    @php $totalSks += $krs->mataKuliah->sks; @endphp
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-8 py-5">
                            <p class="text-sm font-black text-slate-800">{{ $krs->mataKuliah->nama_mk }}</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $krs->mataKuliah->kode_mk }}</p>
                        </td>
                        <td class="px-8 py-5 text-sm font-black text-slate-600 text-center">{{ $krs->mataKuliah->sks }}</td>
                        <td class="px-8 py-5">
                            <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-[10px] font-black uppercase tracking-wider">{{ $krs->semester }}</span>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <form action="{{ route('mahasiswa.krs.destroy', $krs) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus KRS ini?')">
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
                        <td colspan="4" class="px-8 py-10 text-center text-slate-400 italic text-sm font-medium">Anda belum mengambil mata kuliah.</td>
                    </tr>
                @endforelse
            </tbody>
            @if($krs_list->count() > 0)
                <tfoot>
                    <tr class="bg-slate-900 border-t border-slate-900 text-white">
                        <td class="px-8 py-6 text-xs font-black uppercase tracking-widest">Total Beban SKS</td>
                        <td class="px-8 py-6 text-lg font-black text-center">{{ $totalSks }}</td>
                        <td colspan="2" class="px-8 py-6 text-right text-[10px] font-bold opacity-50 uppercase tracking-widest leading-relaxed">
                            Pastikan data sudah benar sebelum penutupan KRS.
                        </td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</x-app-layout>
