@extends('layouts.app')

@section('title', 'Riwayat Simpanan - LKD')

@section('content')
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-white">Simpanan & Tabungan</h2>
            <p class="text-slate-400">Kelola simpanan wajib dan sukarela Anda.</p>
        </div>
        @if(!in_array(auth()->user()->role, ['nasabah', 'pengawas']))
            <button @click="$dispatch('open-modal', 'add-transaction')"
                class="px-5 py-2.5 bg-theme-primary hover:bg-theme-primary-hover text-white rounded-xl transition-all duration-200 flex items-center shadow-lg shadow-theme-primary/20">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Transaksi Baru
            </button>
        @endif
    </div>

    <!-- Stats Card -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div
            class="from-theme-primary to-theme-secondary bg-gradient-to-br rounded-3xl p-6 shadow-xl shadow-theme-primary/20 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-20">
                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-white/80 text-sm font-medium uppercase tracking-wider mb-1">Saldo Saat Ini</p>
            <h3 class="text-3xl font-bold text-white">Rp {{ number_format($totalSavings, 0, ',', '.') }}</h3>
        </div>
    </div>

    <!-- Transaction History -->
    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 overflow-hidden shadow-xl p-6">
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-white">Riwayat Transaksi</h3>
            <p class="text-xs text-slate-400 mt-1">Cari dan urutkan transaksi simpanan/penarikan Anda.</p>
        </div>

        <div class="overflow-x-auto">
            <table id="savingsTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-800/50 text-xs font-semibold text-slate-400 uppercase tracking-wider text-center">
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Nama User</th>
                        <th class="px-6 py-4">Pinjaman Ke</th>
                        <th class="px-6 py-4">Jenis</th>
                        <th class="px-6 py-4 text-right">Jumlah (Rp)</th>
                        <th class="px-6 py-4 text-right">Keterangan</th>
                        @if(auth()->user()->role !== 'pengawas')
                        <th class="px-6 py-4 text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50 text-sm">
                    @foreach($savings as $save)
                                <tr class="hover:bg-slate-800/30 transition-colors">
                                    <td class="px-6 py-4 text-slate-400">{{ $save->created_at->format('d M Y H:i') }}</td>
                                    <td class="px-6 py-4 text-slate-200">
                                        <div class="font-medium">{{ $save->user->name }}</div>
                                        <div class="text-[10px] text-slate-500 font-mono">{{ $save->user->kode }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-300">
                                        @if($save->loan_id)
                                            <span class="font-mono text-xs bg-slate-700/50 px-2 py-1 rounded">#{{ $save->loan_id }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg
                                            {{ $save->type === 'withdrawal' ? 'bg-red-400/10 text-red-400' :
                        ($save->type === 'mandatory' ? 'bg-blue-400/10 text-blue-400' : 'bg-green-400/10 text-green-400') }}">
                                            {{ strtoupper($save->type) }}
                                        </span>
                                    </td>
                                    <td
                                        class="px-6 py-4 text-right font-semibold {{ $save->type === 'withdrawal' ? 'text-red-400' : 'text-emerald-400' }}">
                                        {{ $save->type === 'withdrawal' ? '-' : '+' }} {{ number_format($save->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-400 italic text-xs truncate max-w-[200px]">
                                        {{ $save->description ?? '-' }}
                                    </td>
                                    @if(auth()->user()->role !== 'pengawas')
                                    <td class="px-6 py-4 text-right">
                                        @if(auth()->user()->role === 'admin')
                                            <form action="{{ route('savings.destroy', $save) }}" method="POST" class="inline"
                                                onsubmit="return confirmDelete(event, this)">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 text-slate-500 hover:text-red-400 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                    @endif
                                </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- Withdrawal History -->
    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 overflow-hidden shadow-xl p-6 mt-6">
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-white">Riwayat Pengajuan Pencairan</h3>
            <p class="text-xs text-slate-400 mt-1">Status pengajuan pencairan saldo tabungan Anda.</p>
        </div>

        <div class="overflow-x-auto">
            <table id="withdrawalsTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-800/50 text-xs font-semibold text-slate-400 uppercase tracking-wider text-center">
                        <th class="px-6 py-4">Tanggal</th>
                        @if(auth()->user()->role !== 'nasabah')
                        <th class="px-6 py-4">Nasabah</th>
                        @endif
                        <th class="px-6 py-4 text-right">Jumlah (Rp)</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50 text-sm">
                    @foreach($withdrawalRequests as $request)
                    <tr class="hover:bg-slate-800/30 transition-colors">
                        <td class="px-6 py-4 text-slate-400">{{ $request->created_at->format('d M Y H:i') }}</td>
                        @if(auth()->user()->role !== 'nasabah')
                        <td class="px-6 py-4 text-slate-200">
                            <div class="font-medium">{{ $request->user->name }}</div>
                            <div class="text-[10px] text-slate-500 font-mono">{{ $request->user->kode }}</div>
                        </td>
                        @endif
                        <td class="px-6 py-4 text-right font-semibold text-slate-200">
                            Rp {{ number_format($request->amount, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($request->status == 'pending')
                                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg bg-yellow-400/10 text-yellow-400">
                                    Pending
                                </span>
                            @elseif($request->status == 'approved')
                                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg bg-green-400/10 text-green-400">
                                    Disetujui
                                </span>
                            @elseif($request->status == 'rejected')
                                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg bg-red-400/10 text-red-400">
                                    Ditolak
                                </span>
                            @else
                                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg bg-slate-400/10 text-slate-400">
                                    {{ ucfirst($request->status) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-400 text-xs italic">
                            {{ $request->admin_note ?? '-' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Logic (Alpine.js) -->
    <div x-data="{ showModal: false }" @open-modal.window="if($event.detail === 'add-transaction') showModal = true"
        x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="showModal = false"></div>

        <div class="relative bg-[#1e293b] rounded-3xl border border-slate-700/50 w-full max-w-lg shadow-2xl overflow-hidden"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100">
            <div class="p-6 border-b border-slate-700/50 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-white">Catat Transaksi</h3>
                <button @click="showModal = false" class="text-slate-400 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('savings.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Pilih Anggota</label>
                    <select name="user_id" required
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-theme-primary/50">
                        <option value="">-- Pilih Anggota --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->kode }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Jenis</label>
                        <select name="type" required
                            class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-theme-primary/50">
                            <option value="mandatory">Wajib</option>
                            <option value="voluntary">Sukarela</option>
                            <option value="mitigation">Mitigasi</option>
                            <option value="withdrawal">Penarikan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Jumlah (Rp)</label>
                        <input type="number" name="amount" required step="1"
                            class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-theme-primary/50"
                            placeholder="contoh: 50000">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Keterangan</label>
                    <textarea name="description" rows="2"
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-theme-primary/50"
                        placeholder="Catatan opsional..."></textarea>
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <button type="button" @click="showModal = false"
                        class="px-6 py-2.5 text-slate-400 hover:text-white transition-colors">Batal</button>
                    <button type="submit"
                        class="px-8 py-2.5 bg-theme-primary hover:bg-theme-primary-hover text-white font-semibold rounded-xl transition-all shadow-lg shadow-theme-primary/20">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                var tableConfig = {
                    responsive: true,
                    language: {
                        search: "Cari:",
                        lengthMenu: "Tampilkan _MENU_ data per halaman",
                        zeroRecords: "Data tidak ditemukan",
                        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                        infoEmpty: "Tidak ada data yang tersedia",
                        infoFiltered: "(difilter dari _MAX_ total data)",
                        paginate: {
                            first: "Pertama",
                            last: "Terakhir",
                            next: "Selanjutnya",
                            previous: "Sebelumnya"
                        }
                    },
                    order: [[0, 'desc']] // Sort by first column (Date) descending by default
                };
                
                $('#savingsTable').DataTable(tableConfig);
                $('#withdrawalsTable').DataTable(tableConfig);
            });

            function confirmDelete(e, form) {
                e.preventDefault();
                Swal.fire({
                    title: 'Hapus transaksi?',
                    text: "Tindakan ini tidak dapat dibatalkan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: 'var(--primary)',
                    cancelButtonColor: '#ef4444',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    background: '#1e293b',
                    color: '#f1f5f9'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                })
            }
        </script>
    @endpush
@endsection