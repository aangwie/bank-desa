@extends('layouts.app')

@section('title', 'Persetujuan Pencairan - LKD')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-white">Persetujuan Pencairan Tabungan</h2>
    <p class="text-slate-400">Tinjau dan proses pengajuan pencairan tabungan wajib dari nasabah.</p>
</div>

<!-- Tab Navigation -->
<div class="flex gap-4 mb-6 border-b border-slate-700/50">
    <button onclick="switchTab('pending')" id="tab-pending" class="px-6 py-3 text-sm font-bold uppercase tracking-widest border-b-2 border-blue-500 text-blue-400 transition-all">
        Menunggu ({{ $requests->count() }})
    </button>
    <button onclick="switchTab('history')" id="tab-history" class="px-6 py-3 text-sm font-bold uppercase tracking-widest border-b-2 border-transparent text-slate-500 hover:text-white transition-all">
        Riwayat ({{ $history->count() }})
    </button>
</div>

<!-- Pending Requests Tab -->
<div id="content-pending" class="block">
    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table id="pendingTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-800/50 border-b border-slate-700/50 text-slate-400 uppercase text-[10px] tracking-widest">
                        <th class="px-6 py-4 font-bold">Nasabah</th>
                        <th class="px-6 py-4 font-bold">Pinjaman</th>
                        <th class="px-6 py-4 font-bold">Jumlah Dicairkan</th>
                        <th class="px-6 py-4 font-bold">Waktu Pengajuan</th>
                        <th class="px-6 py-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($requests as $req)
                        <tr class="hover:bg-slate-700/20 transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-white">{{ $req->user->name }}</div>
                                <div class="text-[10px] font-mono text-slate-500 uppercase tracking-tighter">{{ $req->user->nik }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-300">
                                #{{ $req->loan_id }}
                            </td>
                            <td class="px-6 py-4 font-mono text-sm text-blue-400 font-bold">
                                Rp {{ number_format($req->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-500">
                                {{ $req->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" 
                                            onclick="openApprovalModal('{{ $req->id }}', '{{ $req->user->name }}', '{{ $req->amount }}')"
                                            class="bg-green-600 hover:bg-green-700 text-white text-[10px] font-bold px-4 py-2 rounded-xl transition-all shadow-lg hover:shadow-green-500/20 uppercase tracking-wider">
                                        Setujui
                                    </button>
                                    
                                    <button type="button"
                                            onclick="openRejectModal('{{ $req->id }}', '{{ $req->user->name }}')"
                                            class="bg-red-500/10 hover:bg-red-500/20 text-red-400 text-[10px] font-bold px-4 py-2 rounded-xl transition-all uppercase tracking-wider">
                                        Tolak
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500 italic text-sm">
                                Tidak ada pengajuan pencairan yang menunggu persetujuan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- History Tab -->
<div id="content-history" class="hidden">
    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table id="historyTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-800/50 border-b border-slate-700/50 text-slate-400 uppercase text-[10px] tracking-widest">
                        <th class="px-6 py-4 font-bold">Nasabah</th>
                        <th class="px-6 py-4 font-bold text-center">Status</th>
                        <th class="px-6 py-4 font-bold text-right">Nominal</th>
                        <th class="px-6 py-4 font-bold">Catatan</th>
                        <th class="px-6 py-4 font-bold">Waktu Proses</th>
                        <th class="px-6 py-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($history as $h)
                        <tr class="hover:bg-slate-700/20 transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-white">{{ $h->user->name }}</div>
                                <div class="text-[10px] font-mono text-slate-500 uppercase tracking-tighter">PINJ #{{ $h->loan_id }}</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($h->status === 'approved')
                                    <span class="px-2 py-1 text-[10px] font-bold bg-green-500/10 text-green-400 rounded-lg uppercase tracking-wider">Disetujui</span>
                                @elseif($h->status === 'rejected')
                                    <span class="px-2 py-1 text-[10px] font-bold bg-red-500/10 text-red-400 rounded-lg uppercase tracking-wider">Ditolak</span>
                                @else
                                    <span class="px-2 py-1 text-[10px] font-bold bg-slate-500/10 text-slate-300 rounded-lg uppercase tracking-wider">{{ strtoupper($h->status) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="text-xs text-slate-500 line-through italic">Rp {{ number_format($h->amount, 0, ',', '.') }}</div>
                                <div class="text-sm font-mono font-bold text-white">Rp {{ number_format($h->amount_approved ?? 0, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs text-slate-400 max-w-xs truncate" title="{{ $h->admin_note }}">
                                    {{ $h->admin_note ?: '-' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-500">
                                {{ $h->updated_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($h->status === 'approved')
                                    <form action="{{ route('admin.withdrawals.revoke', $h->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan persetujuan ini? Dana yang sudah dicairkan akan ditarik kembali dari saldo utama nasabah.')">
                                        @csrf
                                        <button type="submit" class="bg-red-500/10 hover:bg-red-500/20 text-red-400 text-[10px] font-bold px-3 py-1.5 rounded-lg transition-all uppercase tracking-wider">
                                            Batalkan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-slate-600">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-500 italic text-sm">
                                Belum ada riwayat pengajuan yang diproses.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Approval Modal (Same as before but with small fixes) -->
<div id="approvalModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity" onclick="closeApprovalModal()"></div>
        <div class="bg-[#1e293b] border border-slate-700/50 rounded-3xl shadow-2xl w-full max-w-md p-8 relative z-10">
            <h3 class="text-xl font-bold text-white mb-4">Setujui Pencairan</h3>
            <p class="text-slate-400 text-sm mb-6">Anda dapat menyetujui seluruh atau sebagian dari nominal yang diajukan oleh <span id="approveName" class="text-white font-bold"></span>.</p>
            
            <form id="approveForm" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Nominal Disetujui</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 font-bold">Rp</span>
                        <input type="number" name="amount_approved" id="modalApproveAmount" required autofocus
                               class="w-full bg-slate-800 border border-slate-700 rounded-2xl pl-12 pr-4 py-4 text-white font-mono focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                               placeholder="0">
                    </div>
                    <p class="text-[10px] text-slate-500 mt-2 italic text-right">Diajukan: <span id="requestedAmountDisplay" class="text-white font-bold font-mono"></span></p>
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Catatan Admin (Opsional)</label>
                    <textarea name="admin_note" rows="3" class="w-full bg-slate-800 border border-slate-700 rounded-2xl p-4 text-white text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all" placeholder="Catatan tambahan..."></textarea>
                </div>
                
                <div class="flex gap-4">
                    <button type="button" onclick="closeApprovalModal()" class="flex-1 px-6 py-3 border border-slate-700 text-slate-400 rounded-2xl hover:bg-slate-700/30 transition-all text-sm font-bold uppercase tracking-widest">Batal</button>
                    <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl shadow-lg hover:shadow-blue-500/20 transition-all text-sm font-bold uppercase tracking-widest">Konfirmasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity" onclick="closeRejectModal()"></div>
        <div class="bg-[#1e293b] border border-slate-700/50 rounded-3xl shadow-2xl w-full max-w-md p-8 relative z-10">
            <h3 class="text-xl font-bold text-white mb-4">Tolak Pencairan</h3>
            <p class="text-slate-400 text-sm mb-6">Apakah Anda yakin ingin menolak pengajuan pencairan untuk <span id="rejectName" class="text-white font-bold"></span>? Dana akan tetap berada di tabungan wajib.</p>
            
            <form id="rejectForm" method="POST">
                @csrf
                <div class="mb-6">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Alasan Penolakan (Wajib)</label>
                    <textarea name="admin_note" rows="3" required class="w-full bg-slate-800 border border-slate-700 rounded-2xl p-4 text-white text-sm focus:ring-2 focus:ring-red-500 outline-none transition-all" placeholder="Sebutkan alasan penolakan..."></textarea>
                </div>
                
                <div class="flex gap-4">
                    <button type="button" onclick="closeRejectModal()" class="flex-1 px-6 py-3 border border-slate-700 text-slate-400 rounded-2xl hover:bg-slate-700/30 transition-all text-sm font-bold uppercase tracking-widest">Batal</button>
                    <button type="submit" class="flex-1 px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-2xl shadow-lg hover:shadow-red-500/20 transition-all text-sm font-bold uppercase tracking-widest">Tolak Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#pendingTable').DataTable({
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
    const pendingTab = document.getElementById('tab-pending');
    const historyTab = document.getElementById('tab-history');
    const pendingContent = document.getElementById('content-pending');
    const historyContent = document.getElementById('content-history');

    if (tab === 'pending') {
        pendingTab.classList.add('border-blue-500', 'text-blue-400');
        pendingTab.classList.remove('border-transparent', 'text-slate-500');
        historyTab.classList.remove('border-blue-500', 'text-blue-400');
        historyTab.classList.add('border-transparent', 'text-slate-500');
        pendingContent.classList.remove('hidden');
        historyContent.classList.add('hidden');
    } else {
        historyTab.classList.add('border-blue-500', 'text-blue-400');
        historyTab.classList.remove('border-transparent', 'text-slate-500');
        pendingTab.classList.remove('border-blue-500', 'text-blue-400');
        pendingTab.classList.add('border-transparent', 'text-slate-500');
        historyContent.classList.remove('hidden');
        pendingContent.classList.add('hidden');
    }
}

function openApprovalModal(id, name, amount) {
    document.getElementById('approveName').innerText = name;
    document.getElementById('modalApproveAmount').value = amount;
    document.getElementById('modalApproveAmount').max = amount;
    document.getElementById('requestedAmountDisplay').innerText = 'Rp ' + parseInt(amount).toLocaleString('id-ID');
    document.getElementById('approveForm').action = '/admin/withdrawals/' + id + '/approve';
    document.getElementById('approvalModal').classList.remove('hidden');
}

function closeApprovalModal() {
    document.getElementById('approvalModal').classList.add('hidden');
}

function openRejectModal(id, name) {
    document.getElementById('rejectName').innerText = name;
    document.getElementById('rejectForm').action = '/admin/withdrawals/' + id + '/reject';
    document.getElementById('rejectModal').classList.remove('hidden');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
}
</script>
@endsection
