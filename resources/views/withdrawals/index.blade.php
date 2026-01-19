@extends('layouts.app')

@section('title', 'Pencairan Tabungan - LKD')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-white">Pencairan Tabungan</h2>
    <p class="text-slate-400">Ajukan pencairan tabungan wajib dari pinjaman yang telah lunas.</p>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl">
        <p class="text-slate-400 text-[10px] uppercase tracking-wider mb-1">Total Tabungan Pokok</p>
        <h3 class="text-xl font-bold text-blue-400 font-mono">Rp {{ number_format($summary['total_mandatory'], 0, ',', '.') }}</h3>
    </div>
    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl">
        <p class="text-slate-400 text-[10px] uppercase tracking-wider mb-1">Total Bonus Bunga</p>
        <h3 class="text-xl font-bold text-green-400 font-mono">Rp {{ number_format($summary['total_bonus'], 0, ',', '.') }}</h3>
    </div>
    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl">
        <p class="text-slate-400 text-[10px] uppercase tracking-wider mb-1">Total Tabungan Sukarela</p>
        <h3 class="text-xl font-bold text-purple-400 font-mono">Rp {{ number_format($summary['total_voluntary'], 0, ',', '.') }}</h3>
    </div>
    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl">
        <p class="text-slate-400 text-[10px] uppercase tracking-wider mb-1">Total Tabungan Diambil</p>
        <h3 class="text-xl font-bold text-red-400 font-mono">Rp {{ number_format($summary['total_withdrawn'], 0, ',', '.') }}</h3>
    </div>
    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl border-l-4 border-l-indigo-500">
        <p class="text-slate-400 text-[10px] uppercase tracking-wider mb-1">Jumlah Seluruh Tabungan</p>
        <h3 class="text-xl font-bold text-indigo-400 font-mono">Rp {{ number_format($summary['total_all'], 0, ',', '.') }}</h3>
        <p class="text-[10px] text-slate-500 mt-1 italic">Setelah dikurangi penarikan</p>
    </div>
</div>

<!-- Tab Navigation -->
<div class="flex gap-4 mb-6 border-b border-slate-700/50">
    <button onclick="switchTab('loans')" id="tab-loans" class="px-6 py-3 text-sm font-bold uppercase tracking-widest border-b-2 border-blue-500 text-blue-400 transition-all">
        Pinjaman & Saldo
    </button>
    <button onclick="switchTab('history')" id="tab-history" class="px-6 py-3 text-sm font-bold uppercase tracking-widest border-b-2 border-transparent text-slate-500 hover:text-white transition-all">
        Riwayat Pengajuan
    </button>
</div>

