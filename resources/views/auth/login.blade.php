<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-extrabold text-dark tracking-tight">Masuk ke Akun</h1>
        <p class="text-xs text-mid mt-1">Gunakan akun terdaftar Anda untuk melanjutkan.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 p-3 bg-green-50 border border-green-200 text-xs font-medium text-green-800">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-xs font-bold text-dark mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   required autofocus autocomplete="username" placeholder="nama@email.com"
                   class="w-full px-4 py-3 border @error('email') border-red-400 @else border-line @enderror bg-surface text-sm text-dark placeholder-mid focus:border-dark transition">
            @error('email')
                <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="text-xs font-bold text-dark">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-brand hover:underline">Lupa sandi?</a>
                @endif
            </div>
            <div class="relative">
                <input id="password" type="password" name="password"
                       required autocomplete="current-password" placeholder="••••••••"
                       class="w-full pl-4 pr-11 py-3 border @error('password') border-red-400 @else border-line @enderror bg-surface text-sm text-dark placeholder-mid focus:border-dark transition">
                <button type="button" onclick="togglePasswordVisibility('password', this)"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-mid hover:text-dark p-1 focus:outline-none"
                        title="Tampilkan / sembunyikan kata sandi" aria-label="Toggle password visibility">
                    <i data-lucide="eye" class="w-4 h-4"></i>
                </button>
            </div>
            @error('password')
                <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 cursor-pointer">
            <input id="remember_me" type="checkbox" name="remember"
                   class="w-4 h-4 border border-line text-brand">
            <span class="text-xs text-mid font-medium">Ingat saya</span>
        </label>

        <button type="submit"
                class="w-full py-3.5 bg-brand text-white text-sm font-bold hover:bg-orange-700 transition" style="background-color:#E76F32;">
            Masuk Sekarang
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-line text-center">
        <p class="text-xs text-mid">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-brand hover:underline ml-1" style="color:#E76F32;">Daftar Akun Baru</a>
        </p>
    </div>

    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.innerHTML = `<i data-lucide="${isPassword ? 'eye-off' : 'eye'}" class="w-4 h-4"></i>`;
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        }
    </script>
</x-guest-layout>
