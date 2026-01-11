@extends('layouts.app')

@section('title', 'Manajemen Modal - LKD')

@section('content')
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-white">Manajemen Modal</h2>
            <p class="text-slate-400">Kelola sumber dana untuk pinjaman nasabah.</p>
        </div>
        <button @click="$dispatch('open-modal', 'add-capital')"
            class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-all duration-200 flex items-center shadow-lg shadow-blue-600/20">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Modal
        </button>
    </div>

    <!-- Stats Card -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700/50 rounded-3xl p-6 shadow-xl">
            <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mb-1">Total Modal Masuk</p>
            <h3 class="text-2xl font-bold text-white">Rp {{ number_format($initialCapitalPool, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700/50 rounded-3xl p-6 shadow-xl">
            <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mb-1">Tercairkan (Pinjaman)</p>
            <h3 class="text-2xl font-bold text-red-400">Rp {{ number_format($totalDisbursed, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700/50 rounded-3xl p-6 shadow-xl">
            <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mb-1">Pokok Kembali</p>
            <h3 class="text-2xl font-bold text-emerald-400">Rp {{ number_format($totalRepaidPrincipal, 0, ',', '.') }}</h3>
        </div>
        <div
            class="bg-gradient-to-br from-blue-600 to-indigo-700 border border-blue-500/30 rounded-3xl p-6 shadow-xl relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-blue-100 text-[10px] font-bold uppercase tracking-widest mb-1">Sisa Kas Modal</p>
                <h3 class="text-2xl font-bold text-white">Rp {{ number_format($currentPool, 0, ',', '.') }}</h3>
            </div>
            <div class="absolute top-0 right-0 p-4 opacity-10">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Capitals Table -->
    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 overflow-hidden shadow-xl p-6">
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-white">Riwayat Perubahan Modal</h3>
        </div>
        <div class="overflow-x-auto">
            <table id="capitalsTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-800/50 text-xs font-semibold text-slate-400 uppercase tracking-wider">
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Keterangan</th>
                        <th class="px-6 py-4">Jenis</th>
                        <th class="px-6 py-4 text-right">Jumlah (Rp)</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50 text-sm">
                    @forelse($capitals as $cap)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="px-6 py-4 text-slate-400">{{ $cap->created_at->format('d M Y H:i') }}</td>
                            <td class="px-6 py-4 text-slate-200">{{ $cap->description }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg
                                    {{ $cap->type === 'in' ? 'bg-green-400/10 text-green-400' : 'bg-red-400/10 text-red-400' }}">
                                    {{ $cap->type === 'in' ? 'MASUK' : 'KELUAR' }}
                                </span>
                            </td>
                            <td
                                class="px-6 py-4 text-right font-semibold {{ $cap->type === 'in' ? 'text-emerald-400' : 'text-red-400' }}">
                                {{ $cap->type === 'in' ? '+' : '-' }} {{ number_format($cap->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if(auth()->user()->role === 'admin')
                                    <form action="{{ route('financial.capitals.destroy', $cap) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus data modal ini?')">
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400 italic">Belum ada data modal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                $('#capitalsTable').DataTable({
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

    <!-- Modal Logic (Alpine.js) -->
    <div x-data="{ showModal: false }" @open-modal.window="if($event.detail === 'add-capital') showModal = true"
        x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="showModal = false"></div>

        <div class="relative bg-[#1e293b] rounded-3xl border border-slate-700/50 w-full max-w-lg shadow-2xl overflow-hidden"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100">
            <div class="p-6 border-b border-slate-700/50 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-white">Tambah / Sesuaikan Modal</h3>
                <button @click="showModal = false" class="text-slate-400 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('financial.capitals.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Jumlah (Rp)</label>
                    <input type="number" name="amount" required step="1"
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50"
                        placeholder="contoh: 10000000">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Jenis Perubahan</label>
                    <select name="type" required
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                        <option value="in">Modal Masuk / Penambahan</option>
                        <option value="out">Modal Keluar / Penyesuaian</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Keterangan</label>
                    <input type="text" name="description" required
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50"
                        placeholder="contoh: Modal Awal, Penambahan Laba Akhir Tahun">
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <button type="button" @click="showModal = false"
                        class="px-6 py-2.5 text-slate-400 hover:text-white transition-colors">Batal</button>
                    <button type="submit"
                        class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all shadow-lg shadow-blue-600/20">Simpan
                        Data</button>
                </div>
            </form>
        </div>
    </div>
@endsection