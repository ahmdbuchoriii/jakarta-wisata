<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-extrabold text-dark tracking-tight">Daftar Akun Baru</h1>
        <p class="text-xs text-mid mt-1">Lengkapi data diri untuk membuat akun.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="block text-xs font-bold text-dark mb-1.5">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   required autofocus autocomplete="name" placeholder="Contoh: Budi Santoso"
                   class="w-full px-4 py-3 border @error('name') border-red-400 @else border-line @enderror bg-surface text-sm text-dark placeholder-mid focus:border-dark transition">
            @error('name')
                <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-bold text-dark mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   required autocomplete="username" placeholder="nama@email.com"
                   class="w-full px-4 py-3 border @error('email') border-red-400 @else border-line @enderror bg-surface text-sm text-dark placeholder-mid focus:border-dark transition">
            @error('email')
                <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="block text-xs font-bold text-dark mb-1.5">
                Nomor Telepon <span class="text-mid font-normal">(opsional)</span>
            </label>
            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}"
                   placeholder="08123456789"
                   class="w-full px-4 py-3 border @error('phone') border-red-400 @else border-line @enderror bg-surface text-sm text-dark placeholder-mid focus:border-dark transition">
            @error('phone')
                <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-bold text-dark mb-1.5">Kata Sandi</label>
            <div class="relative">
                <input id="password" type="password" name="password"
                       required autocomplete="new-password" placeholder="Minimal 8 karakter"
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

        <div>
            <label for="password_confirmation" class="block text-xs font-bold text-dark mb-1.5">Konfirmasi Kata Sandi</label>
            <div class="relative">
                <input id="password_confirmation" type="password" name="password_confirmation"
                       required autocomplete="new-password" placeholder="Ulangi kata sandi"
                       class="w-full pl-4 pr-11 py-3 border @error('password_confirmation') border-red-400 @else border-line @enderror bg-surface text-sm text-dark placeholder-mid focus:border-dark transition">
                <button type="button" onclick="togglePasswordVisibility('password_confirmation', this)"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-mid hover:text-dark p-1 focus:outline-none"
                        title="Tampilkan / sembunyikan kata sandi" aria-label="Toggle password visibility">
                    <i data-lucide="eye" class="w-4 h-4"></i>
                </button>
            </div>
            @error('password_confirmation')
                <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                class="w-full py-3.5 bg-brand text-white text-sm font-bold hover:bg-orange-700 transition" style="background-color:#E76F32;">
            Daftar Sekarang
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-line text-center">
        <p class="text-xs text-mid">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-brand hover:underline ml-1" style="color:#E76F32;">Masuk di Sini</a>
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
