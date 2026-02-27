@extends('layouts.app')

@section('title', 'Detail Pinjaman - LKD')

@section('content')
    <div class="mb-8 flex justify-between items-end">
        <div>
            <a href="{{ route('loans.index') }}"
                class="inline-flex items-center text-slate-400 hover:text-white transition-colors mb-4 focus:outline-none">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar
            </a>
            <h2 class="text-2xl font-bold text-white">Detail Pinjaman #{{ str_pad($loan->id, 5, '0', STR_PAD_LEFT) }}</h2>
            <p class="text-slate-400">Kelola angsuran dan lihat jadwal pinjaman.</p>
        </div>
        <div>
            <span
                class="px-4 py-1.5 text-xs font-bold uppercase tracking-widest rounded-full 
                {{ $loan->status === 'active' ? 'bg-green-600/20 text-green-400 border border-green-500/30' : 'bg-slate-700 text-slate-400' }}">
                {{ $loan->status === 'pending' ? 'MENUNGGU' : ($loan->status === 'approved' ? 'DISETUJUI' : ($loan->status === 'active' ? 'AKTIF' : ($loan->status === 'paid' ? 'LUNAS' : 'DITOLAK'))) }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Loan Info -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-6">Ringkasan Pinjaman</h3>
                <div class="space-y-4">
                    <div>
                        <label class="text-xs text-slate-500 uppercase tracking-tighter">Peminjam</label>
                        <p class="text-white font-medium">{{ $loan->user->name }}</p>
                    </div>
                    <div class="flex justify-between">
                        <div>
                            <label class="text-xs text-slate-500 uppercase tracking-tighter">Pokok</label>
                            <p class="text-slate-200">Rp {{ number_format($loan->amount, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <label class="text-xs text-slate-500 uppercase tracking-tighter text-right block">Durasi</label>
                            <p class="text-slate-200 text-right">{{ $loan->duration }} Bulan</p>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-slate-700/50">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-xs text-slate-400">Pokok Bulanan</span>
                            <span class="text-sm text-slate-200">Rp
                                {{ number_format($loan->amount / $loan->duration, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-xs text-slate-400">Bunga
                                ({{ number_format($loan->interest_rate, 1) }}%)</span>
                            <span class="text-sm text-slate-200">Rp
                                {{ number_format($loan->amount * ($loan->interest_rate / 100), 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center mb-2 text-indigo-400">
                            <span class="text-xs">Simpanan Wajib ({{ number_format($loan->savings_rate, 1) }}%)</span>
                            <span class="text-sm font-medium">Rp
                                {{ number_format($loan->amount * ($loan->savings_rate / 100), 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center pt-2 border-t border-slate-700/50">
                            <span class="text-sm font-bold text-white">Total Bulanan</span>
                            <span class="text-lg font-bold text-blue-400">Rp
                                {{ number_format(($loan->amount / $loan->duration) + ($loan->amount * ($loan->interest_rate + $loan->savings_rate) / 100), 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @php
                $totalMandatory = \App\Models\Saving::where('loan_id', $loan->id)->where('type', 'mandatory')->sum('amount');
                $withdrawn = \App\Models\Saving::where('loan_id', $loan->id)->where('type', 'withdrawal')->sum('amount');
                $mandatoryBalance = $totalMandatory - $withdrawn;

                $remainingBalance = $loan->installments->where('status', 'unpaid')->sum('total_amount');
            @endphp

            @if(in_array(auth()->user()->role, ['admin', 'pengelola']))
                <div class="bg-red-600/10 rounded-3xl border border-red-500/20 p-6 shadow-xl">
                    <h3 class="text-xs font-semibold text-red-400 uppercase tracking-wider mb-4">Sisa Pinjaman Aktif</h3>
                    <div class="flex justify-between items-end">
                        <div>
                            <label class="text-[10px] text-red-300/60 uppercase tracking-tighter">Total Belum Bayar</label>
                            <p class="text-2xl font-bold text-white">Rp {{ number_format($remainingBalance, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-indigo-600/10 rounded-3xl border border-indigo-500/20 p-6 shadow-xl">
                <h3 class="text-sm font-semibold text-indigo-400 uppercase tracking-wider mb-4">Tabungan Wajib Pinjaman</h3>
                <div class="flex justify-between items-end">
                    <div>
                        <label class="text-xs text-indigo-300/60 uppercase tracking-tighter">Terkumpul</label>
                        <p class="text-2xl font-bold text-white">Rp {{ number_format($mandatoryBalance, 0, ',', '.') }}</p>
                    </div>
                    @if($loan->status === 'paid' && $mandatoryBalance > 0 && auth()->user()->role !== 'pengawas')
                        <form action="{{ route('loans.withdraw-mandatory', $loan) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition-all shadow-lg shadow-indigo-600/20"
                                hidden>
                                Tarik Tabungan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Installments Schedule -->
        <div class="lg:col-span-2">
            <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 overflow-hidden shadow-xl p-6">
                <div class="mb-6">
                    <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider">Jadwal Angsuran</h3>
                </div>
                <div class="overflow-x-auto">
                    <table id="schedule-table" class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-800/50 text-xs font-semibold text-slate-400 uppercase tracking-wider">
                                <th class="px-6 py-4">No</th>
                                <th class="px-6 py-4">Jatuh Tempo</th>
                                <th class="px-6 py-4">Jumlah</th>
                                <th class="px-6 py-4">Status</th>
                                @if(!in_array(auth()->user()->role, ['nasabah', 'pengawas']))
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/50 text-sm">
                            @foreach($loan->installments as $inst)
                                <tr
                                    class="{{ $inst->status === 'paid' ? 'opacity-60 grayscale-[0.5]' : '' }} hover:bg-slate-800/30 transition-colors">
                                    <td class="px-6 py-4 text-slate-400 font-mono">{{ $inst->installment_number }}</td>
                                    <td class="px-6 py-4">
                                        <p class="text-slate-200">{{ $inst->due_date->format('d M Y') }}</p>
                                        @if($inst->paid_at)
                                            <p class="text-[10px] text-green-500 italic">Dibayar pada
                                                {{ $inst->paid_at->format('d/m/Y') }}</p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-slate-200">Rp
                                        {{ number_format($inst->total_amount, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-tight rounded-md
                                            {{ $inst->status === 'paid' ? 'bg-green-600/20 text-green-400' : 'bg-amber-600/20 text-amber-400' }}">
                                            {{ $inst->status === 'paid' ? 'LUNAS' : 'BELUM BAYAR' }}
                                        </span>
                                    </td>
                                    @if(!in_array(auth()->user()->role, ['nasabah', 'pengawas']))
                                        <td class="px-6 py-4 text-right space-x-2">
                                            @if($inst->status === 'unpaid' && in_array(auth()->user()->role, ['admin', 'pengelola']))
                                                <button type="button" @click="$dispatch('open-modal', {
                                                            id: 'pay-installment', 
                                                            action: '{{ route('installments.pay', $inst) }}',
                                                            number: '{{ $inst->installment_number }}',
                                                            amount: '{{ (int) $inst->total_amount }}'
                                                        })"
                                                    class="px-3 py-1.5 bg-blue-600 text-white text-[10px] font-bold rounded-lg hover:bg-blue-700 transition-colors shadow-lg shadow-blue-600/20 uppercase tracking-tighter">
                                                    Catat Bayar
                                                </button>
                                                <form action="{{ route('installments.mitigate', $inst) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-3 py-1.5 bg-amber-600/20 text-amber-400 text-[10px] font-bold rounded-lg hover:bg-amber-600 hover:text-white transition-all border border-amber-500/30 uppercase tracking-tighter">
                                                        Mitigasi
                                                    </button>
                                                </form>
                                            @elseif($inst->status === 'paid' && in_array(auth()->user()->role, ['admin', 'pengelola']))
                                                <form action="{{ route('installments.cancel', $inst) }}" method="POST" class="inline"
                                                    onsubmit="return confirm('Batalkan catatan pembayaran ini?')">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-3 py-1.5 bg-red-600/10 text-red-500 text-[10px] font-bold rounded-lg hover:bg-red-600 hover:text-white transition-all border border-red-500/30 uppercase tracking-tighter">
                                                        Batal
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
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                $('#schedule-table').DataTable({
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
                    },
                    "pageLength": 12,
                    "paging": false,
                    "info": false,
                    "order": [[0, "asc"]]
                });
            });
        </script>
    @endpush

    <!-- Pay Installment Modal -->
    <div x-data="{ 
            show: false, 
            action: '', 
            number: '', 
            minAmount: 0,
            amountToPay: 0,
            paymentDate: new Date().toISOString().split('T')[0]
        }" @open-modal.window="if($event.detail.id === 'pay-installment') {
            show = true;
            action = $event.detail.action;
            number = $event.detail.number;
            minAmount = $event.detail.amount;
            amountToPay = $event.detail.amount;
        }" x-show="show" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="show = false"></div>

        <div class="relative bg-[#1e293b] rounded-3xl border border-slate-700/50 w-full max-w-md shadow-2xl overflow-hidden"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100">
            <div class="p-6 border-b border-slate-700/50 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-white">Catat Pembayaran</h3>
                <button @click="show = false" class="text-slate-400 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form :action="action" method="POST" class="p-6 space-y-4">
                @csrf
                <div class="bg-blue-600/10 border border-blue-500/20 rounded-xl p-4 mb-4">
                    <p class="text-sm text-blue-300">Mencatat pembayaran untuk <strong>Angsuran #<span
                                x-text="number"></span></strong>.</p>
                    <p class="text-xs text-slate-400 mt-1">Nilai angsuran: <span class="text-white font-mono">Rp <span
                                x-text="new Intl.NumberFormat('id-ID').format(minAmount)"></span></span></p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Tanggal Pembayaran</label>
                    <input type="date" name="payment_date" x-model="paymentDate" required
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Jumlah yang Dibayarkan (Rp)</label>
                    <input type="number" name="amount_paid" x-model="amountToPay" :min="minAmount" required
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50"
                        placeholder="Masukkan jumlah...">
                    <p class="text-[10px] text-slate-500 mt-1">* Jika melebihi nilai angsuran, sisanya akan dikreditkan ke
                        tabungan sukarela nasabah.</p>
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <button type="button" @click="show = false"
                        class="px-6 py-2.5 text-slate-400 hover:text-white transition-colors text-sm">Batal</button>
                    <button type="submit"
                        class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all shadow-lg shadow-blue-600/20 text-sm">Simpan
                        Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
@endsection