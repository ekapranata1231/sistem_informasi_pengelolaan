<x-guest-layout>
    <div class="fixed inset-0 z-[-1] bg-gradient-to-br from-blue-700 via-indigo-800 to-purple-900 flex items-center justify-center p-4">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-blue-400 opacity-20 blur-[120px] rounded-full animate-pulse"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-purple-500 opacity-20 blur-[120px] rounded-full animate-pulse"></div>
    </div>

   <div class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl p-8 shadow-2xl relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 to-purple-400"></div>
        
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-white tracking-tight mb-2">Universitas Baru</h1>
            <p class="text-white/60 text-sm font-medium">Sistem Informasi Akademik</p>
        </div>

        <x-auth-session-status class="mb-4 text-white font-medium bg-white/10 p-3 rounded-xl border border-white/10" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-bold text-white/80 mb-2 ml-1">Email</label>
                <input id="email" type="email" name="email"
                    class="block w-full pl-4 pr-4 py-3.5 bg-white/5 border border-white/10 text-white rounded-2xl focus:ring-2 focus:ring-blue-500"
                    placeholder="admin@universitasbaru.com">
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-bold text-white/80 mb-2 ml-1">Password</label>
                <input id="password" type="password" name="password"
                    class="block w-full pl-4 pr-4 py-3.5 bg-white/5 border border-white/10 text-white rounded-2xl focus:ring-2 focus:ring-blue-500"
                    placeholder="••••••••">
            </div>

            <button type="submit"
                class="w-full h-14 rounded-2xl bg-blue-600 font-bold text-white hover:bg-blue-500 transition">
                Masuk ke Sistem
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-white/10 text-center">
            <p class="text-white/40 text-xs">© 2026 Universitas Baru. All rights reserved.</p>
        </div>
    </div>

</div>

    <!-- Layout override logic -->
    <style>
        body > div { background: transparent !important; }
        .sm\:max-w-md { max-width: none !important; margin-top: 0 !important; padding: 0 !important; background: transparent !important; box-shadow: none !important; }
        .sm\:rounded-lg { border-radius: 0 !important; }
        #app-logo-link { display: none !important; }
    </style>
</x-guest-layout>

