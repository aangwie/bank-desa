@extends('layouts.app')

@section('title', 'Manajemen Laba - LKD')

@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">Manajemen Laba</h2>
        <p class="text-slate-400">Pantau pendapatan bunga dan penggunaan laba untuk operasional.</p>
    </div>

    <!-- Stats Card -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700/50 rounded-3xl p-6 shadow-xl">
            <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mb-1">Total Pendapatan Bunga</p>
            <h3 class="text-2xl font-bold text-emerald-400">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700/50 rounded-3xl p-6 shadow-xl">
            <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mb-1">Terpakai Operasional</p>
            <h3 class="text-2xl font-bold text-amber-400">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h3>
        </div>
        <div
            class="bg-gradient-to-br from-indigo-600/20 to-blue-600/20 border border-indigo-500/30 rounded-3xl p-6 shadow-xl relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-indigo-300 text-[10px] font-bold uppercase tracking-widest mb-1">Saldo Laba Tersedia</p>
                <h3 class="text-2xl font-bold text-white">Rp {{ number_format($balance, 0, ',', '.') }}</h3>
            </div>
            <div class="absolute top-0 right-0 p-4 opacity-10 font-bold text-4xl text-white">
                %
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Income List -->
        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 overflow-hidden shadow-xl p-6">
            <div class="mb-6 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-white">Pemasukan (Bunga Angsuran)</h3>
            </div>
            <div class="overflow-x-auto">
                <table id="incomesTable" class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800/50 text-xs font-semibold text-slate-400 uppercase tracking-wider">
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Nasabah</th>
                            <th class="px-6 py-4 text-right">Bunga (Rp)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50 text-sm">

                        @forelse($incomes as $income)
                            <tr class="hover:bg-slate-800/30 transition-colors">
                                <td class="px-6 py-4 text-slate-400 font-mono">{{ $income->paid_at->format('d/m/y H:i') }}</td>
                                <td class="px-6 py-4">
                                    <p class="text-slate-200">{{ $income->loan->user->name }}</p>
                                    <p class="text-[10px] text-slate-500">Pinjam #{{ $income->loan_id }} - Angs
                                        #{{ $income->installment_number }}</p>
                                </td>
                                <td class="px-6 py-4 text-right font-semibold text-emerald-400">
                                    {{ number_format($income->amount_interest, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center text-slate-400 italic">Belum ada pendapatan bunga.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Expense List -->
        <div
            class="bg-[#1e293b] rounded-3xl border border-slate-700/50 overflow-hidden shadow-xl p-6 border-l-amber-500/20 border-l-4">
            <div class="mb-6 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-white">Pengeluaran dari Laba</h3>
            </div>
            <div class="overflow-x-auto">
                <table id="expensesTable" class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800/50 text-xs font-semibold text-slate-400 uppercase tracking-wider">
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4 text-right">Jumlah (Rp)</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-700/50 text-sm">
                        @forelse($expenses as $exp)
                            <tr class="hover:bg-slate-800/30 transition-colors">
                                <td class="px-6 py-4 text-slate-400 font-mono">{{ $exp->date->format('d/m/y') }}</td>
                                <td class="px-6 py-4">
                                    <p class="text-slate-200">{{ $exp->expenseType->name }}</p>
                                    @if($exp->description)
                                        <p class="text-[10px] text-slate-500">{{ $exp->description }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right font-semibold text-amber-400">
                                    {{ number_format($exp->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center text-slate-400 italic">Belum ada pengeluaran dari
                                    laba.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                $('#incomesTable').DataTable({
                    responsive: true,
                    language: {
                        search: "Cari:",
                        lengthMenu: "Tampilkan _MENU_ data",
                        zeroRecords: "Data tidak ditemukan",
                        info: "Menampilkan _START_-_END_ dari _TOTAL_",
                        infoEmpty: "Tidak ada data",
                        infoFiltered: "(dari _MAX_ total)",
                        paginate: { first: "Pertama", last: "Terakhir", next: "→", previous: "←" }
                    }
                });
                $('#expensesTable').DataTable({
                    responsive: true,
                    language: {
                        search: "Cari:",
                        lengthMenu: "Tampilkan _MENU_ data",
                        zeroRecords: "Data tidak ditemukan",
                        info: "Menampilkan _START_-_END_ dari _TOTAL_",
                        infoEmpty: "Tidak ada data",
                        infoFiltered: "(dari _MAX_ total)",
                        paginate: { first: "Pertama", last: "Terakhir", next: "→", previous: "←" }
                    }
                });
            });
        </script>
    @endpush
@endsection