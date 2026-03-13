<x-app-layout>
    @section('header', 'Tambah Mata Kuliah')

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100/50 overflow-hidden">
            <div class="p-10 bg-slate-50/50 border-b border-slate-100">
                <h3 class="text-xl font-black text-slate-800 tracking-tight">Tambah Mata Kuliah Baru</h3>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Daftarkan kurikulum baru ke sistem</p>
            </div>
            
            <form action="{{ route('admin.mata-kuliah.store') }}" method="POST" class="p-10 space-y-8">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Kode Mata Kuliah</label>
                        <input type="text" name="kode_mk" value="{{ old('kode_mk') }}" required 
                            class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 transition-all font-bold text-slate-700"
                            placeholder="Contoh: MK001">
                        <x-input-error class="mt-2" :messages="$errors->get('kode_mk')" />
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Nama Mata Kuliah</label>
                        <input type="text" name="nama_mk" value="{{ old('nama_mk') }}" required 
                            class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 transition-all font-bold text-slate-700"
                            placeholder="Contoh: Pemrograman Web">
                        <x-input-error class="mt-2" :messages="$errors->get('nama_mk')" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Beban SKS</label>
                        <input type="number" name="sks" value="{{ old('sks') }}" required 
                            class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 transition-all font-bold text-slate-700"
                            placeholder="3">
                        <x-input-error class="mt-2" :messages="$errors->get('sks')" />
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Dosen Pengampu</label>
                        <input type="text" name="dosen_pengampu" value="{{ old('dosen_pengampu') }}" required 
                            class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 transition-all font-bold text-slate-700"
                            placeholder="Masukkan nama dosen">
                        <x-input-error class="mt-2" :messages="$errors->get('dosen_pengampu')" />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-6 pt-10 border-t border-slate-100">
                    <a href="{{ route('admin.mata-kuliah.index') }}" class="text-xs font-black text-slate-400 uppercase tracking-widest hover:text-slate-600 transition-colors">Batal</a>
                    <button type="submit" class="inline-flex items-center px-10 py-4 bg-slate-900 text-white rounded-[1.5rem] font-black text-[10px] uppercase tracking-[0.2em] hover:bg-black hover:shadow-2xl transition-all duration-300 active:scale-95">
                        Simpan Mata Kuliah
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