<!-- Loans Tab -->
<div id="content-loans" class="block">
    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden">
        <div class="overflow-x-auto p-4">
            <table id="loansTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-800/50 border-b border-slate-700/50 text-slate-400 uppercase text-[10px] tracking-widest">
                        <th class="px-6 py-4 font-bold">Pinjaman</th>
                        <th class="px-6 py-4 font-bold">Status Pinjaman</th>
                        <th class="px-6 py-4 font-bold">Total Tabungan & Bonus</th>
                        <th class="px-6 py-4 font-bold">Status Pengajuan</th>
                        <th class="px-6 py-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @foreach($loans as $loan)
                        <tr class="hover:bg-slate-700/20 transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-white">Pinjaman #{{ $loan->id }}</div>
                                <div class="text-xs text-slate-500">Rp {{ number_format($loan->amount, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($loan->status === 'paid')
                                    <span class="px-2 py-1 text-[10px] font-bold bg-green-500/10 text-green-400 rounded-lg uppercase tracking-wider">Lunas</span>
                                @elseif($loan->status === 'active')
                                    <span class="px-2 py-1 text-[10px] font-bold bg-blue-500/10 text-blue-400 rounded-lg uppercase tracking-wider">Aktif</span>
                                @else
                                    <span class="px-2 py-1 text-[10px] font-bold bg-slate-500/10 text-slate-400 rounded-lg uppercase tracking-wider">{{ strtoupper($loan->status) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-mono text-sm {{ $loan->claimable_amount > 0 ? 'text-blue-400 font-bold' : 'text-slate-500' }}">
                                Rp {{ number_format($loan->claimable_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                @if($loan->pending_request)
                                    <div class="flex flex-col gap-1">
                                        <span class="px-2 py-1 text-[10px] font-bold bg-amber-500/10 text-amber-400 rounded-lg uppercase tracking-wider text-center">Menunggu Persetujuan</span>
                                        <span class="text-[10px] text-slate-500 text-center italic">Diajukan: Rp {{ number_format($loan->pending_request->amount, 0, ',', '.') }}</span>
                                    </div>
                                @elseif($loan->is_withdrawn)
                                    <span class="px-2 py-1 text-[10px] font-bold bg-slate-500/10 text-slate-400 rounded-lg uppercase tracking-wider">Sudah Dicairkan</span>
                                @else
                                    <span class="px-2 py-1 text-[10px] font-bold bg-slate-500/10 text-slate-400 rounded-lg uppercase tracking-wider">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($loan->status === 'paid')
                                    @if($loan->pending_request)
                                        <form action="{{ route('withdrawals.cancel', $loan->pending_request->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan ini?')">
                                            @csrf
                                            <button type="submit" class="bg-red-500/10 hover:bg-red-500/20 text-red-400 text-[10px] font-bold px-3 py-1.5 rounded-lg transition-all uppercase tracking-wider">
                                                Batalkan
                                            </button>
                                        </form>
                                    @elseif($loan->claimable_amount > 0)
                                        <button type="button" 
                                                onclick="openRequestModal('{{ $loan->id }}', '{{ $loan->claimable_amount }}')"
                                                class="bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-bold px-4 py-2 rounded-xl transition-all shadow-lg hover:shadow-blue-500/20 uppercase tracking-wider">
                                            Ajukan Pencairan
                                        </button>
                                    @else
                                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest italic">Selesai</span>
                                    @endif
                                @else
                                    <div class="flex flex-col items-center gap-1 opacity-50">
                                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Terkunci</span>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- History Tab -->
<div id="content-history" class="hidden">
    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden">
        <div class="overflow-x-auto p-4">
            <table id="historyTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-800/50 border-b border-slate-700/50 text-slate-400 uppercase text-[10px] tracking-widest">
                        <th class="px-6 py-4 font-bold">Pinjaman</th>
                        <th class="px-6 py-4 font-bold">Status</th>
                        <th class="px-6 py-4 font-bold text-right">Nominal Diajukan</th>
                        <th class="px-6 py-4 font-bold text-right">Nominal Disetujui</th>
                        <th class="px-6 py-4 font-bold">Catatan</th>
                        <th class="px-6 py-4 font-bold">Waktu Update</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @foreach($history as $h)
                        <tr class="hover:bg-slate-700/20 transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-white">Pinjaman #{{ $h->loan_id }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($h->status === 'approved')
                                    <span class="px-2 py-1 text-[10px] font-bold bg-green-500/10 text-green-400 rounded-lg uppercase tracking-wider">Disetujui</span>
                                @elseif($h->status === 'rejected')
                                    <span class="px-2 py-1 text-[10px] font-bold bg-red-500/10 text-red-400 rounded-lg uppercase tracking-wider">Ditolak</span>
                                @elseif($h->status === 'cancelled')
                                    <span class="px-2 py-1 text-[10px] font-bold bg-slate-500/10 text-slate-300 rounded-lg uppercase tracking-wider">Dibatalkan</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right text-sm text-slate-300 font-mono">
                                Rp {{ number_format($h->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right text-sm text-white font-bold font-mono">
                                @if($h->amount_approved)
                                    Rp {{ number_format($h->amount_approved, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs text-slate-400 italic max-w-xs truncate" title="{{ $h->admin_note }}">
                                    {{ $h->admin_note ?: '-' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-500">
                                {{ $h->updated_at->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-6 bg-blue-500/10 border border-blue-500/20 rounded-2xl p-4">
    <div class="flex gap-4">
        <svg class="w-6 h-6 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div>
            <h4 class="text-sm font-bold text-blue-500 mb-1">Alur Pencairan</h4>
            <p class="text-xs text-blue-200/60 leading-relaxed uppercase tracking-wider font-medium">
                1. Ajukan Permohonan -> 2. Menunggu Persetujuan Admin -> 3. Saldo Masuk Utama
            </p>
            <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                Tabungan wajib dipotong dari setiap angsuran. Selain itu, Anda juga mendapatkan **Bonus Pelunasan** (pengembalian bunga angsuran terakhir) saat pinjaman lunas. Keduanya dapat diajukan untuk dicairkan sekaligus atau sebagian. Admin akan meninjau pengajuan Anda dalam waktu kerja.
            </p>
        </div>
    </div>
</div>

<!-- Request Modal -->
<div id="requestModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity" onclick="closeRequestModal()"></div>
        <div class="bg-[#1e293b] border border-slate-700/50 rounded-3xl shadow-2xl w-full max-w-md p-8 relative z-10">
            <h3 class="text-xl font-bold text-white mb-4">Ajukan Pencairan</h3>
            <p class="text-slate-400 text-sm mb-6">Masukkan nominal tabungan yang ingin Anda cairkan ke saldo utama.</p>
            
            <form action="{{ route('withdrawals.store') }}" method="POST">
                @csrf
                <input type="hidden" name="loan_id" id="modalLoanId">
                <div class="mb-6">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Nominal Pencairan</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 font-bold">Rp</span>
                        <input type="number" name="amount" id="modalAmount" required autofocus
                               class="w-full bg-slate-800 border border-slate-700 rounded-2xl pl-12 pr-4 py-4 text-white font-mono focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                               placeholder="0">
                    </div>
                    <p class="text-[12px] text-green-500 mt-2 italic">Maksimal: <span id="modalMaxAmount" class="text-blue-400 font-bold font-mono"></span></p>
                </div>
                
                <div class="flex gap-4">
                    <button type="button" onclick="closeRequestModal()" class="flex-1 px-6 py-3 border border-slate-700 text-slate-400 rounded-2xl hover:bg-slate-700/30 transition-all text-sm font-bold uppercase tracking-widest">Batal</button>
                    <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl shadow-lg hover:shadow-blue-500/20 transition-all text-sm font-bold uppercase tracking-widest">Ajukan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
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

        $('#historyTable').DataTable({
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

    function switchTab(tab) {
        const loansTab = document.getElementById('tab-loans');
        const historyTab = document.getElementById('tab-history');
        const loansContent = document.getElementById('content-loans');
        const historyContent = document.getElementById('content-history');

        if (tab === 'loans') {
            loansTab.classList.add('border-blue-500', 'text-blue-400');
            loansTab.classList.remove('border-transparent', 'text-slate-500');
            historyTab.classList.remove('border-blue-500', 'text-blue-400');
            historyTab.classList.add('border-transparent', 'text-slate-500');
            loansContent.classList.remove('hidden');
            historyContent.classList.add('hidden');
        } else {
            historyTab.classList.add('border-blue-500', 'text-blue-400');
            historyTab.classList.remove('border-transparent', 'text-slate-500');
            loansTab.classList.remove('border-blue-500', 'text-blue-400');
            loansTab.classList.add('border-transparent', 'text-slate-500');
            historyContent.classList.remove('hidden');
            loansContent.classList.add('hidden');
        }
    }

    function openRequestModal(loanId, maxAmount) {
        document.getElementById('modalLoanId').value = loanId;
        document.getElementById('modalAmount').value = maxAmount;
        document.getElementById('modalAmount').max = maxAmount;
        document.getElementById('modalMaxAmount').innerText = 'Rp ' + parseInt(maxAmount).toLocaleString('id-ID');
        document.getElementById('requestModal').classList.remove('hidden');
    }

    function closeRequestModal() {
        document.getElementById('requestModal').classList.add('hidden');
    }
</script>
@endsection
