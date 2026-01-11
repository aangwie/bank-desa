@extends('layouts.app')

@section('title', 'Pengaturan Sistem - LKD')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-white">Pengaturan Sistem</h2>
    <p class="text-slate-400">Atur parameter global untuk skema pinjaman dan tabungan.</p>
</div>

<div class="max-w-2xl">
    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-8 shadow-xl">
        <form action="{{ route('settings.update') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Default Bunga Pinjaman (%)</label>
                    <div class="relative">
                        <input type="number" name="interest_rate" value="{{ $settings['interest_rate'] ?? '2.0' }}" step="0.1" required
                               class="w-full bg-[#0f172a] border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500">%</span>
                    </div>
                    <p class="text-[10px] text-slate-500 mt-1">Diterapkan pada setiap angsuran bulanan.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Default Simpanan Wajib (%)</label>
                    <div class="relative">
                        <input type="number" name="savings_rate" value="{{ $settings['savings_rate'] ?? '1.0' }}" step="0.1" required
                               class="w-full bg-[#0f172a] border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500">%</span>
                    </div>
                    <p class="text-[10px] text-slate-500 mt-1">Akumulasi tabungan yang dapat diambil setelah lunas.</p>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-700/50 flex justify-end">
                <button type="submit" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-indigo-600/20 active:scale-[0.98]">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
    
    <div class="mt-8 bg-amber-600/10 border border-amber-500/20 rounded-2xl p-6">
        <div class="flex">
            <svg class="w-6 h-6 text-amber-400 mr-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>
                <h4 class="text-amber-400 font-bold text-sm mb-1">Catatan Penting</h4>
                <p class="text-slate-400 text-xs leading-relaxed">
                    Perubahan pada pengaturan ini hanya akan berdampak pada **pinjaman baru** yang diajukan setelah pengaturan disimpan. 
                    Pinjaman yang sudah berjalan atau dalam proses persetujuan akan tetap menggunakan suku bunga yang ditetapkan sebelumnya.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
