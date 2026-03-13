<x-app-layout>
    @section('header', 'Mahasiswa Dashboard')

    <div class="mb-10 p-10 bg-gradient-to-br from-indigo-700 to-purple-800 rounded-[2.5rem] text-white shadow-2xl shadow-indigo-500/20 relative overflow-hidden">
        <div class="flex flex-col md:flex-row items-center gap-8 relative z-10">
            <div class="w-24 h-24 bg-white/20 backdrop-blur-md rounded-3xl flex items-center justify-center border border-white/30 shadow-inner">
                <span class="text-4xl font-black">{{ substr($mahasiswa->nama, 0, 1) }}</span>
            </div>
            <div class="text-center md:text-left">
                <h1 class="text-3xl font-black mb-2 tracking-tight">Halo, {{ $mahasiswa->nama }}!</h1>
                <div class="flex flex-wrap justify-center md:justify-start gap-3 mt-4">
                    <span class="px-4 py-1.5 bg-white/10 backdrop-blur-md rounded-full text-xs font-bold border border-white/10 uppercase tracking-widest">{{ $mahasiswa->nim }}</span>
                    <span class="px-4 py-1.5 bg-white/10 backdrop-blur-md rounded-full text-xs font-bold border border-white/10 uppercase tracking-widest">{{ $mahasiswa->jurusan }}</span>
                    <span class="px-4 py-1.5 bg-white/10 backdrop-blur-md rounded-full text-xs font-bold border border-white/10 uppercase tracking-widest">Angkatan {{ $mahasiswa->angkatan }}</span>
                </div>
            </div>
        </div>
        <div class="absolute right-[-5%] top-[-20%] w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
    </div>

    <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
        <!-- Ringkasan SKS -->
        <div class="md:col-span-1 group relative bg-white p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl transition-all duration-500 border border-slate-100/50 overflow-hidden">
            <div class="absolute top-0 left-0 w-2 h-full bg-blue-500 transition-all duration-500 group-hover:w-full group-hover:opacity-[0.03]"></div>
            <div class="relative z-10">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Total Beban SKS</p>
                <div class="flex items-end gap-2 mb-4">
                    <h3 class="text-5xl font-black text-slate-800 tracking-tighter">{{ $total_sks }}</h3>
                    <span class="text-lg font-bold text-slate-400 mb-1">SKS</span>
                </div>
                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                    <div class="bg-blue-500 h-full rounded-full" style="width: {{ ($total_sks / 24) * 100 }}%"></div>
                </div>
                <p class="text-[10px] text-slate-400 font-bold mt-3">Maksimum 24 SKS</p>
            </div>
        </div>

        <!-- Mata Kuliah Terdaftar -->
        <div class="md:col-span-2 bg-white rounded-[2.5rem] shadow-sm border border-slate-100/50 overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-wider">Mata Kuliah Semester Ini</h3>
                <a href="{{ route('mahasiswa.krs.index') }}" class="text-[10px] font-black text-blue-600 uppercase tracking-widest hover:underline">Lihat Detail</a>
            </div>
            <div class="p-4 overflow-y-auto max-h-[300px] custom-scrollbar">
                <div class="grid grid-cols-1 gap-3">
                    @forelse($krs as $item)
                        <div class="flex items-center justify-between p-5 bg-slate-50/50 rounded-3xl border border-transparent hover:border-slate-100 hover:bg-white transition-all duration-300 group">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow">
                                    <span class="text-xs font-black text-slate-400 group-hover:text-blue-500 transition-colors">{{ $item->mataKuliah->kode_mk }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800 break-words">{{ $item->mataKuliah->nama_mk }}</p>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">{{ $item->mataKuliah->dosen_pengampu }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="px-3 py-1 bg-white border border-slate-100 text-[10px] font-black text-slate-600 rounded-full shadow-sm">{{ $item->mataKuliah->sks }} SKS</span>
                            </div>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center p-10 opacity-40">
                            <svg class="w-12 h-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.247 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            <p class="text-sm font-bold uppercase tracking-widest text-center">Belum ada mata kuliah</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

