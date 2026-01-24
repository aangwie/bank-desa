@extends('layouts.app')

@section('title', 'Manajemen Operasional - LKD')

@section('content')
<div x-data="{
    showModal: false,
    editMode: false,
    modalTitle: '',
    formAction: '',
    formMethod: 'POST',
    formData: {
        id: null,
        amount: '',
        type: 'pengeluaran',
        source_type: 'capital',
        date: '{{ date('Y-m-d') }}',
        description: ''
    },
    openModal(mode, data = null) {
        this.showModal = true;
        this.editMode = mode === 'edit';
        this.modalTitle = mode === 'edit' ? 'Edit Data Operasional' : 'Tambah Data Operasional';
        
        if (mode === 'edit' && data) {
            this.formData = {
                id: data.id,
                amount: data.amount,
                type: data.type,
                source_type: data.source_type,
                date: data.date,
                description: data.description
            };
            this.formAction = '{{ route('admin.management.operationals.index') }}/' + data.id;
            this.formMethod = 'PUT';
        } else {
            this.resetForm();
            this.formAction = '{{ route('admin.management.operationals.store') }}';
            this.formMethod = 'POST';
        }
    },
    resetForm() {
        this.formData = {
            id: null,
            amount: '',
            type: 'pengeluaran',
            source_type: 'capital',
            date: '{{ date('Y-m-d') }}',
            description: ''
        };
    }
}">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Manajemen Operasional</h1>
            <p class="text-slate-400">Kelola data pemasukan dan pengeluaran operasional.</p>
        </div>
        @if(auth()->user()->role !== 'pengawas')
        <button @click="openModal('create')" 
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Operasional
        </button>
        @endif
    </div>

    <!-- Balance Summary -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-blue-600/10 border border-blue-500/20 rounded-xl p-6">
            <h3 class="text-blue-400 text-sm font-medium mb-1">Total Modal Tersedia</h3>
            <p class="text-2xl font-bold text-white">Rp {{ number_format($capitalBalance, 0, ',', '.') }}</p>
        </div>
        <div class="bg-green-600/10 border border-green-500/20 rounded-xl p-6">
            <h3 class="text-green-400 text-sm font-medium mb-1">Total Laba Bersih</h3>
            <p class="text-2xl font-bold text-white">Rp {{ number_format($profitBalance, 0, ',', '.') }}</p>
        </div>
        <div class="bg-amber-600/10 border border-amber-500/20 rounded-xl p-6">
            <h3 class="text-amber-400 text-sm font-medium mb-1">Total Modal Diambil</h3>
            <p class="text-2xl font-bold text-white">Rp {{ number_format($capitalTaken, 0, ',', '.') }}</p>
        </div>
        <div class="bg-red-600/10 border border-red-500/20 rounded-xl p-6">
            <h3 class="text-red-400 text-sm font-medium mb-1">Total Laba Bersih Diambil</h3>
            <p class="text-2xl font-bold text-white">Rp {{ number_format($profitTaken, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="bg-slate-800 rounded-xl border border-slate-700 overflow-hidden mb-6">
        <div class="p-6 border-b border-slate-700">
            <form action="{{ route('admin.management.operationals.index') }}" method="GET" class="flex gap-4">
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="bg-slate-900 border-slate-700 text-white rounded-lg px-4 py-2 w-full md:w-64 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Cari deskripsi...">
                <button type="submit" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-lg transition-colors">
                    Cari
                </button>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-slate-300">
                <thead class="bg-slate-900/50 text-slate-400 uppercase text-xs font-semibold">
                    <tr>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Tipe</th>
                        <th class="px-6 py-4">Sumber</th>
                        <th class="px-6 py-4">Keterangan</th>
                        <th class="px-6 py-4 text-right">Jumlah</th>
                        @if(auth()->user()->role !== 'pengawas')
                        <th class="px-6 py-4 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @forelse($operationals as $op)
                        <tr class="hover:bg-slate-700/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($op->date)->format('d/m/Y') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                    {{ $op->type == 'pemasukan' ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-400' }}">
                                    {{ ucfirst($op->type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-slate-700 text-slate-300">
                                    {{ $op->source_type == 'capital' ? 'Modal' : 'Laba' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">{{ $op->description ?? '-' }}</td>
                            <td class="px-6 py-4 text-right font-medium">Rp {{ number_format($op->amount, 0, ',', '.') }}</td>
                            @if(auth()->user()->role !== 'pengawas')
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <button @click="openModal('edit', {{ $op }})" 
                                        class="p-2 bg-blue-500/10 text-blue-400 hover:bg-blue-500 hover:text-white rounded-lg transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <form action="{{ route('admin.management.operationals.destroy', $op) }}" method="POST" 
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white rounded-lg transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                Belum ada data operasional.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-slate-700">
            {{ $operationals->withQueryString()->links() }}
        </div>
    </div>

    <!-- Modal -->
    <div x-show="showModal" style="display: none;" 
        class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div x-show="showModal" x-transition.opacity
            class="fixed inset-0 bg-black/70 backdrop-blur-sm" @click="showModal = false"></div>

        <div x-show="showModal" x-transition.opacity x-transition.scale
            class="relative min-h-screen flex items-center justify-center p-4">
            <div class="bg-slate-800 rounded-2xl w-full max-w-md border border-slate-700 shadow-2xl overflow-hidden">
                <div class="flex justify-between items-center p-6 border-b border-slate-700 bg-slate-900/50">
                    <h3 class="text-lg font-bold text-white" x-text="modalTitle"></h3>
                    <button @click="showModal = false" class="text-slate-400 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                
                <form :action="formAction" method="POST" class="p-6 space-y-4">
                    @csrf
                    <input type="hidden" name="_method" :value="editMode ? 'PUT' : 'POST'">
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1">Tanggal</label>
                        <input type="date" name="date" x-model="formData.date" required
                            class="w-full bg-slate-900/50 border border-slate-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-blue-500 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1">Tipe</label>
                        <select name="type" x-model="formData.type" required
                            class="w-full bg-slate-900/50 border border-slate-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-blue-500 transition-colors">
                            <option value="pemasukan">Pemasukan</option>
                            <option value="pengeluaran">Pengeluaran</option>
                        </select>
                    </div>

                    <div x-show="formData.type == 'pengeluaran'">
                        <label class="block text-sm font-medium text-slate-400 mb-1">Sumber Dana</label>
                        <select name="source_type" x-model="formData.source_type" required
                            class="w-full bg-slate-900/50 border border-slate-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-blue-500 transition-colors">
                            <option value="capital">Modal (Tersedia: Rp {{ number_format($capitalBalance, 0, ',', '.') }})</option>
                            <option value="profit">Laba Bersih (Tersedia: Rp {{ number_format($profitBalance, 0, ',', '.') }})</option>
                        </select>
                        <p class="text-xs text-slate-500 mt-1" x-show="formData.source_type == 'capital'">
                            Saldo Modal: Rp {{ number_format($capitalBalance, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-slate-500 mt-1" x-show="formData.source_type == 'profit'">
                            Saldo Laba Bersih: Rp {{ number_format($profitBalance, 0, ',', '.') }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1">Jumlah (Rp)</label>
                        <input type="number" name="amount" x-model="formData.amount" required min="0" placeholder="0"
                            class="w-full bg-slate-900/50 border border-slate-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-blue-500 transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1">Keterangan</label>
                        <textarea name="description" x-model="formData.description" rows="3" placeholder="Tambahkan catatan..."
                            class="w-full bg-slate-900/50 border border-slate-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-blue-500 transition-colors"></textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <button type="button" @click="showModal = false" 
                            class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-slate-200 rounded-lg transition-colors">
                            Batal
                        </button>
                        <button type="submit" 
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors font-medium">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
