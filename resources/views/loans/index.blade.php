@extends('layouts.app')

@section('title', 'Kelola Pinjaman - LKD')

@section('content')
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-white">Pinjaman & Kredit</h2>
            <p class="text-slate-400">Ajukan dan kelola pengajuan pinjaman Anda.</p>
        </div>
        @if(auth()->user()->role === 'nasabah')
            @if(!$hasActiveLoan)
                <button @click="$dispatch('open-modal', 'apply-loan')"
                    class="px-5 py-2.5 bg-theme-primary hover:bg-theme-primary-hover text-white rounded-xl transition-all duration-200 flex items-center shadow-lg shadow-theme-primary/20">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Ajukan Pinjaman
                </button>
            @else
                <div class="px-5 py-2.5 bg-slate-700/50 text-slate-400 rounded-xl flex items-center border border-slate-600/50 cursor-not-allowed" title="Anda memiliki pinjaman aktif">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    Pinjaman Aktif
                </div>
            @endif
        @elseif(in_array(auth()->user()->role, ['admin', 'pengelola']))
            <button @click="$dispatch('open-modal', 'apply-loan-staff')"
                class="px-5 py-2.5 bg-theme-primary hover:bg-theme-primary-hover text-white rounded-xl transition-all duration-200 flex items-center shadow-lg shadow-theme-primary/20">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Ajukan Pinjaman Nasabah
            </button>
        @endif
    </div>

    @if(in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas']))
    <!-- Total Piutang Card -->
    <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-gradient-to-br from-red-500/20 to-orange-500/20 border border-red-500/30 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-red-300 uppercase tracking-wider">Total Piutang Aktif</p>
                    <p class="text-3xl font-bold text-white mt-2">Rp {{ number_format($totalPiutang ?? 0, 0, ',', '.') }}</p>
                    <p class="text-xs text-slate-400 mt-1">Sisa angsuran yang belum dibayar</p>
                </div>
                <div class="p-4 bg-red-500/20 rounded-xl">
                    <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-slate-800/50 border border-slate-700/50 rounded-2xl p-6 flex items-center justify-center">
            <a href="{{ route('loans.export') }}" 
               class="flex items-center gap-3 px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl transition-all shadow-lg shadow-emerald-600/20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Download Detail Piutang Aktif (Excel)
            </a>
        </div>
    </div>
    @endif

    <!-- Loans Table -->
    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 overflow-hidden shadow-xl p-6">
        <div class="overflow-x-auto">
            <table id="loansTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-800/50 text-xs font-semibold text-slate-400 uppercase tracking-wider">
                        <th class="px-6 py-4">Peminjam</th>
                        <th class="px-6 py-4 text-right">Jumlah</th>
                        @if(in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas']))
                        <th class="px-6 py-4 text-center">Bunga & Simpanan</th>
                        @endif
                        <th class="px-6 py-4 text-center">Durasi</th>
                        <th class="px-6 py-4">Status</th>
                        @if(in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas']))
                        <th class="px-6 py-4 text-right">Sisa Pinjaman</th>
                        @endif
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50 text-sm">
                    @foreach($loans as $loan)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="px-6 py-4">
                                <p class="text-white font-medium">{{ $loan->user->name }}</p>
                                <p class="text-[10px] text-slate-500">{{ $loan->created_at->format('d M Y') }}</p>
                            </td>
                            <td class="px-6 py-4 text-right font-semibold text-slate-200">
                                <span class="text-[10px] text-slate-500 mr-1">Rp</span>{{ number_format($loan->amount, 0, ',', '.') }}
                            </td>
                            @if(in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas']))
                            <td class="px-6 py-4 text-center">
                                <div class="flex flex-col items-center">
                                    <span class="text-xs text-theme-primary font-bold">{{ number_format($loan->interest_rate, 1) }}%</span>
                                    <span class="text-[9px] text-emerald-500 font-bold">{{ number_format($loan->savings_rate, 1) }}%</span>
                                </div>
                            </td>
                            @endif
                            <td class="px-6 py-4 text-center text-slate-400 font-medium">{{ $loan->duration }} Bln</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-tight rounded-md
                                    {{ $loan->status === 'active' ? 'bg-green-600/20 text-green-400' : ($loan->status === 'paid' ? 'bg-blue-600/20 text-blue-400' : 'bg-slate-700 text-slate-400') }}">
                                    {{ $loan->status === 'pending' ? 'MENUNGGU' : ($loan->status === 'approved' ? 'DISETUJUI' : ($loan->status === 'active' ? 'AKTIF' : ($loan->status === 'paid' ? 'LUNAS' : 'DITOLAK'))) }}
                                </span>
                            </td>
                            @if(in_array(auth()->user()->role, ['admin', 'pengelola', 'pengawas']))
                            <td class="px-6 py-4 text-right font-bold {{ $loan->status === 'active' ? 'text-red-400' : ($loan->status === 'paid' ? 'text-blue-400' : 'text-slate-500') }}">
                                @if($loan->status === 'active')
                                    <span class="text-[10px] mr-1 opacity-50 font-normal">Rp</span>{{ number_format($loan->installments->where('status', 'unpaid')->sum('total_amount'), 0, ',', '.') }}
                                @elseif($loan->status === 'paid')
                                    LUNAS
                                @else
                                    -
                                @endif
                            </td>
                            @endif
                            <td class="px-6 py-4 text-right space-x-1.5 flex justify-end">
                                <a href="{{ route('loans.show', $loan) }}"
                                    class="p-2 bg-slate-700/50 hover:bg-slate-700 text-slate-300 rounded-lg transition-colors group relative"
                                    title="Lihat Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>

                                @if(in_array(auth()->user()->role, ['admin', 'pengelola']))
                                    @if($loan->status === 'pending')
                                        <div x-data="{ showApprove: false }">
                                            <button @click="showApprove = true"
                                                class="p-2 bg-theme-primary/20 hover:bg-theme-primary text-theme-primary hover:text-white rounded-lg transition-all border border-theme-primary/30 group relative"
                                                title="Setujui">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>

                                            <!-- Approval Modal -->
                                            <div x-show="showApprove" x-cloak
                                                class="fixed inset-0 z-[60] flex items-center justify-center p-4">
                                                <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="showApprove = false">
                                                </div>
                                                <div class="relative bg-[#1e293b] rounded-3xl border border-slate-700/50 w-full max-w-sm shadow-2xl overflow-hidden text-left"
                                                    x-transition:enter="transition ease-out duration-300"
                                                    x-transition:enter-start="opacity-0 scale-95"
                                                    x-transition:enter-end="opacity-100 scale-100">
                                                    <div class="p-6 border-b border-slate-700/50">
                                                        <h3 class="text-lg font-semibold text-white">Atur Suku Bunga</h3>
                                                    </div>
                                                    <form action="{{ route('loans.approve', $loan) }}" method="POST"
                                                        class="p-6 space-y-4">
                                                        @csrf
                                                        <div>
                                                            <label class="block text-xs font-medium text-slate-400 uppercase mb-1">Bunga
                                                                Pinjaman (%)</label>
                                                            <input type="number" name="interest_rate"
                                                                value="{{ $loan->interest_rate }}" step="0.1" required
                                                                class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white focus:ring-2 focus:ring-theme-primary/50 outline-none" readonly>
                                                        </div>
                                                        <div>
                                                            <label
                                                                class="block text-xs font-medium text-slate-400 uppercase mb-1">Simpanan
                                                                Wajib (%)</label>
                                                            <input type="number" name="savings_rate"
                                                                value="{{ $loan->savings_rate }}" step="0.1" required
                                                                class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white focus:ring-2 focus:ring-theme-primary/50 outline-none" readonly>
                                                        </div>
                                                        <div class="pt-2 flex gap-3">
                                                            <button type="button" @click="showApprove = false"
                                                                class="flex-1 px-4 py-2 text-slate-400 hover:text-white transition-colors text-sm">Batal</button>
                                                            <button type="submit"
                                                                class="flex-1 px-4 py-2 bg-theme-primary hover:bg-theme-primary-hover text-white font-semibold rounded-xl transition-all shadow-lg shadow-theme-primary/20 text-sm">Setujui</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            <!-- Rejection Modal -->
                                            <div x-data="{ showReject: false }">
                                                <button @click="showReject = true"
                                                    class="p-2 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white rounded-lg transition-all border border-red-500/30 group relative ml-1.5"
                                                    title="Tolak Pengajuan">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>

                                                <div x-show="showReject" x-cloak
                                                    class="fixed inset-0 z-[60] flex items-center justify-center p-4">
                                                    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="showReject = false">
                                                    </div>
                                                    <div class="relative bg-[#1e293b] rounded-3xl border border-slate-700/50 w-full max-w-sm shadow-2xl overflow-hidden text-left">
                                                        <div class="p-6 border-b border-slate-700/50">
                                                            <h3 class="text-lg font-semibold text-white">Tolak Pengajuan</h3>
                                                        </div>
                                                        <form action="{{ route('loans.reject', $loan) }}" method="POST" class="p-6 space-y-4">
                                                            @csrf
                                                            <div>
                                                                <label class="block text-xs font-medium text-slate-400 uppercase mb-1">Alasan Penolakan (Opsional)</label>
                                                                <textarea name="reason" rows="3"
                                                                    class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white focus:ring-2 focus:ring-red-500/50 outline-none"
                                                                    placeholder="Masukkan alasan..."></textarea>
                                                            </div>
                                                            <div class="pt-2 flex gap-3">
                                                                <button type="button" @click="showReject = false"
                                                                    class="flex-1 px-4 py-2 text-slate-400 hover:text-white transition-colors text-sm">Batal</button>
                                                                <button type="submit"
                                                                    class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl transition-all shadow-lg shadow-red-600/20 text-sm">Tolak</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($loan->status === 'approved')
                                        <div x-data="{ showDisburse: false }" class="inline">
                                            <button @click="showDisburse = true"
                                                class="p-2 bg-green-600/20 hover:bg-green-600 text-green-400 hover:text-white rounded-lg transition-all border border-green-500/30"
                                                title="Generate Pinjaman">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </button>

                                            <!-- Generate / Disburse Modal -->
                                            <div x-show="showDisburse" x-cloak
                                                class="fixed inset-0 z-[60] flex items-center justify-center p-4">
                                                <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="showDisburse = false"></div>
                                                <div class="relative bg-[#1e293b] rounded-3xl border border-slate-700/50 w-full max-w-sm shadow-2xl overflow-hidden text-left"
                                                    x-transition:enter="transition ease-out duration-300"
                                                    x-transition:enter-start="opacity-0 scale-95"
                                                    x-transition:enter-end="opacity-100 scale-100">
                                                    <div class="p-6 border-b border-slate-700/50">
                                                        <h3 class="text-lg font-semibold text-white">Generate Pinjaman</h3>
                                                    </div>
                                                    <form action="{{ route('loans.disburse', $loan) }}" method="POST"
                                                        class="p-6 space-y-4">
                                                        @csrf
                                                        <div class="rounded-xl bg-slate-800/60 border border-slate-700/50 p-3">
                                                            <p class="text-[11px] uppercase tracking-wider text-slate-400">Disetujui pada</p>
                                                            <p class="text-sm font-semibold text-white">
                                                                {{ ($loan->approved_at ?? $loan->updated_at)->format('d/m/Y H:i') }}
                                                            </p>
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs font-medium text-slate-400 uppercase mb-1">Mulai Tanggal Pinjaman</label>
                                                            <input type="date" name="start_date"
                                                                value="{{ ($loan->approved_at ?? now())->format('Y-m-d') }}" required
                                                                class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white focus:ring-2 focus:ring-theme-primary/50 outline-none">
                                                            <p class="text-[11px] text-slate-500 mt-1">Jadwal angsuran akan dihitung mulai tanggal ini.</p>
                                                        </div>
                                                        <div class="pt-2 flex gap-3">
                                                            <button type="button" @click="showDisburse = false"
                                                                class="flex-1 px-4 py-2 text-slate-400 hover:text-white transition-colors text-sm">Batal</button>
                                                            <button type="submit"
                                                                class="flex-1 px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-xl transition-all shadow-lg shadow-green-600/20 text-sm">Generate</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <form id="cancel-approval-{{ $loan->id }}" action="{{ route('loans.cancel-approval', $loan) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="button" onclick="confirmCancelApproval({{ $loan->id }})"
                                                class="p-2 bg-amber-600/20 hover:bg-amber-600 text-amber-400 hover:text-white rounded-lg transition-all border border-amber-500/30"
                                                title="Hapus Persetujuan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 10h10a4 4 0 010 8H9m-6-8l4-4m-4 4l4 4" />
                                                </svg>
                                            </button>
                                        </form>
                                    @elseif($loan->status === 'active')
                                        <form id="cancel-disbursement-{{ $loan->id }}" action="{{ route('loans.cancel-disbursement', $loan) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="button" onclick="confirmCancelDisbursement({{ $loan->id }})"
                                                class="p-2 bg-amber-600/20 hover:bg-amber-600 text-amber-400 hover:text-white rounded-lg transition-all border border-amber-500/30"
                                                title="Batalkan Generate Pinjaman">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 10h10a4 4 0 010 8H9m-6-8l4-4m-4 4l4 4" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                @endif

                                {{-- Cancel button for nasabah on pending loans --}}
                                @if(auth()->user()->role === 'nasabah' && $loan->status === 'pending')
                                    <form id="cancel-loan-{{ $loan->id }}" action="{{ route('loans.cancel', $loan) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="button" onclick="confirmCancel({{ $loan->id }})"
                                            class="p-2 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white rounded-lg transition-all border border-red-500/30"
                                            title="Batalkan Pengajuan">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                $('#loansTable').DataTable({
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
                    }
                });
            });

            function confirmCancel(loanId) {
                Swal.fire({
                    title: 'Batalkan Pengajuan?',
                    text: "Pengajuan pinjaman akan dihapus dan tidak dapat dikembalikan.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#475569',
                    confirmButtonText: 'Ya, Batalkan',
                    cancelButtonText: 'Tidak',
                    background: '#1e293b',
                    color: '#f1f5f9'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('cancel-loan-' + loanId).submit();
                    }
                });
            }

            function confirmCancelDisbursement(loanId) {
                Swal.fire({
                    title: 'Batalkan Generate Pinjaman?',
                    text: "Jadwal angsuran dan pencatatan modal dari pencairan ini akan dihapus. Pinjaman kembali berstatus disetujui.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d97706',
                    cancelButtonColor: '#475569',
                    confirmButtonText: 'Ya, Batalkan Generate',
                    cancelButtonText: 'Tidak',
                    background: '#1e293b',
                    color: '#f1f5f9'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('cancel-disbursement-' + loanId).submit();
                    }
                });
            }

            function confirmCancelApproval(loanId) {
                Swal.fire({
                    title: 'Hapus Persetujuan?',
                    text: "Persetujuan pinjaman akan dihapus dan pinjaman kembali menunggu persetujuan.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d97706',
                    cancelButtonColor: '#475569',
                    confirmButtonText: 'Ya, Hapus Persetujuan',
                    cancelButtonText: 'Tidak',
                    background: '#1e293b',
                    color: '#f1f5f9'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('cancel-approval-' + loanId).submit();
                    }
                });
            }
        </script>
    @endpush


    <!-- Modal logic (Apply Loan) -->
    <div x-data="{ showModal: false }" @open-modal.window="if($event.detail === 'apply-loan') showModal = true"
        x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="showModal = false"></div>

        <div class="relative bg-[#1e293b] rounded-3xl border border-slate-700/50 w-full max-w-md shadow-2xl overflow-hidden"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100">
            <div class="p-6 border-b border-slate-700/50 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-white">Ajukan Pinjaman</h3>
                <button @click="showModal = false" class="text-slate-400 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div x-data='{ 
                amount: "", 
                duration: {{ count($loanSchemes) > 0 ? $loanSchemes[0]->duration : ($settings["loan_duration"] ?? 12) }},
                schemes: @json($loanSchemes),
                globalRates: {
                    interest_rate: {{ $settings["interest_rate"] ?? 2.0 }},
                    savings_rate: {{ $settings["savings_rate"] ?? 1.0 }}
                },
                get currentSettings() {
                    let matching = this.schemes.find(s => s.duration == this.duration);
                    return matching || this.globalRates;
                }
            }'>
                <form action="{{ route('loans.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Jumlah Pinjaman (Minimal Rp 100.000)</label>
                        <input type="number" name="amount" x-model="amount" required min="100000" step="50000"
                            class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-theme-primary/50"
                            placeholder="contoh: 1000000">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Durasi (Bulan)</label>
                        <select name="duration" x-model="duration" required
                            class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-theme-primary/50">
                            @forelse($loanSchemes as $scheme)
                                <option value="{{ $scheme->duration }}">{{ $scheme->duration }} Bulan</option>
                            @empty
                                <option value="{{ $settings['loan_duration'] ?? 12 }}">{{ $settings['loan_duration'] ?? 12 }} Bulan (Global Default)</option>
                            @endforelse
                        </select>
                    </div>

                    <div class="bg-theme-primary/10 border border-theme-primary/20 rounded-xl p-4 transition-all" :class="currentSettings === globalRates ? 'border-theme-primary/20' : 'border-emerald-500/20 bg-emerald-500/5'">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-theme-primary mr-2 mt-0.5" :class="currentSettings === globalRates ? 'text-theme-primary' : 'text-emerald-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div class="text-xs text-slate-400 space-y-1">
                                <p>
                                    <span class="font-semibold uppercase tracking-wider text-[10px]" :class="currentSettings === globalRates ? 'text-theme-primary' : 'text-emerald-400'">Bunga:</span>
                                    <span class="text-white font-bold" x-text="currentSettings.interest_rate + '%'"></span>
                                    <span class="text-[10px] ml-1">/ bulan</span>
                                </p>
                                <p>
                                    <span class="font-semibold uppercase tracking-wider text-[10px]" :class="currentSettings === globalRates ? 'text-theme-primary' : 'text-emerald-400'">S. Wajib:</span>
                                    <span class="text-white font-bold" x-text="currentSettings.savings_rate + '%'"></span>
                                    <span class="text-[10px] ml-1">/ bulan</span>
                                </p>
                                <p class="text-[10px] mt-2 italic" x-show="currentSettings !== globalRates">Menggunakan skema kustom untuk durasi <span x-text="duration"></span> bulan.</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end gap-3">
                        <button type="button" @click="showModal = false"
                            class="px-6 py-2.5 text-slate-400 hover:text-white transition-colors">Batal</button>
                        <button type="submit"
                            class="px-8 py-2.5 bg-theme-primary hover:bg-theme-primary-hover text-white font-semibold rounded-xl transition-all shadow-lg shadow-theme-primary/20">Kirim Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if(in_array(auth()->user()->role, ['admin', 'pengelola']))
    <!-- Modal logic (Apply Loan by Staff / Nasabah) -->
    <div x-data="{ showModal: false }" @open-modal.window="if($event.detail === 'apply-loan-staff') showModal = true"
        x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="showModal = false"></div>

        <div class="relative bg-[#1e293b] rounded-3xl border border-slate-700/50 w-full max-w-md shadow-2xl overflow-hidden"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100">
            <div class="p-6 border-b border-slate-700/50 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-white">Ajukan Pinjaman Nasabah</h3>
                <button @click="showModal = false" class="text-slate-400 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div x-data='{
                duration: {{ count($loanSchemes) > 0 ? $loanSchemes[0]->duration : ($settings["loan_duration"] ?? 12) }},
                schemes: @json($loanSchemes),
                globalRates: {
                    interest_rate: {{ $settings["interest_rate"] ?? 2.0 }},
                    savings_rate: {{ $settings["savings_rate"] ?? 1.0 }}
                },
                get currentSettings() {
                    let matching = this.schemes.find(s => s.duration == this.duration);
                    return matching || this.globalRates;
                }
            }'>
                <form action="{{ route('loans.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Nama Nasabah</label>
                        <select name="user_id" required
                            class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-theme-primary/50">
                            <option value="">-- Pilih Nasabah --</option>
                            @forelse($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}{{ $user->nik ? ' - ' . $user->nik : '' }}</option>
                            @empty
                                <option value="" disabled>Tidak ada nasabah terdaftar</option>
                            @endforelse
                        </select>
                        @if($users->isEmpty())
                            <p class="text-[11px] text-amber-400 mt-1">Belum ada pengguna dengan role nasabah. Tambahkan terlebih dahulu di menu Kelola Pengguna.</p>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Jumlah Pinjaman (Minimal Rp 100.000)</label>
                        <input type="number" name="amount" required min="100000" step="50000"
                            class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-theme-primary/50"
                            placeholder="contoh: 1000000">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Durasi (Bulan)</label>
                        <select name="duration" x-model="duration" required
                            class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-theme-primary/50">
                            @forelse($loanSchemes as $scheme)
                                <option value="{{ $scheme->duration }}">{{ $scheme->duration }} Bulan</option>
                            @empty
                                <option value="{{ $settings['loan_duration'] ?? 12 }}">{{ $settings['loan_duration'] ?? 12 }} Bulan (Global Default)</option>
                            @endforelse
                        </select>
                    </div>

                    <div class="bg-theme-primary/10 border border-theme-primary/20 rounded-xl p-4">
                        <div class="text-xs text-slate-400 space-y-1">
                            <p>
                                <span class="font-semibold uppercase tracking-wider text-[10px] text-theme-primary">Bunga:</span>
                                <span class="text-white font-bold" x-text="currentSettings.interest_rate + '%'"></span>
                                <span class="text-[10px] ml-1">/ bulan</span>
                            </p>
                            <p>
                                <span class="font-semibold uppercase tracking-wider text-[10px] text-theme-primary">S. Wajib:</span>
                                <span class="text-white font-bold" x-text="currentSettings.savings_rate + '%'"></span>
                                <span class="text-[10px] ml-1">/ bulan</span>
                            </p>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end gap-3">
                        <button type="button" @click="showModal = false"
                            class="px-6 py-2.5 text-slate-400 hover:text-white transition-colors">Batal</button>
                        <button type="submit"
                            class="px-8 py-2.5 bg-theme-primary hover:bg-theme-primary-hover text-white font-semibold rounded-xl transition-all shadow-lg shadow-theme-primary/20">Kirim Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@endsection