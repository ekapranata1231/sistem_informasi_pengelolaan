<x-app-layout>
    @section('header', 'Profil Mahasiswa')

    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-[3rem] shadow-sm border border-slate-100/50 overflow-hidden">
            <div class="relative h-48 bg-gradient-to-r from-blue-600 to-indigo-700">
                <div class="absolute -bottom-16 left-12">
                    <div class="w-32 h-32 bg-white rounded-[2.5rem] p-2 shadow-xl">
                        <div class="w-full h-full bg-slate-50 rounded-[2rem] flex items-center justify-center text-blue-600 text-4xl font-black border border-slate-100">
                            {{ substr($mahasiswa->nama, 0, 1) }}
                        </div>
                    </div>
                </div>
                <div class="absolute top-8 right-12 flex gap-3">
                    <a href="{{ route('admin.mahasiswa.edit', $mahasiswa) }}" class="px-6 py-3 bg-white/20 backdrop-blur-md border border-white/30 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-white/30 transition-all">
                        Edit Profil
                    </a>
                </div>
            </div>

            <div class="pt-20 px-12 pb-12">
                <div class="mb-10">
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight">{{ $mahasiswa->nama }}</h2>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-[0.2em] mt-1">{{ $mahasiswa->nim }} • {{ $mahasiswa->jurusan }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="space-y-8">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-3">Informasi Akademik</p>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-100/50">
                                    <span class="text-xs font-bold text-slate-500">Angkatan</span>
                                    <span class="text-sm font-black text-slate-800">{{ $mahasiswa->angkatan }}</span>
                                </div>
                                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-100/50">
                                    <span class="text-xs font-bold text-slate-500">Program Studi</span>
                                    <span class="text-sm font-black text-slate-800">{{ $mahasiswa->jurusan }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-8">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-3">Kredensial Login</p>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-100/50">
                                    <span class="text-xs font-bold text-slate-500">Email Utama</span>
                                    <span class="text-sm font-black text-slate-800">{{ $mahasiswa->user->email }}</span>
                                </div>
                                <div class="flex items-center justify-between p-4 bg-emerald-50 rounded-2xl border border-emerald-100/50">
                                    <span class="text-xs font-bold text-emerald-600">Status Akun</span>
                                    <span class="px-3 py-1 bg-white text-emerald-600 rounded-full text-[10px] font-black uppercase tracking-wider shadow-sm">Aktif</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-12 pt-8 border-t border-slate-100 flex items-center justify-between">
                    <a href="{{ route('admin.mahasiswa.index') }}" class="group flex items-center gap-3 text-xs font-black text-slate-400 uppercase tracking-widest hover:text-slate-600 transition-colors">
                        <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Kembali ke Daftar
                    </a>

                    <form action="{{ route('admin.mahasiswa.destroy', $mahasiswa) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-black text-red-400 uppercase tracking-widest hover:text-red-600 transition-colors">
                            Hapus Mahasiswa
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
