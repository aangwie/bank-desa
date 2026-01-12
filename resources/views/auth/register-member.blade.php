<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Nasabah - LKD</title>
    @php
        $iconPath = 'storage/system/icon.png';
        $favicon = file_exists(public_path($iconPath)) ? asset($iconPath) . '?v=' . time() : asset('favicon.ico');
    @endphp
    <link rel="icon" href="{{ $favicon }}">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#0f172a] flex items-center justify-center min-h-screen p-4 py-8 md:py-12">
    <div class="w-full max-w-2xl">
        <div class="text-center mb-8 md:mb-10">
            <a href="/" class="inline-flex items-center justify-center w-14 h-14 md:w-16 md:h-16 bg-slate-800 rounded-2xl mb-4 hover:bg-slate-700 transition-colors">
                <svg class="w-7 h-7 md:w-8 md:h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
            </a>
            <h1 class="text-2xl md:text-3xl font-bold text-white tracking-tight">Pendaftaran Nasabah</h1>
            <p class="text-slate-400 mt-2 text-sm md:text-base">Bergabunglah dengan Layanan Keuangan Digital</p>
        </div>

        <div class="bg-[#1e293b] rounded-3xl p-6 md:p-8 shadow-2xl border border-slate-700/50 backdrop-blur-sm">
            @if ($errors->any())
                <div class="bg-red-500/10 border border-red-500/20 rounded-xl p-4 mb-6">
                    <ul class="list-disc list-inside text-sm text-red-400 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('public.register.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 md:space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">
                    <!-- Personal Info -->
                    <div class="col-span-1 lg:col-span-2">
                        <h3 class="text-white font-bold text-lg mb-4 border-b border-slate-700 pb-2">Informasi Pribadi</h3>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="w-full bg-[#0f172a] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">NIK (16 Digit)</label>
                        <input type="text" name="nik" value="{{ old('nik') }}" required minlength="16" maxlength="16"
                               class="w-full bg-[#0f172a] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full bg-[#0f172a] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">No. Handphone</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required
                               class="w-full bg-[#0f172a] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all">
                    </div>

                    <div class="col-span-1 lg:col-span-2">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Alamat Lengkap</label>
                        <textarea name="alamat" rows="2" required
                                  class="w-full bg-[#0f172a] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all">{{ old('alamat') }}</textarea>
                    </div>

                    <!-- Security & Verification -->
                    <div class="col-span-1 lg:col-span-2 mt-2">
                        <h3 class="text-white font-bold text-lg mb-4 border-b border-slate-700 pb-2">Keamanan & Verifikasi</h3>
                    </div>


                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Upload KTP (Max 500KB)</label>
                        <input type="file" name="ktp" required accept=".jpg,.jpeg,.png,.pdf"
                               class="w-full bg-[#0f172a] border border-slate-700 rounded-xl text-slate-400 file:mr-3 file:py-2 file:px-3 md:file:mr-4 md:file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition-all">
                        <p class="text-[10px] text-slate-500 mt-1">Format: JPG, JPEG, PNG, PDF.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Kata Sandi</label>
                        <input type="password" name="password" required minlength="8"
                               class="w-full bg-[#0f172a] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" required minlength="8"
                               class="w-full bg-[#0f172a] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all">
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-700/50 mt-6">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3.5 rounded-xl shadow-lg hover:shadow-blue-500/20 transition-all uppercase tracking-wider text-sm">
                        Daftar Sekarang
                    </button>
                    <p class="text-center text-slate-500 text-sm mt-4">
                        Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-400 hover:text-blue-300 font-bold transition-colors">Masuk disini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('success_register'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Pendaftaran Berhasil!',
                text: 'Terima kasih telah mendaftar. Data Anda sedang kami proses. Silakan tunggu persetujuan admin untuk dapat login.',
                icon: 'success',
                showCancelButton: true,
                confirmButtonText: 'Masuk / Login',
                cancelButtonText: 'Kembali ke Beranda',
                confirmButtonColor: '#3b82f6', // blue-500
                cancelButtonColor: '#64748b', // slate-500
                background: '#1e293b',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('login') }}";
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    window.location.href = "/";
                }
            });
        });
    </script>
    @endif
</body>
</html>
