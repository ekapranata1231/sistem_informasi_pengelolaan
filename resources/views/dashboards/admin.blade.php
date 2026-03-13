<x-app-layout>
    @section('header', 'Admin Dashboard')

    <div class="mb-10 p-10 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-[2.5rem] text-white shadow-2xl shadow-blue-500/20 relative overflow-hidden">
        <div class="relative z-10">
            <h1 class="text-3xl font-black mb-2 tracking-tight">Selamat Datang, Administrator!</h1>
            <p class="text-blue-100 font-medium opacity-80">Pantau aktivitas akademik dan kelola data mahasiswa dengan mudah.</p>
        </div>
        <div class="absolute right-[-5%] top-[-20%] w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute left-[-2%] bottom-[-10%] w-32 h-32 bg-blue-400/20 rounded-full blur-2xl animate-pulse"></div>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <!-- Total Mahasiswa -->
        <div class="group relative bg-white p-8 rounded-[2rem] shadow-sm hover:shadow-xl transition-all duration-500 border border-slate-100/50 overflow-hidden">
            <div class="absolute top-0 left-0 w-2 h-full bg-blue-500 transition-all duration-500 group-hover:w-full group-hover:opacity-[0.03]"></div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Total Mahasiswa</p>
                    <h3 class="text-4xl font-black text-slate-800 tracking-tighter">{{ $stats['total_mahasiswa'] }}</h3>
                    <p class="text-xs font-bold text-emerald-500 mt-2 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5V10a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 11.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L10 10.586 13.586 7H12z" clip-rule="evenodd"></path></svg>
                        Aktif di sistem
                    </p>
                </div>
                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-500 group-hover:scale-110 transition-transform duration-500 shadow-inner">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
            </div>
        </div>

        <!-- Total Mata Kuliah -->
        <div class="group relative bg-white p-8 rounded-[2rem] shadow-sm hover:shadow-xl transition-all duration-500 border border-slate-100/50 overflow-hidden">
            <div class="absolute top-0 left-0 w-2 h-full bg-purple-500 transition-all duration-500 group-hover:w-full group-hover:opacity-[0.03]"></div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Mata Kuliah</p>
                    <h3 class="text-4xl font-black text-slate-800 tracking-tighter">{{ $stats['total_mata_kuliah'] }}</h3>
                    <p class="text-xs font-bold text-black mt-2 flex items-center gap-1 opacity-50">Tersedia untuk diambil</p>
                </div>
                <div class="w-16 h-16 bg-purple-50 rounded-2xl flex items-center justify-center text-purple-500 group-hover:scale-110 transition-transform duration-500 shadow-inner">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.247 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
            </div>
        </div>

        <!-- Total KRS -->
        <div class="group relative bg-white p-8 rounded-[2rem] shadow-sm hover:shadow-xl transition-all duration-500 border border-slate-100/50 overflow-hidden">
            <div class="absolute top-0 left-0 w-2 h-full bg-emerald-500 transition-all duration-500 group-hover:w-full group-hover:opacity-[0.03]"></div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Total KRS</p>
                    <h3 class="text-4xl font-black text-slate-800 tracking-tighter">{{ $stats['total_krs'] }}</h3>
                    <p class="text-xs font-bold text-amber-500 mt-2 flex items-center gap-1">Registrasi berjalan</p>
                </div>
                <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-500 group-hover:scale-110 transition-transform duration-500 shadow-inner">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
