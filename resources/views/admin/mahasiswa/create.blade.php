<x-app-layout>
    @section('header', 'Tambah Mahasiswa')

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100/50 overflow-hidden">
            <div class="p-10 bg-slate-50/50 border-b border-slate-100">
                <h3 class="text-xl font-black text-slate-800 tracking-tight">Formulir Mahasiswa Baru</h3>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Lengkapi data diri dan akun login</p>
            </div>
            
            <form action="{{ route('admin.mahasiswa.store') }}" method="POST" class="p-10 space-y-8">
                @csrf
                
                <div class="space-y-6">
                    <div class="flex items-center gap-4 mb-2">
                        <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center text-white shadow-lg shadow-blue-500/20">
                            <span class="text-xs font-black">01</span>
                        </div>
                        <h4 class="text-sm font-black text-slate-800 uppercase tracking-wider">Biodata Mahasiswa</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Nomor Induk Mahasiswa (NIM)</label>
                            <input type="text" name="nim" value="{{ old('nim') }}" required 
                                class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 transition-all font-bold text-slate-700 placeholder-slate-300"
                                placeholder="Contoh: 220101001">
                            <x-input-error class="mt-2" :messages="$errors->get('nim')" />
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Nama Lengkap</label>
                            <input type="text" name="nama" value="{{ old('nama') }}" required 
                                class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 transition-all font-bold text-slate-700 placeholder-slate-300"
                                placeholder="Masukkan nama mahasiswa">
                            <x-input-error class="mt-2" :messages="$errors->get('nama')" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Program Studi / Jurusan</label>
                            <input type="text" name="jurusan" value="{{ old('jurusan') }}" required 
                                class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 transition-all font-bold text-slate-700 placeholder-slate-300"
                                placeholder="Contoh: Teknik Informatika">
                            <x-input-error class="mt-2" :messages="$errors->get('jurusan')" />
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Tahun Angkatan</label>
                            <input type="text" name="angkatan" value="{{ old('angkatan') }}" required 
                                class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 transition-all font-bold text-slate-700 placeholder-slate-300"
                                placeholder="Contoh: 2024">
                            <x-input-error class="mt-2" :messages="$errors->get('angkatan')" />
                        </div>
                    </div>
                </div>

                <div class="pt-8 border-t border-slate-100 space-y-6">
                    <div class="flex items-center gap-4 mb-2">
                        <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center text-white shadow-lg shadow-purple-500/20">
                            <span class="text-xs font-black">02</span>
                        </div>
                        <h4 class="text-sm font-black text-slate-800 uppercase tracking-wider">Kredensial Akun</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Alamat Email Kampus</label>
                            <input type="email" name="email" value="{{ old('email') }}" required 
                                class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-purple-500/10 focus:border-purple-500/50 transition-all font-bold text-slate-700 placeholder-slate-300"
                                placeholder="mahasiswa@unibaru.ac.id">
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Password Akses</label>
                            <input type="password" name="password" required 
                                class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-purple-500/10 focus:border-purple-500/50 transition-all font-bold text-slate-700 placeholder-slate-300"
                                placeholder="••••••••">
                            <x-input-error class="mt-2" :messages="$errors->get('password')" />
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-6 pt-10 border-t border-slate-100">
                    <a href="{{ route('admin.mahasiswa.index') }}" class="text-xs font-black text-slate-400 uppercase tracking-widest hover:text-slate-600 transition-colors">Batal</a>
                    <button type="submit" class="inline-flex items-center px-10 py-4 bg-slate-900 text-white rounded-[1.5rem] font-black text-[10px] uppercase tracking-[0.2em] hover:bg-black hover:shadow-2xl transition-all duration-300 active:scale-95">
                        Simpan Mahasiswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
