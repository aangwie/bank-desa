@extends('layouts.app')

@section('title', 'Backup & Restore Database')

@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">Backup & Restore Database</h2>
        <p class="text-slate-400">Kelola cadangan data sistem untuk keamanan.</p>
    </div>

    @if (session('success'))
        <div class="bg-green-500/10 border border-green-500/50 text-green-400 p-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-500/10 border border-red-500/50 text-red-400 p-4 rounded-xl mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Backup Section -->
        <div class="bg-[#1e293b] p-6 rounded-3xl border border-slate-700/50 shadow-xl">
            <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Backup Database
            </h3>
            <p class="text-slate-400 text-sm mb-6">
                Unduh salinan database SQL lengkap saat ini. File ini dapat digunakan untuk memulihkan sistem jika terjadi
                kesalahan.
            </p>

            <form action="{{ route('admin.system.backup.store') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl transition-all shadow-lg hover:shadow-blue-500/20 flex justify-center items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    Download Backup (.sql)
                </button>
            </form>
        </div>

        <!-- Restore Section -->
        <div class="bg-[#1e293b] p-6 rounded-3xl border border-slate-700/50 shadow-xl">
            <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Restore Database
            </h3>
            <p class="text-slate-400 text-sm mb-6">
                Pulihkan database dari file backup (.sql). <span class="text-red-400 font-bold">PERINGATAN:</span> Tindakan
                ini akan menimpa seluruh data saat ini.
            </p>

            <form action="{{ route('admin.system.backup.restore') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-400 mb-2">File Backup (.sql)</label>
                    <input type="file" name="backup_file" accept=".sql" required
                        class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-2 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-500/10 file:text-blue-400 hover:file:bg-blue-500/20">
                </div>

                <button type="submit"
                    onclick="return confirm('APAKAH ANDA YAKIN? Data saat ini akan hilang dan digantikan dengan data dari backup.')"
                    class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-4 rounded-xl transition-all shadow-lg hover:shadow-emerald-500/20 flex justify-center items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Restore Database
                </button>
            </form>
        </div>

        <!-- Reset Database Section -->
        <div class="bg-[#1e293b] p-6 rounded-3xl border border-red-500/30 shadow-xl">
            <h3 class="text-xl font-bold text-red-500 mb-4 flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Reset Database
            </h3>
            <p class="text-slate-400 text-sm mb-4">
                Hapus data database sesuai mode yang dipilih.
                <br>
                <span class="text-red-500 font-bold uppercase">PERHATIAN: TINDAKAN INI TIDAK DAPAT DIBATALKAN!</span>
            </p>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-400 mb-2">Mode Reset</label>
                <select id="resetModeSelect"
                    class="w-full bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all">
                    <option value="except_users">Hapus Semua Data Kecuali Users</option>
                    <option value="all">Hapus Semua Data (Termasuk Users)</option>
                </select>
                <p id="resetModeHint" class="text-xs text-slate-500 mt-2">
                    Data transaksi & siswa akan dihapus, akun admin tetap dipertahankan.
                </p>
            </div>

            <button type="button" id="resetDatabaseBtn"
                class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-xl transition-all shadow-lg hover:shadow-red-500/20 flex justify-center items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Reset Database
            </button>

            <!-- Hidden form for reset -->
            <form id="resetForm" action="{{ route('admin.system.backup.reset') }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="admin_password" id="adminPasswordInput">
                <input type="hidden" name="reset_mode" id="resetModeInput" value="except_users">
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Update hint text when mode changes
        document.getElementById('resetModeSelect').addEventListener('change', function () {
            const hint = document.getElementById('resetModeHint');
            if (this.value === 'all') {
                hint.textContent = 'SEMUA data akan dihapus termasuk akun User. Anda akan otomatis logout.';
                hint.classList.remove('text-slate-500');
                hint.classList.add('text-red-400');
            } else {
                hint.textContent = 'Data transaksi & siswa akan dihapus, akun admin tetap dipertahankan.';
                hint.classList.remove('text-red-400');
                hint.classList.add('text-slate-500');
            }
        });

        document.getElementById('resetDatabaseBtn').addEventListener('click', function () {
            const mode = document.getElementById('resetModeSelect').value;
            const isAll = mode === 'all';
            const modeLabel = isAll
                ? '<strong class="text-red-500">SEMUA DATA (termasuk Users)</strong>'
                : '<strong>semua data kecuali Users</strong>';

            Swal.fire({
                title: 'Reset Database',
                html: `
                        <p class="text-sm mb-4">Anda akan menghapus ${modeLabel}.</p>
                        ${isAll ? '<p class="text-red-500 font-bold text-sm mb-4">⚠ ANDA AKAN LOGOUT SETELAH RESET!</p>' : ''}
                        <p class="text-red-500 font-bold text-sm mb-4">TINDAKAN INI TIDAK DAPAT DIBATALKAN!</p>
                        <p class="text-sm mb-2">Masukkan Password Admin untuk konfirmasi:</p>
                    `,
                input: 'password',
                inputPlaceholder: 'Password Admin',
                inputAttributes: {
                    autocapitalize: 'off',
                    autocorrect: 'off'
                },
                showCancelButton: true,
                confirmButtonText: isAll ? '⚠ Ya, Hapus Semua' : 'Ya, Reset Sekarang',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#475569',
                background: '#1e293b',
                color: '#f1f5f9',
                customClass: {
                    input: 'swal2-input-dark'
                },
                preConfirm: (password) => {
                    if (!password) {
                        Swal.showValidationMessage('Password Admin wajib diisi!');
                        return false;
                    }
                    return password;
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    document.getElementById('adminPasswordInput').value = result.value;
                    document.getElementById('resetModeInput').value = mode;
                    document.getElementById('resetForm').submit();
                }
            });
        });
    </script>
    <style>
        .swal2-input-dark {
            background-color: #334155 !important;
            border-color: #475569 !important;
            color: #f1f5f9 !important;
        }

        .swal2-input-dark::placeholder {
            color: #94a3b8 !important;
        }
    </style>
@endpush