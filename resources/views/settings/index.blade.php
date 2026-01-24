@extends('layouts.app')

@section('title', 'Pengaturan Sistem - LKD')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-white">Pengaturan Sistem</h2>
    <p class="text-slate-400">Atur parameter global untuk skema pinjaman dan tabungan.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Configuration Summary -->
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-slate-800/50 rounded-3xl border border-slate-700/50 overflow-hidden shadow-xl">
            <div class="p-6 border-b border-slate-700/50 bg-slate-900/30">
                <h3 class="text-sm font-bold text-indigo-400 uppercase tracking-wider">Parameter Saat Ini</h3>
            </div>
            <div class="p-0">
                <table class="w-full text-sm">
                    <tbody class="divide-y divide-slate-700/50">
                        <tr>
                            <td class="px-6 py-4 text-slate-400 font-medium whitespace-nowrap">Bunga Default</td>
                            <td class="px-6 py-4 text-right text-white font-bold">{{ $settings['interest_rate'] ?? '2.0' }}%</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-slate-400 font-medium whitespace-nowrap">Simpanan Wajib</td>
                            <td class="px-6 py-4 text-right text-white font-bold">{{ $settings['savings_rate'] ?? '1.0' }}%</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-slate-400 font-medium whitespace-nowrap">Durasi Default</td>
                            <td class="px-6 py-4 text-right text-white font-bold">{{ $settings['loan_duration'] ?? '12' }} Bln</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-amber-600/10 border border-amber-500/20 rounded-2xl p-6">
            <div class="flex">
                <svg class="w-5 h-5 text-amber-400 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <h4 class="text-amber-400 font-bold text-xs mb-1">Catatan Penting</h4>
                    <p class="text-slate-400 text-[10px] leading-relaxed">
                        Data ini digunakan sebagai **fallback** jika tidak ada skema kustom yang sesuai dengan durasi yang dipilih nasabah.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Forms & Management -->
    <div class="lg:col-span-2 space-y-8">
        
        <!-- Global Parameter Form -->
        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-8 shadow-xl">
            <h3 class="text-lg font-bold text-white mb-6 flex items-center">
                <svg class="w-5 h-5 mr-3 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37a1.724 1.724 0 002.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Perbarui Parameter Global
            </h3>
            <form action="{{ route('settings.update') }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Bunga Default (%)</label>
                        <div class="relative">
                            <input type="number" name="interest_rate" value="{{ $settings['interest_rate'] ?? '2.0' }}" step="0.1" required
                                   class="w-full bg-[#0f172a] border border-slate-700 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500/50 transition-all font-medium">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-600 text-xs">%</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Simpanan Wajib Default (%)</label>
                        <div class="relative">
                            <input type="number" name="savings_rate" value="{{ $settings['savings_rate'] ?? '1.0' }}" step="0.1" required
                                   class="w-full bg-[#0f172a] border border-slate-700 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500/50 transition-all font-medium">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-600 text-xs">%</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Durasi Default (Bln)</label>
                        <div class="relative">
                            <input type="number" name="loan_duration" value="{{ $settings['loan_duration'] ?? '12' }}" min="1" required
                                   class="w-full bg-[#0f172a] border border-slate-700 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500/50 transition-all font-medium">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-600 text-xs">Bln</span>
                        </div>
                    </div>
                </div>

                @if(auth()->user()->role !== 'pengawas')
                <div class="pt-6 border-t border-slate-700/50 flex justify-end">
                    <button type="submit" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-indigo-600/20 active:scale-[0.98]">
                        Simpan Perubahan
                    </button>
                </div>
                @endif
            </form>
        </div>

        <!-- Loan Schemes Management -->
        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 overflow-hidden shadow-xl" x-data="{ openModal: false, editingScheme: null }">
            <div class="p-8 border-b border-slate-700/50 flex justify-between items-center bg-slate-900/20 text-balance">
                <div>
                    <h3 class="text-lg font-bold text-white flex items-center">
                        <svg class="w-5 h-5 mr-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        Skema Pinjaman Kustom
                    </h3>
                    <p class="text-[10px] text-slate-500 mt-1 uppercase tracking-wider font-bold">Kustomisasi bunga & simpanan per durasi</p>
                </div>
                @if(auth()->user()->role !== 'pengawas')
                <button @click="openModal = true; editingScheme = null" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg transition-all shadow-lg shadow-emerald-600/20 flex items-center">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Skema
                </button>
                @endif
            </div>

            <div class="p-0">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900/40 text-[10px] font-bold text-slate-500 uppercase tracking-widest border-b border-slate-700/50">
                            <th class="px-8 py-4">Durasi Pinjaman</th>
                            <th class="px-8 py-4">Bunga (per Bln)</th>
                            <th class="px-8 py-4">S. Wajib (per Bln)</th>
                            @if(auth()->user()->role !== 'pengawas')
                            <th class="px-8 py-4 text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50 text-sm">
                        @forelse($loanSchemes as $scheme)
                        <tr class="hover:bg-slate-800/30 transition-colors group">
                            <td class="px-8 py-5">
                                <span class="text-white font-bold leading-none">{{ $scheme->duration }}</span>
                                <span class="text-slate-500 text-xs ml-1 font-medium">Bulan</span>
                            </td>
                            <td class="px-8 py-5">
                                <p class="text-indigo-400 font-bold leading-none">{{ $scheme->interest_rate }}%</p>
                            </td>
                            <td class="px-8 py-5">
                                <p class="text-emerald-400 font-bold leading-none">{{ $scheme->savings_rate }}%</p>
                            </td>
                            @if(auth()->user()->role !== 'pengawas')
                            <td class="px-8 py-5">
                                <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-all duration-200">
                                    <button @click='editingScheme = @json($scheme); openModal = true' class="p-2 text-slate-400 hover:text-white hover:bg-slate-700 rounded-lg transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <form action="{{ route('admin.management.loan-schemes.destroy', $scheme) }}" method="POST" class="inline" onsubmit="return confirm('Hapus skema durasi {{ $scheme->duration }} bulan?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-slate-400 hover:text-red-400 hover:bg-red-400/10 rounded-lg transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-16 text-center">
                                <p class="text-slate-500 text-xs italic font-medium uppercase tracking-widest">Belum ada skema durasi kustom.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Modal Scheme -->
            <div x-show="openModal" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" @click="openModal = false; editingScheme = null"></div>
                
                <div class="relative bg-slate-900 border border-slate-700/50 rounded-[2.5rem] w-full max-w-sm shadow-2xl overflow-hidden"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-8"
                     x-transition:enter-end="opacity-100 translate-y-0 text-balance">
                    
                    <div class="p-8 border-b border-slate-800 bg-slate-950/50 flex justify-between items-center text-balance">
                        <h4 class="text-white font-bold text-lg" x-text="editingScheme ? 'Edit Skema Durasi' : 'Tambah Skema Durasi'"></h4>
                        <button @click="openModal = false; editingScheme = null" class="text-slate-500 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form :action="editingScheme ? `{{ url('admin/management/loan-schemes') }}/${editingScheme.id}` : `{{ route('admin.management.loan-schemes.store') }}`" 
                          method="POST" class="p-8 space-y-5">
                        @csrf
                        <template x-if="editingScheme">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Durasi (Bulan)</label>
                            <div class="relative">
                                <input type="number" name="duration" required min="1" :value="editingScheme ? editingScheme.duration : ''"
                                       class="w-full bg-slate-800/50 border border-slate-700 rounded-2xl px-5 py-3.5 text-white focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 outline-none transition-all font-bold">
                                <span class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-600 text-xs">Bln</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Bunga per Angsuran (%)</label>
                            <div class="relative">
                                <input type="number" name="interest_rate" required step="0.01" min="0" :value="editingScheme ? editingScheme.interest_rate : ''"
                                       class="w-full bg-slate-800/50 border border-slate-700 rounded-2xl px-5 py-3.5 text-white focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 outline-none transition-all font-bold text-indigo-400">
                                <span class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-600 text-xs">%</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">S. Wajib per Angsuran (%)</label>
                            <div class="relative">
                                <input type="number" name="savings_rate" required step="0.01" min="0" :value="editingScheme ? editingScheme.savings_rate : ''"
                                       class="w-full bg-slate-800/50 border border-slate-700 rounded-2xl px-5 py-3.5 text-white focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 outline-none transition-all font-bold text-emerald-400">
                                <span class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-600 text-xs">%</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-2xl transition-all shadow-xl shadow-indigo-600/20 active:scale-[0.98] mt-4 flex justify-center items-center shadow-indigo-600/30">
                            <span x-text="editingScheme ? 'Perbarui Skema' : 'Simpan Skema Baru'"></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
