@extends('layouts.public')

@section('title', 'Pembayaran — ' . $order->order_code . ' — Jakarta Wisata')

@section('content')

{{-- Breadcrumb --}}
<div class="border-b border-line py-3.5 bg-surface">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 flex items-center justify-between text-xs text-mid">
        <nav class="flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-dark transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('orders.index') }}" class="hover:text-dark transition">Pesanan Saya</a>
            <span>/</span>
            <a href="{{ route('orders.show', $order->id) }}" class="hover:text-dark transition">{{ $order->order_code }}</a>
            <span>/</span>
            <span class="text-dark font-semibold">Pembayaran</span>
        </nav>
        <a href="{{ route('orders.show', $order->id) }}" class="hidden sm:flex items-center gap-1.5 font-semibold hover:text-dark transition">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Detail Pesanan
        </a>
    </div>
</div>

<section class="py-10 lg:py-14 bg-surface min-h-[calc(100vh-200px)]">
    <div class="max-w-5xl mx-auto px-5 sm:px-8">

        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-dark tracking-tight">Transfer Bank</h1>
            <p class="text-sm text-mid mt-1">Selesaikan pembayaran Anda dengan mentransfer ke rekening di bawah ini lalu unggah bukti transfer.</p>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="mb-6 flex items-start gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0 mt-0.5 text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('info'))
            <div class="mb-6 flex items-start gap-3 p-4 bg-blue-50 border border-blue-200 text-blue-800 text-sm">
                <i data-lucide="info" class="w-5 h-5 shrink-0 mt-0.5 text-blue-600"></i>
                <span>{{ session('info') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 flex items-start gap-3 p-4 bg-red-50 border border-red-200 text-red-800 text-sm">
                <i data-lucide="alert-circle" class="w-5 h-5 shrink-0 mt-0.5 text-red-600"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

            {{-- LEFT: Bank Info + Upload Form --}}
            <div class="lg:col-span-3 space-y-5">

                {{-- Bank Account Card --}}
                <div class="bg-white border border-line shadow-sm">
                    <div class="px-6 py-4 border-b border-line flex items-center gap-2">
                        <i data-lucide="landmark" class="w-4 h-4 text-brand"></i>
                        <h2 class="text-sm font-extrabold text-dark uppercase tracking-widest">Informasi Rekening Tujuan</h2>
                    </div>
                    <div class="p-6 space-y-5">

                        {{-- Bank Name --}}
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-1">Nama Bank</span>
                            <p class="text-base font-extrabold text-dark">{{ $bankName }}</p>
                        </div>

                        {{-- Account Number --}}
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-1">Nomor Rekening</span>
                            <div class="flex items-center gap-3">
                                <span id="accountNumber" class="text-2xl font-extrabold text-dark tracking-widest font-mono">{{ $bankAccount }}</span>
                                <button type="button" id="copyBtn"
                                        onclick="copyAccountNumber()"
                                        class="flex items-center gap-1.5 px-3 py-1.5 border border-line bg-surface text-xs font-semibold text-mid hover:bg-brand hover:text-white hover:border-brand transition">
                                    <i data-lucide="copy" class="w-3.5 h-3.5" id="copyIcon"></i>
                                    <span id="copyText">Salin</span>
                                </button>
                            </div>
                        </div>

                        {{-- Account Holder --}}
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-mid block mb-1">Atas Nama</span>
                            <p class="text-sm font-bold text-dark">{{ $bankHolder }}</p>
                        </div>

                        {{-- Total --}}
                        <div class="p-4 bg-brand-light border border-brand/20">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-brand block mb-1">Total yang Harus Ditransfer</span>
                            <p class="text-3xl font-extrabold text-dark font-mono">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                            <p class="text-xs text-mid mt-1">Pastikan nominal transfer sesuai dengan tagihan di atas.</p>
                        </div>

                        {{-- Transfer Guide --}}
                        <div class="space-y-2 text-xs text-mid leading-relaxed">
                            <p class="font-bold text-dark text-sm">Petunjuk Pembayaran:</p>
                            <ol class="list-decimal list-inside space-y-1.5">
                                <li>Buka aplikasi mobile banking atau ATM Anda.</li>
                                <li>Pilih menu Transfer Antar Bank atau Transfer Ke {{ $bankName }}.</li>
                                <li>Masukkan nomor rekening tujuan <strong class="text-dark">{{ $bankAccount }}</strong>.</li>
                                <li>Masukkan nominal transfer sesuai tagihan: <strong class="text-dark">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>.</li>
                                <li>Konfirmasi dan selesaikan transfer.</li>
                                <li>Simpan bukti transfer berupa tangkapan layar atau foto struk.</li>
                                <li>Unggah bukti transfer menggunakan form di bawah ini.</li>
                            </ol>
                        </div>
                    </div>
                </div>

                {{-- Upload Form --}}
                <div class="bg-white border border-line shadow-sm">
                    <div class="px-6 py-4 border-b border-line flex items-center gap-2">
                        <i data-lucide="upload" class="w-4 h-4 text-brand"></i>
                        <h2 class="text-sm font-extrabold text-dark uppercase tracking-widest">Upload Bukti Pembayaran</h2>
                    </div>
                    <div class="p-6">

                        @if($alreadyUploaded)
                            {{-- Sudah Upload dan pending/approved --}}
                            @if($payment->payment_status === 'approved')
                                <div class="p-5 bg-emerald-50 border border-emerald-200 space-y-3">
                                    <div class="flex items-center gap-2 text-emerald-800 font-bold text-sm">
                                        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600"></i>
                                        Pembayaran Telah Disetujui
                                    </div>
                                    <p class="text-xs text-emerald-700">
                                        Pembayaran Anda telah diverifikasi dan disetujui oleh admin.
                                        E-tiket Anda sudah siap.
                                    </p>
                                    <a href="{{ route('eticket.show', $order->id) }}"
                                       class="inline-flex items-center gap-2 btn-primary text-xs">
                                        <i data-lucide="ticket" class="w-3.5 h-3.5"></i>
                                        Lihat E-Tiket Saya
                                    </a>
                                </div>
                            @else
                                {{-- Pending --}}
                                <div class="p-5 bg-emerald-50 border border-emerald-200 space-y-3">
                                    <div class="flex items-center gap-2 text-emerald-800 font-bold text-sm">
                                        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600"></i>
                                        Bukti Pembayaran Sudah Diunggah
                                    </div>
                                    <p class="text-xs text-emerald-700">
                                        Bukti pembayaran Anda sudah diterima dan sedang dalam proses verifikasi admin.
                                        Waktu unggah: {{ $payment->uploaded_at?->format('d M Y, H:i') }} WIB.
                                    </p>
                                    <div class="mt-3">
                                        <a href="{{ Storage::disk('public')->url($payment->proof_of_payment) }}"
                                           target="_blank"
                                           class="inline-flex items-center gap-2 text-xs font-semibold text-brand hover:underline">
                                            <i data-lucide="eye" class="w-3.5 h-3.5"></i> Lihat Bukti yang Diunggah
                                        </a>
                                    </div>
                                    <div class="mt-2">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 border text-xs font-bold {{ $payment->status_color }}">
                                            {{ $payment->status_label }}
                                        </span>
                                    </div>
                                </div>
                            @endif

                        @elseif($payment && $payment->payment_status === 'rejected')
                            {{-- Ditolak — tampilkan alasan dan form upload ulang --}}
                            <div class="p-4 bg-red-50 border border-red-200 space-y-2 mb-5">
                                <div class="flex items-center gap-2 text-red-800 font-bold text-sm">
                                    <i data-lucide="x-circle" class="w-5 h-5 text-red-600"></i>
                                    Bukti Pembayaran Ditolak
                                </div>
                                @if($payment->rejection_note)
                                    <p class="text-xs text-red-700">
                                        <strong>Alasan:</strong> {{ $payment->rejection_note }}
                                    </p>
                                @endif
                                <p class="text-xs text-red-700">Silakan unggah ulang bukti pembayaran yang valid.</p>
                            </div>

                            {{-- Form Upload Ulang --}}
                            <form action="{{ route('payment.upload', $order->id) }}"
                                  method="POST"
                                  enctype="multipart/form-data"
                                  class="space-y-5">
                                @csrf

                                <div>
                                    <label class="block text-xs font-bold text-dark uppercase tracking-wider mb-2">
                                        Upload Ulang Bukti Transfer <span class="text-red-500">*</span>
                                    </label>

                                    <div id="previewWrapper" class="hidden mb-3 border border-line bg-surface p-3 relative">
                                        <img id="previewImg" src="" alt="Preview bukti" class="max-h-56 w-full object-contain">
                                        <button type="button" onclick="clearPreview()"
                                                class="absolute top-2 right-2 w-6 h-6 bg-dark/60 text-white flex items-center justify-center hover:bg-dark transition">
                                            <i data-lucide="x" class="w-3 h-3"></i>
                                        </button>
                                    </div>

                                    <div id="dropZone"
                                         class="border-2 border-dashed border-line bg-surface p-8 text-center cursor-pointer hover:border-brand hover:bg-brand-light transition"
                                         onclick="document.getElementById('proofFile').click()">
                                        <i data-lucide="image-plus" class="w-8 h-8 text-mid mx-auto mb-2"></i>
                                        <p class="text-xs font-semibold text-dark">Klik untuk pilih gambar</p>
                                        <p class="text-[11px] text-mid mt-1">JPG, JPEG, PNG, WEBP · Maks 2 MB</p>
                                    </div>

                                    <input type="file" id="proofFile" name="proof"
                                           accept=".jpg,.jpeg,.png,.webp" class="hidden"
                                           onchange="previewFile(this)">

                                    @error('proof')
                                        <p class="text-red-600 text-xs mt-1.5 font-semibold">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="pt-2 border-t border-line">
                                    <button type="submit" class="btn-primary w-full justify-center py-3 text-sm font-bold">
                                        <i data-lucide="upload" class="w-4 h-4"></i>
                                        Upload Ulang Bukti Pembayaran
                                    </button>
                                </div>
                            </form>

                        @else
                            {{-- Form Upload Baru --}}
                            <form action="{{ route('payment.upload', $order->id) }}"
                                  method="POST"
                                  enctype="multipart/form-data"
                                  class="space-y-5">
                                @csrf

                                {{-- Drop/Select area --}}
                                <div>
                                    <label class="block text-xs font-bold text-dark uppercase tracking-wider mb-2">
                                        Bukti Transfer <span class="text-red-500">*</span>
                                    </label>

                                    {{-- Preview area (hidden by default) --}}
                                    <div id="previewWrapper" class="hidden mb-3 border border-line bg-surface p-3 relative">
                                        <img id="previewImg" src="" alt="Preview bukti" class="max-h-56 w-full object-contain">
                                        <button type="button" onclick="clearPreview()"
                                                class="absolute top-2 right-2 w-6 h-6 bg-dark/60 text-white flex items-center justify-center hover:bg-dark transition">
                                            <i data-lucide="x" class="w-3 h-3"></i>
                                        </button>
                                    </div>

                                    <div id="dropZone"
                                         class="border-2 border-dashed border-line bg-surface p-8 text-center cursor-pointer hover:border-brand hover:bg-brand-light transition"
                                         onclick="document.getElementById('proofFile').click()">
                                        <i data-lucide="image-plus" class="w-8 h-8 text-mid mx-auto mb-2"></i>
                                        <p class="text-xs font-semibold text-dark">Klik untuk pilih gambar</p>
                                        <p class="text-[11px] text-mid mt-1">JPG, JPEG, PNG, WEBP · Maks 2 MB</p>
                                    </div>

                                    <input type="file"
                                           id="proofFile"
                                           name="proof"
                                           accept=".jpg,.jpeg,.png,.webp"
                                           class="hidden"
                                           onchange="previewFile(this)">

                                    @error('proof')
                                        <p class="text-red-600 text-xs mt-1.5 font-semibold">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="pt-2 border-t border-line">
                                    <button type="submit"
                                            class="btn-primary w-full justify-center py-3 text-sm font-bold">
                                        <i data-lucide="send" class="w-4 h-4"></i>
                                        Kirim Bukti Pembayaran
                                    </button>
                                    <p class="text-[11px] text-mid text-center mt-2">
                                        Dengan mengirim, Anda menyatakan bahwa bukti transfer yang diunggah adalah asli dan benar.
                                    </p>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>

            </div>

            {{-- RIGHT: Order Summary --}}
            <div class="lg:col-span-2 space-y-5">

                {{-- Destination Card --}}
                <div class="bg-white border border-line shadow-sm overflow-hidden">
                    @if($order->destination?->image)
                        <img src="{{ asset('storage/' . $order->destination->image) }}"
                             alt="{{ $order->destination->name }}"
                             class="w-full h-36 object-cover">
                    @else
                        <div class="w-full h-36 bg-surface flex items-center justify-center">
                            <i data-lucide="image-off" class="w-8 h-8 text-mid"></i>
                        </div>
                    @endif
                    <div class="p-4 space-y-1">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-brand">{{ $order->destination?->category?->name }}</span>
                        <h3 class="font-extrabold text-dark text-base leading-tight">{{ $order->destination?->name }}</h3>
                        <p class="text-xs text-mid flex items-center gap-1">
                            <i data-lucide="map-pin" class="w-3 h-3 shrink-0"></i>
                            {{ Str::limit($order->destination?->address, 60) }}
                        </p>
                    </div>
                </div>

                {{-- Order Summary Card --}}
                <div class="bg-white border border-line shadow-sm">
                    <div class="px-5 py-3.5 border-b border-line flex items-center gap-2">
                        <i data-lucide="receipt" class="w-4 h-4 text-brand"></i>
                        <h2 class="text-xs font-extrabold text-dark uppercase tracking-widest">Ringkasan Pesanan</h2>
                    </div>
                    <div class="p-5 space-y-4 text-sm">

                        <div class="space-y-2.5 text-xs">
                            <div class="flex justify-between">
                                <span class="text-mid font-semibold">Nomor Pesanan</span>
                                <span class="font-extrabold text-dark font-mono">{{ $order->order_code }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-mid font-semibold">Nama Pemesan</span>
                                <span class="font-bold text-dark">{{ $order->customer_name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-mid font-semibold">Tanggal Kunjungan</span>
                                <span class="font-bold text-dark">
                                    {{ \Carbon\Carbon::parse($order->visit_date)->isoFormat('D MMM Y') }}
                                </span>
                            </div>
                        </div>

                        <div class="border-t border-line pt-3 space-y-2">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-mid">Rincian Tiket</p>
                            @foreach($order->orderDetails as $detail)
                                <div class="flex justify-between text-xs">
                                    <span class="text-dark font-semibold">
                                        Tiket {{ ucfirst($detail->ticket?->ticket_type) }}
                                        <span class="text-mid font-normal">× {{ $detail->quantity }}</span>
                                    </span>
                                    <span class="font-bold text-dark font-mono">
                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-t-2 border-dark pt-3 flex justify-between items-center">
                            <span class="text-xs font-extrabold text-dark uppercase">Total</span>
                            <span class="text-lg font-extrabold text-brand font-mono">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </span>
                        </div>

                    </div>
                </div>

                {{-- Help Note --}}
                <div class="p-4 bg-amber-50 border border-amber-200 text-xs text-amber-800 space-y-1.5">
                    <div class="flex items-center gap-1.5 font-bold">
                        <i data-lucide="help-circle" class="w-4 h-4 text-amber-600"></i>
                        Butuh Bantuan?
                    </div>
                    <p class="leading-relaxed">
                        Jika ada kendala dalam proses pembayaran, hubungi kami melalui halaman kontak atau email resmi Jakarta Wisata.
                    </p>
                </div>

            </div>

        </div>

    </div>
</section>

@push('scripts')
<script>
    function copyAccountNumber() {
        const number = document.getElementById('accountNumber').innerText.trim();
        navigator.clipboard.writeText(number).then(() => {
            const btn  = document.getElementById('copyBtn');
            const text = document.getElementById('copyText');
            const icon = document.getElementById('copyIcon');
            text.textContent = 'Tersalin!';
            btn.classList.add('bg-brand', 'text-white', 'border-brand');
            setTimeout(() => {
                text.textContent = 'Salin';
                btn.classList.remove('bg-brand', 'text-white', 'border-brand');
                lucide.createIcons();
            }, 2000);
        });
    }

    function previewFile(input) {
        const file = input.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('previewWrapper').classList.remove('hidden');
            document.getElementById('dropZone').classList.add('hidden');
            lucide.createIcons();
        };
        reader.readAsDataURL(file);
    }

    function clearPreview() {
        document.getElementById('previewImg').src = '';
        document.getElementById('previewWrapper').classList.add('hidden');
        document.getElementById('dropZone').classList.remove('hidden');
        document.getElementById('proofFile').value = '';
        lucide.createIcons();
    }
</script>
@endpush

@endsection
