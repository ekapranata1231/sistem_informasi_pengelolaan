<x-app-layout>
    @section('header', 'Edit Mahasiswa')

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100/50 overflow-hidden">
            <div class="p-10 bg-slate-50/50 border-b border-slate-100">
                <h3 class="text-xl font-black text-slate-800 tracking-tight">Perbarui Data Mahasiswa</h3>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Ubah informasi akademik dibawah ini</p>
            </div>
            
            <form action="{{ route('admin.mahasiswa.update', $mahasiswa) }}" method="POST" class="p-10 space-y-8">
                @csrf
                @method('PATCH')
                
                <div class="space-y-6">
                    <div class="flex items-center gap-4 mb-2">
                        <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center text-white shadow-lg shadow-blue-500/20">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <h4 class="text-sm font-black text-slate-800 uppercase tracking-wider">Informasi Akademik</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">NIM</label>
                            <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" required 
                                class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 transition-all font-bold text-slate-700"
                                placeholder="NIM">
                            <x-input-error class="mt-2" :messages="$errors->get('nim')" />
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Nama Mahasiswa</label>
                            <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" required 
                                class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 transition-all font-bold text-slate-700"
                                placeholder="Nama Lengkap">
                            <x-input-error class="mt-2" :messages="$errors->get('nama')" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Jurusan</label>
                            <input type="text" name="jurusan" value="{{ old('jurusan', $mahasiswa->jurusan) }}" required 
                                class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 transition-all font-bold text-slate-700">
                            <x-input-error class="mt-2" :messages="$errors->get('jurusan')" />
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Angkatan</label>
                            <input type="text" name="angkatan" value="{{ old('angkatan', $mahasiswa->angkatan) }}" required 
                                class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 transition-all font-bold text-slate-700">
                            <x-input-error class="mt-2" :messages="$errors->get('angkatan')" />
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-6 pt-10 border-t border-slate-100">
                    <a href="{{ route('admin.mahasiswa.index') }}" class="text-xs font-black text-slate-400 uppercase tracking-widest hover:text-slate-600 transition-colors">Kembali</a>
                    <button type="submit" class="inline-flex items-center px-10 py-4 bg-blue-600 text-white rounded-[1.5rem] font-black text-[10px] uppercase tracking-[0.2em] hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-500/30 transition-all duration-300 active:scale-95">
                        Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
