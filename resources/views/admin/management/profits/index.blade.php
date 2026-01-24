@extends('layouts.app')

@section('title', 'Manajemen Laba - LKD')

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
        source: '',
        date: '{{ date('Y-m-d') }}',
        description: ''
    },
    openModal(mode, data = null) {
        this.showModal = true;
        this.editMode = mode === 'edit';
        this.modalTitle = mode === 'edit' ? 'Edit Data Laba' : 'Tambah Laba Baru';
        
        if (mode === 'edit' && data) {
            this.formData = {
                id: data.id,
                amount: data.amount,
                source: data.source,
                date: data.date,
                description: data.description
            };
            this.formAction = '{{ route('admin.management.profits.index') }}/' + data.id;
            this.formMethod = 'PUT';
        } else {
            this.resetForm();
            this.formAction = '{{ route('admin.management.profits.store') }}';
            this.formMethod = 'POST';
        }
    },
    resetForm() {
        this.formData = {
            id: null,
            amount: '',
            source: '',
            date: '{{ date('Y-m-d') }}',
            description: ''
        };
    }
}">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Manajemen Laba</h1>
            <p class="text-slate-400">Kelola data laba yang diperoleh.</p>
        </div>
        @if(auth()->user()->role !== 'pengawas')
        <button @click="openModal('create')" 
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Laba
        </button>
        @endif
    </div>

    <!-- Balance Summary -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-blue-600/10 border border-blue-500/20 rounded-xl p-6">
            <h3 class="text-blue-400 text-sm font-medium mb-1">Total Laba Kotor</h3>
            <p class="text-2xl font-bold text-white">Rp {{ number_format($totalLabaKotor, 0, ',', '.') }}</p>
        </div>
        <div class="bg-amber-600/10 border border-amber-500/20 rounded-xl p-6">
            <h3 class="text-amber-400 text-sm font-medium mb-1">Pengembalian Laba ke Nasabah</h3>
            <p class="text-2xl font-bold text-white">Rp {{ number_format($totalPengembalian, 0, ',', '.') }}</p>
        </div>
        <div class="bg-red-600/10 border border-red-500/20 rounded-xl p-6">
            <h3 class="text-red-400 text-sm font-medium mb-1">Laba Diambil Operasional</h3>
            <p class="text-2xl font-bold text-white">Rp {{ number_format($labaOperasional, 0, ',', '.') }}</p>
        </div>
        <div class="bg-green-600/10 border border-green-500/20 rounded-xl p-6 shadow-lg shadow-green-500/5">
            <h3 class="text-green-400 text-sm font-medium mb-1">Total Laba Bersih</h3>
            <p class="text-2xl font-bold text-white">Rp {{ number_format($totalLabaBersih, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="bg-slate-800 rounded-xl border border-slate-700 overflow-hidden mb-6">
        <div class="p-6">
            <!-- Table content will be inside table div below -->
        </div>

        <div class="overflow-x-auto p-6 pt-0">
            <table id="profitTable" class="w-full text-left text-slate-300">
                <thead class="bg-slate-900/50 text-slate-400 uppercase text-xs font-semibold">
                    <tr>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Sumber</th>
                        <th class="px-6 py-4">Keterangan</th>
                        <th class="px-6 py-4 text-right">Jumlah</th>
                        @if(auth()->user()->role !== 'pengawas')
                        <th class="px-6 py-4 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @forelse($profits as $profit)
                        <tr class="hover:bg-slate-700/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($profit->date)->format('d/m/Y') }}</td>
                            <td class="px-6 py-4">{{ $profit->source }}</td>
                            <td class="px-6 py-4">{{ $profit->description ?? '-' }}</td>
                            <td class="px-6 py-4 text-right font-medium {{ $profit->amount < 0 ? 'text-red-400' : 'text-green-400' }}">
                                Rp {{ number_format($profit->amount, 0, ',', '.') }}
                            </td>
                            @if(auth()->user()->role !== 'pengawas')
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <button @click="openModal('edit', {{ $profit }})" 
                                        class="p-2 bg-blue-500/10 text-blue-400 hover:bg-blue-500 hover:text-white rounded-lg transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <form action="{{ route('admin.management.profits.destroy', $profit) }}" method="POST" 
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
                                Belum ada data laba.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Manual Pagination removed for DataTables -->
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
                        <label class="block text-sm font-medium text-slate-400 mb-1">Sumber</label>
                        <input type="text" name="source" x-model="formData.source" required placeholder="Contoh: Bagi Hasil"
                            class="w-full bg-slate-900/50 border border-slate-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-blue-500 transition-colors">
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
@push('scripts')
<script>
    $(document).ready(function() {
        $('#profitTable').DataTable({
            responsive: true,
            order: [[0, 'desc']], // Sort by date by default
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
@endsection
