@extends('layouts.app')

@section('title', 'Operasional - LKD')

@section('content')
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-white">Operasional</h2>
            <p class="text-slate-400">Kelola pengeluaran dan biaya operasional sistem.</p>
        </div>
        <div class="flex gap-3">
            @if(auth()->user()->role === 'admin')
                <button @click="$dispatch('open-modal', 'add-expense-type')"
                    class="px-5 py-2.5 bg-slate-700 hover:bg-slate-600 text-white rounded-xl transition-all duration-200 flex items-center shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    Jenis Biaya
                </button>
            @endif
            <button @click="$dispatch('open-modal', 'add-expense')"
                class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-all duration-200 flex items-center shadow-lg shadow-blue-600/20">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Catat Pengeluaran
            </button>
        </div>
    </div>

    <!-- Stats Card -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700/50 rounded-3xl p-6 shadow-xl">
            <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mb-1">Total Pengeluaran Laba</p>
            <h3 class="text-2xl font-bold text-amber-400">Rp {{ number_format($totalOperationalFromProfit, 0, ',', '.') }}
            </h3>
        </div>
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700/50 rounded-3xl p-6 shadow-xl">
            <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mb-1">Total Pengeluaran Modal</p>
            <h3 class="text-2xl font-bold text-red-400">Rp {{ number_format($totalOperationalFromModal, 0, ',', '.') }}</h3>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Expense List -->
        <div class="lg:col-span-3">
            <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 overflow-hidden shadow-xl p-6">
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-white">Riwayat Pengeluaran</h3>
                </div>
                <div class="overflow-x-auto">
                    <table id="expensesMainTable" class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-800/50 text-xs font-semibold text-slate-400 uppercase tracking-wider">
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4">Kategori</th>
                                <th class="px-6 py-4">Sumber Dana</th>
                                <th class="px-6 py-4 text-right">Jumlah (Rp)</th>
                                @if(auth()->user()->role === 'admin')
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-700/50 text-sm">
                            @forelse($expenses as $exp)
                                <tr class="hover:bg-slate-800/30 transition-colors">
                                    <td class="px-6 py-4 text-slate-400 font-mono">{{ $exp->date->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4">
                                        <p class="text-slate-200 font-medium">{{ $exp->expenseType->name }}</p>
                                        @if($exp->description)
                                            <p class="text-[10px] text-slate-500 mt-0.5">{{ $exp->description }}</p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg
                                            {{ $exp->source === 'laba' ? 'bg-amber-400/10 text-amber-400' : 'bg-red-400/10 text-red-400' }}">
                                            {{ strtoupper($exp->source) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right font-semibold text-slate-200">
                                        {{ number_format($exp->amount, 0, ',', '.') }}
                                    </td>
                                    @if(auth()->user()->role === 'admin')
                                        <td class="px-6 py-4 text-right">
                                            <form action="{{ route('financial.expenses.destroy', $exp) }}" method="POST"
                                                class="inline" onsubmit="return confirm('Hapus catatan pengeluaran ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="p-1.5 text-slate-500 hover:text-red-400 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-slate-400 italic">Belum ada data
                                        pengeluaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @push('scripts')
        <script>
            $(document).ready(function() {
                $('#expensesMainTable').DataTable({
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
        </script>
        @endpush


        <!-- Expense Types Sidebar (Admin) -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Kategori Biaya</h3>
                <div class="space-y-2">
                    @forelse($expenseTypes as $type)
                        <div class="flex justify-between items-center group">
                            <span class="text-slate-200 text-sm italic">{{ $type->name }}</span>
                            @if(auth()->user()->role === 'admin')
                                <form action="{{ route('financial.expenses.destroy-type', $type) }}" method="POST"
                                    class="opacity-0 group-hover:opacity-100 transition-opacity">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-500 hover:text-red-400 transition-colors"
                                        title="Hapus Kategori">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-slate-500 text-xs italic">Belum ada kategori.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <div x-data="{ 
            modalAddExpense: false,
            modalAddType: false
        }" @open-modal.window="
            if($event.detail === 'add-expense') modalAddExpense = true;
            if($event.detail === 'add-expense-type') modalAddType = true;
        " x-cloak>

        <!-- Add Expense Entry Modal -->
        <div x-show="modalAddExpense" x-data="{ 
                source: 'laba', 
                balances: { 
                    laba: {{ (int) $currentProfitBalance }}, 
                    modal: {{ (int) $currentModalBalance }} 
                } 
             }" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="modalAddExpense = false"></div>
            <div class="relative bg-[#1e293b] rounded-3xl border border-slate-700/50 w-full max-w-lg shadow-2xl overflow-hidden"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100">
                <div class="p-6 border-b border-slate-700/50 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-white">Catat Pengeluaran Baru</h3>
                    <button @click="modalAddExpense = false" class="text-slate-400 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('financial.expenses.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-slate-300 mb-1">Tanggal</label>
                            <input type="date" name="date" required value="{{ date('Y-m-d') }}"
                                class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-slate-300 mb-1">Kategori Biaya</label>
                            <select name="expense_type_id" required
                                class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                                <option value="">Pilih Kategori...</option>
                                @foreach($expenseTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-slate-300 mb-1">Sumber Dana</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="relative flex flex-col p-4 border rounded-2xl cursor-pointer transition-all border-slate-700 hover:border-slate-500"
                                    :class="source === 'laba' ? 'bg-amber-500/10 border-amber-500/50 ring-1 ring-amber-500' : 'bg-slate-800/50'">
                                    <input type="radio" name="source" value="laba" x-model="source" class="sr-only">
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Laba
                                        Unit</span>
                                    <span class="text-lg font-bold text-white">Rp <span
                                            x-text="new Intl.NumberFormat('id-ID').format(balances.laba)"></span></span>
                                    <div class="absolute top-2 right-2 text-amber-500" x-show="source === 'laba'">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </label>
                                <label
                                    class="relative flex flex-col p-4 border rounded-2xl cursor-pointer transition-all border-slate-700 hover:border-slate-500"
                                    :class="source === 'modal' ? 'bg-red-500/10 border-red-500/50 ring-1 ring-red-500' : 'bg-slate-800/50'">
                                    <input type="radio" name="source" value="modal" x-model="source" class="sr-only">
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Kas
                                        Modal</span>
                                    <span class="text-lg font-bold text-white">Rp <span
                                            x-text="new Intl.NumberFormat('id-ID').format(balances.modal)"></span></span>
                                    <div class="absolute top-2 right-2 text-red-500" x-show="source === 'modal'">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-slate-300 mb-1">Jumlah Pengeluaran (Rp)</label>
                            <input type="number" name="amount" required step="1"
                                class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50"
                                placeholder="0">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-slate-300 mb-1">Keterangan (Opsional)</label>
                            <input type="text" name="description"
                                class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50"
                                placeholder="Catatan tambahan...">
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end gap-3">
                        <button type="button" @click="modalAddExpense = false"
                            class="px-6 py-2.5 text-slate-400 hover:text-white transition-colors">Batal</button>
                        <button type="submit"
                            class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all shadow-lg shadow-blue-600/20">Simpan
                            Pengeluaran</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Add Expense Type Modal -->
        <div x-show="modalAddType" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="modalAddType = false"></div>
            <div class="relative bg-[#1e293b] rounded-3xl border border-slate-700/50 w-full max-w-sm shadow-2xl overflow-hidden"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100">
                <div class="p-6 border-b border-slate-700/50 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-white">Tambah Kategori Biaya</h3>
                    <button @click="modalAddType = false" class="text-slate-400 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('financial.expenses.store-type') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Nama Kategori</label>
                        <input type="text" name="name" required
                            class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50"
                            placeholder="contoh: Biaya Listrik, Sewa Kantor">
                    </div>

                    <div class="pt-4 flex justify-end gap-3">
                        <button type="button" @click="modalAddType = false"
                            class="px-6 py-2.5 text-slate-400 hover:text-white transition-colors">Batal</button>
                        <button type="submit"
                            class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all shadow-lg shadow-blue-600/20">Simpan
                            Kategori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection