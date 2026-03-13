<x-app-layout>
    @section('header', 'Edit Mata Kuliah')

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100/50 overflow-hidden">
            <div class="p-10 bg-slate-50/50 border-b border-slate-100">
                <h3 class="text-xl font-black text-slate-800 tracking-tight">Perbarui Mata Kuliah</h3>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Ubah detail kurikulum dibawah ini</p>
            </div>
            
            <form action="{{ route('admin.mata-kuliah.update', $mataKuliah) }}" method="POST" class="p-10 space-y-8">
                @csrf
                @method('PATCH')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Kode MK</label>
                        <input type="text" name="kode_mk" value="{{ old('kode_mk', $mataKuliah->kode_mk) }}" required 
                            class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 transition-all font-bold text-slate-700">
                        <x-input-error class="mt-2" :messages="$errors->get('kode_mk')" />
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Nama MK</label>
                        <input type="text" name="nama_mk" value="{{ old('nama_mk', $mataKuliah->nama_mk) }}" required 
                            class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 transition-all font-bold text-slate-700">
                        <x-input-error class="mt-2" :messages="$errors->get('nama_mk')" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Beban SKS</label>
                        <input type="number" name="sks" value="{{ old('sks', $mataKuliah->sks) }}" required 
                            class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 transition-all font-bold text-slate-700">
                        <x-input-error class="mt-2" :messages="$errors->get('sks')" />
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2 ml-1">Dosen Pengampu</label>
                        <input type="text" name="dosen_pengampu" value="{{ old('dosen_pengampu', $mataKuliah->dosen_pengampu) }}" required 
                            class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/50 transition-all font-bold text-slate-700">
                        <x-input-error class="mt-2" :messages="$errors->get('dosen_pengampu')" />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-6 pt-10 border-t border-slate-100">
                    <a href="{{ route('admin.mata-kuliah.index') }}" class="text-xs font-black text-slate-400 uppercase tracking-widest hover:text-slate-600 transition-colors">Kembali</a>
                    <button type="submit" class="inline-flex items-center px-10 py-4 bg-blue-600 text-white rounded-[1.5rem] font-black text-[10px] uppercase tracking-[0.2em] hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-500/30 transition-all duration-300 active:scale-95">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
