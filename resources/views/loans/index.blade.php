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
                    class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition-all duration-200 flex items-center shadow-lg shadow-indigo-600/20">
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
        @endif
    </div>

    <!-- Loans Table -->
    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 overflow-hidden shadow-xl p-6">
        <div class="overflow-x-auto">
            <table id="loansTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-800/50 text-xs font-semibold text-slate-400 uppercase tracking-wider">
                        <th class="px-6 py-4">Peminjam</th>
                        <th class="px-6 py-4">Jumlah (Rp)</th>
                        <th class="px-6 py-4 text-center">Durasi</th>
                        <th class="px-6 py-4">Status</th>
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
                            <td class="px-6 py-4 font-semibold text-slate-200">Rp
                                {{ number_format($loan->amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center text-slate-400">{{ $loan->duration }} Bln</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-tight rounded-md
                                    {{ $loan->status === 'active' ? 'bg-green-600/20 text-green-400' : 'bg-slate-700 text-slate-400' }}">
                                    {{ $loan->status === 'pending' ? 'MENUNGGU' : ($loan->status === 'approved' ? 'DISETUJUI' : ($loan->status === 'active' ? 'AKTIF' : ($loan->status === 'paid' ? 'LUNAS' : 'DITOLAK'))) }}
                                </span>
                            </td>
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
                                                class="p-2 bg-blue-600/20 hover:bg-blue-600 text-blue-400 hover:text-white rounded-lg transition-all border border-blue-500/30 group relative"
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
                                                                value="{{ $settings['interest_rate'] ?? '2.0' }}" step="0.1" required
                                                                class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white focus:ring-2 focus:ring-blue-500/50 outline-none">
                                                        </div>
                                                        <div>
                                                            <label
                                                                class="block text-xs font-medium text-slate-400 uppercase mb-1">Simpanan
                                                                Wajib (%)</label>
                                                            <input type="number" name="savings_rate"
                                                                value="{{ $settings['savings_rate'] ?? '1.0' }}" step="0.1" required
                                                                class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white focus:ring-2 focus:ring-blue-500/50 outline-none">
                                                        </div>
                                                        <div class="pt-2 flex gap-3">
                                                            <button type="button" @click="showApprove = false"
                                                                class="flex-1 px-4 py-2 text-slate-400 hover:text-white transition-colors text-sm">Batal</button>
                                                            <button type="submit"
                                                                class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all shadow-lg shadow-blue-600/20 text-sm">Setujui</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($loan->status === 'approved')
                                        <form action="{{ route('loans.disburse', $loan) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="p-2 bg-green-600/20 hover:bg-green-600 text-green-400 hover:text-white rounded-lg transition-all border border-green-500/30"
                                                title="Cairkan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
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

            <form action="{{ route('loans.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Jumlah Pinjaman (Minimal Rp
                        100.000)</label>
                    <input type="number" name="amount" required min="100000" step="50000"
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/50"
                        placeholder="contoh: 1000000">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Durasi (Bulan)</label>
                    <select name="duration" required
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/50">
                        <option value="3">3 Bulan</option>
                        <option value="6">6 Bulan</option>
                        <option value="12">12 Bulan (1 Tahun)</option>
                        <option value="24">24 Bulan (2 Tahun)</option>
                    </select>
                </div>

                <div class="bg-indigo-600/10 border border-indigo-500/20 rounded-xl p-4">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-indigo-400 mr-2 mt-0.5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="text-xs text-slate-400 space-y-1">
                            <p><span class="text-indigo-300 font-semibold">Bunga:</span>
                                {{ $settings['interest_rate'] ?? '2.0' }}% per bulan</p>
                            <p><span class="text-indigo-300 font-semibold">Simpanan Wajib:</span>
                                {{ $settings['savings_rate'] ?? '1.0' }}% per bulan</p>
                            <p>Total bunga dan simpanan akan ditambahkan ke angsuran bulanan Anda.</p>
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <button type="button" @click="showModal = false"
                        class="px-6 py-2.5 text-slate-400 hover:text-white transition-colors">Batal</button>
                    <button type="submit"
                        class="px-8 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl transition-all shadow-lg shadow-indigo-600/20">Kirim
                        Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
@endsection