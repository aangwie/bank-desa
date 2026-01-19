@extends('layouts.app')

@section('title', 'Manajemen Tabungan - LKD')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Select2 Dark Mode Customization */
    .select2-container--default .select2-selection--single {
        background-color: #1e293b;
        border-color: #334155;
        color: #fff;
        height: 48px;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #f1f5f9;
        padding-left: 1rem;
        padding-right: 2rem;
        line-height: normal;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 46px;
        right: 0.5rem;
    }
    .select2-dropdown {
        background-color: #1e293b;
        border-color: #334155;
        color: #f1f5f9;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        background-color: #0f172a;
        border-color: #334155;
        color: #fff;
        border-radius: 0.5rem;
    }
    .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: #3b82f6;
        color: white;
    }
    .select2-container--default .select2-results__option[aria-selected=true] {
        background-color: #1e293b;
    }
</style>
@endpush

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-white">Tabungan Nasabah</h2>
    <p class="text-slate-400">Kelola dan pantau seluruh tabungan anggota koperasi.</p>
</div>

<!-- User Selection Form -->
<div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl mb-8">
    <form action="{{ route('admin.management.savings.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
        <div class="flex-1 w-full">
            <label class="block text-sm font-medium text-slate-400 mb-2">Pilih Nasabah</label>
            <select name="user_id" id="userSelect" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="this.form.submit()">
                <option value="">-- Cari Nama Nasabah --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ (request('user_id') == $user->id) ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-600/20 transition-all flex items-center justify-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            Tampilkan
        </button>
    </form>
</div>

@if($selectedUser)
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 transition-all"></div>
            <p class="text-slate-400 text-[10px] uppercase tracking-wider mb-1">Total Tabungan Wajib</p>
            <h3 class="text-2xl font-bold text-white font-mono">Rp {{ number_format($totalMandatory, 0, ',', '.') }}</h3>
            <p class="text-xs text-blue-400 mt-2 flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Akumulasi Masuk
            </p>
        </div>

        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-purple-500/10 rounded-full blur-2xl group-hover:bg-purple-500/20 transition-all"></div>
            <p class="text-slate-400 text-[10px] uppercase tracking-wider mb-1">Total Tabungan Sukarela</p>
            <h3 class="text-2xl font-bold text-white font-mono">Rp {{ number_format($totalVoluntary, 0, ',', '.') }}</h3>
            <p class="text-xs text-purple-400 mt-2 flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Termasuk Bonus & Kelebihan
            </p>
        </div>

        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl relative overflow-hidden group border-l-4 border-l-red-500">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-500/10 rounded-full blur-2xl group-hover:bg-red-500/20 transition-all"></div>
            <p class="text-slate-400 text-[10px] uppercase tracking-wider mb-1">Total Penarikan</p>
            <h3 class="text-2xl font-bold text-red-400 font-mono">Rp {{ number_format($totalWithdrawn, 0, ',', '.') }}</h3>
            <p class="text-xs text-red-400 mt-2 flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                Dana yang Diambil Nasabah
            </p>
        </div>

        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl relative overflow-hidden group border-l-4 border-l-green-500">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-green-500/10 rounded-full blur-2xl group-hover:bg-green-500/20 transition-all"></div>
            <p class="text-slate-400 text-[10px] uppercase tracking-wider mb-1">Total Tabungan Bersih</p>
            <h3 class="text-2xl font-bold text-green-400 font-mono">Rp {{ number_format($totalNet, 0, ',', '.') }}</h3>
            <p class="text-xs text-slate-500 mt-2 italic">
                Wajib + Sukarela - Penarikan
            </p>
        </div>
    </div>

    <!-- Transaction Table -->
    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden">
        <div class="p-6 border-b border-slate-700/50 flex flex-col md:flex-row justify-between gap-4">
            <h3 class="text-lg font-bold text-white">Riwayat Transaksi: <span class="text-blue-400">{{ $selectedUser->name }}</span></h3>
            
            <form method="GET" class="flex gap-2">
                <input type="hidden" name="user_id" value="{{ request('user_id') }}">
                <select name="type" class="bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-sm text-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="this.form.submit()">
                    <option value="">Semua Tipe</option>
                    <option value="mandatory" {{ request('type') == 'mandatory' ? 'selected' : '' }}>Wajib</option>
                    <option value="voluntary" {{ request('type') == 'voluntary' ? 'selected' : '' }}>Sukarela</option>
                    <option value="withdrawal" {{ request('type') == 'withdrawal' ? 'selected' : '' }}>Penarikan</option>
                </select>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari keterangan..." 
                           class="bg-slate-800 border border-slate-700 rounded-xl pl-10 pr-4 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500 w-full md:w-64">
                    <svg class="w-4 h-4 text-slate-500 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-800/50 border-b border-slate-700/50 text-slate-400 uppercase text-[10px] tracking-widest">
                        <th class="px-6 py-4 font-bold">Tanggal</th>
                        <th class="px-6 py-4 font-bold">Tipe</th>
                        <th class="px-6 py-4 font-bold">Keterangan</th>
                        <th class="px-6 py-4 font-bold text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($savings as $saving)
                        <tr class="hover:bg-slate-700/20 transition-colors">
                            <td class="px-6 py-4 text-xs text-slate-500 whitespace-nowrap">
                                {{ $saving->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                @if($saving->type === 'mandatory')
                                    <span class="px-2 py-1 text-[10px] font-bold bg-blue-500/10 text-blue-400 rounded-lg uppercase tracking-wider">Wajib</span>
                                @elseif($saving->type === 'voluntary')
                                    <span class="px-2 py-1 text-[10px] font-bold bg-purple-500/10 text-purple-400 rounded-lg uppercase tracking-wider">Sukarela</span>
                                @elseif($saving->type === 'withdrawal')
                                    <span class="px-2 py-1 text-[10px] font-bold bg-red-500/10 text-red-400 rounded-lg uppercase tracking-wider">Penarikan</span>
                                @else
                                    <span class="px-2 py-1 text-[10px] font-bold bg-slate-500/10 text-slate-400 rounded-lg uppercase tracking-wider">{{ $saving->type }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400 max-w-xs truncate" title="{{ $saving->description }}">
                                {{ $saving->description }}
                            </td>
                            <td class="px-6 py-4 text-right font-mono text-sm {{ $saving->type === 'withdrawal' ? 'text-red-400' : 'text-green-400' }}">
                                {{ $saving->type === 'withdrawal' ? '-' : '+' }} Rp {{ number_format($saving->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-500">
                                Tidak ada data transaksi tabungan untuk nasabah ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($savings->hasPages())
            <div class="p-4 border-t border-slate-700/50">
                {{ $savings->withQueryString()->links() }}
            </div>
        @endif
    </div>
@else
    <div class="flex flex-col items-center justify-center py-20 bg-[#1e293b] rounded-3xl border border-slate-700/50 border-dashed">
        <div class="w-16 h-16 bg-slate-800 rounded-full flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        <h3 class="text-xl font-bold text-white mb-2">Pilih Nasabah</h3>
        <p class="text-slate-400 text-sm max-w-md text-center">Silakan pilih nama nasabah di atas untuk melihat detail total tabungan dan riwayat transaksi mereka.</p>
    </div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#userSelect').select2({
            placeholder: "-- Cari Nama Nasabah --",
            allowClear: true,
            width: '100%'
        });
    });
</script>
@endpush
