@extends('layouts.app')

@section('title', 'Dashboard - LKD')

@section('content')
<!-- Welcome Stats -->
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-white">Halo, {{ explode(' ', auth()->user()->name)[0] }}!</h2>
        <p class="text-slate-400">Selamat datang kembali di dashboard {{ auth()->user()->role }}.</p>
    </div>
    
    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'pengelola' || auth()->user()->role === 'pengawas')
    <form action="{{ route('dashboard') }}" method="GET" class="flex items-center gap-2 bg-[#1e293b] p-2 rounded-2xl border border-slate-700/50">
        <div class="flex items-center gap-2 px-2">
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Periode:</span>
            <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" 
                   class="bg-transparent border-none text-xs text-slate-200 focus:ring-0 p-0">
            <span class="text-slate-600">s/d</span>
            <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}"
                   class="bg-transparent border-none text-xs text-slate-200 focus:ring-0 p-0">
        </div>
        <button type="submit" class="bg-theme-primary hover:bg-theme-primary-hover text-white p-2 rounded-xl transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </button>
    </form>
    @endif
</div>

<!-- Quick Stats -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'pengelola' || auth()->user()->role === 'pengawas')
        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl">
            <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Total Anggota</p>
            <h3 class="text-2xl font-bold text-white">{{ $stats['total_users'] }}</h3>
        </div>
        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl text-theme-primary/10">
            <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Total Simpanan</p>
            <h3 class="text-2xl font-bold text-theme-primary font-mono text-lg">Rp {{ number_format($stats['total_savings'], 0, ',', '.') }}</h3>
        </div>
        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl">
            <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Pinjaman Aktif</p>
            <h3 class="text-2xl font-bold text-green-400">{{ $stats['active_loans'] }}</h3>
        </div>
        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl">
            <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Pengajuan Menunggu</p>
            <h3 class="text-2xl font-bold text-amber-400">{{ $stats['pending_loans'] }}</h3>
        </div>
    @else
        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl lg:col-span-2">
            <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Total Simpanan Saya</p>
            <h3 class="text-3xl font-bold text-theme-primary">Rp {{ number_format($stats['my_savings'], 0, ',', '.') }}</h3>
        </div>
        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl lg:col-span-2">
            <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Saldo Pinjaman Aktif</p>
            @if($stats['my_active_loan'])
                <h3 class="text-3xl font-bold text-theme-primary">
                    Rp {{ number_format($stats['my_active_loan']->installments->where('status', 'unpaid')->sum('total_amount'), 0, ',', '.') }}
                </h3>
                <p class="text-xs text-slate-500 mt-1">{{ $stats['my_active_loan']->installments->where('status', 'unpaid')->count() }} angsuran tersisa</p>
            @else
                <h3 class="text-3xl font-bold text-slate-600 italic">Tidak Ada Pinjaman Aktif</h3>
            @endif
        </div>
    @endif
</div>

@if(auth()->user()->role === 'admin' || auth()->user()->role === 'pengelola' || auth()->user()->role === 'pengawas')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Profit Report -->
    <div class="p-6 from-theme-primary/20 to-slate-900/60 bg-gradient-to-br rounded-3xl border border-theme-primary/20 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-white">Laporan Laba</h3>
                <p class="text-[10px] text-theme-primary/60 uppercase tracking-widest">Periode: {{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }}</p>
            </div>
            <div class="p-3 bg-theme-primary/20 rounded-2xl text-theme-primary">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2m0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <div class="p-4 bg-slate-800/40 rounded-2xl border border-slate-700/30">
                <p class="text-[10px] text-slate-500 uppercase font-bold tracking-widest mb-1">Pendapatan (Gross)</p>
                <p class="text-lg font-mono text-emerald-400 font-bold">Rp {{ number_format($stats['total_interest'], 0, ',', '.') }}</p>
            </div>
            <div class="p-4 bg-slate-800/40 rounded-2xl border border-slate-700/30">
                <p class="text-[10px] text-slate-500 uppercase font-bold tracking-widest mb-1">Pengeluaran Operasional</p>
                <p class="text-lg font-mono text-red-400 font-bold">Rp {{ number_format($stats['total_operational'], 0, ',', '.') }}</p>
            </div>
            <div class="p-4 bg-slate-800/40 rounded-2xl border border-slate-700/30 md:col-span-1">
                <p class="text-[10px] text-slate-500 uppercase font-bold tracking-widest mb-1">Bunga Dikembalikan</p>
                <p class="text-lg font-mono text-amber-400 font-bold">Rp {{ number_format($stats['total_bonuses'], 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="p-4 bg-indigo-500/10 rounded-2xl border border-indigo-500/20">
            <p class="text-[10px] text-indigo-300 uppercase font-bold tracking-widest mb-1">Laba Bersih (Net Profit)</p>
            <p class="text-2xl font-mono text-white font-bold">Rp {{ number_format($stats['net_profit'], 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Capital Report -->
    <div class="p-6 from-theme-primary/20 to-slate-900/60 bg-gradient-to-br rounded-3xl border border-theme-primary/20 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-white">Laporan Modal</h3>
                <p class="text-[10px] text-theme-primary/60 uppercase tracking-widest">Pergerakan Modal Periode Ini</p>
            </div>
            <div class="p-3 bg-theme-primary/20 rounded-2xl text-theme-primary">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div class="p-4 bg-slate-800/40 rounded-2xl border border-slate-700/30">
                <p class="text-[10px] text-slate-500 uppercase font-bold tracking-widest mb-1">Modal Masuk</p>
                <p class="text-lg font-mono text-emerald-400 font-bold">Rp {{ number_format($stats['total_modal_in'], 0, ',', '.') }}</p>
            </div>
            <div class="p-4 bg-slate-800/40 rounded-2xl border border-slate-700/30">
                <p class="text-[10px] text-slate-500 uppercase font-bold tracking-widest mb-1">Modal Keluar</p>
                <p class="text-lg font-mono text-amber-400 font-bold">Rp {{ number_format($stats['total_modal_out'], 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="p-4 bg-theme-primary/10 rounded-2xl border border-theme-primary/20">
            <p class="text-[10px] text-theme-primary uppercase font-bold tracking-widest mb-1">Selisih Modal (Periode)</p>
            <p class="text-2xl font-mono text-white font-bold">Rp {{ number_format($stats['modal_balance'], 0, ',', '.') }}</p>
        </div>
    </div>
</div>
@endif

@if(auth()->user()->role === 'admin' || auth()->user()->role === 'pengelola')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Profile Info Card -->
    <div class="lg:col-span-1 bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl relative overflow-hidden">
        <div class="absolute top-0 right-0 p-8 opacity-5 pointer-events-none">
             <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
        </div>

        <h3 class="text-lg font-semibold text-white mb-6">Informasi Profil</h3>
        <div class="space-y-4">
            <div>
                <label class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">Nama Lengkap</label>
                <p class="text-slate-200 text-sm mt-0.5">{{ auth()->user()->name }}</p>
            </div>
            <div>
                <label class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">NIK / Email</label>
                <p class="text-slate-200 text-sm mt-0.5">{{ auth()->user()->nik }} <span class="text-slate-600">|</span> {{ auth()->user()->email }}</p>
            </div>
            <div>
                <label class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">Telepon</label>
                <p class="text-slate-200 text-sm mt-0.5">{{ auth()->user()->phone }}</p>
            </div>
            <div>
                <label class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">Kode Internal</label>
                <p class="font-mono text-theme-primary text-sm mt-0.5">{{ auth()->user()->kode }}</p>
            </div>
        </div>
    </div>

    <!-- Login Logs Card -->
    <div class="lg:col-span-2 bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl">
        <h3 class="text-lg font-semibold text-white mb-6">Log Login Terakhir</h3>
        <div class="overflow-x-auto">
            <table id="loginLogsTable" class="w-full text-left">
                <thead>
                    <tr class="text-[10px] text-slate-500 uppercase tracking-widest border-b border-slate-700/50">
                        <th class="pb-3 px-4">Waktu</th>
                        <th class="pb-3 px-4">Nama Pengguna</th>
                        <th class="pb-3 px-4">Alamat IP</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach($loginLogs as $log)
                    <tr class="border-b border-slate-800/50 hover:bg-slate-800/30 transition-colors">
                        <td class="py-3 px-4 text-slate-400">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td class="py-3 px-4 text-slate-200 font-medium">{{ $log->username }}</td>
                        <td class="py-3 px-4 font-mono text-xs text-theme-primary">{{ $log->ip_address }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@else
<!-- Profile Info Card (Original for members) -->
<div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl relative overflow-hidden">
    <div class="absolute top-0 right-0 p-8 opacity-10 pointer-events-none">
         <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
    </div>

    <h3 class="text-lg font-semibold text-white mb-6">Informasi Profil Pengguna</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-4">
            <div>
                <label class="text-xs text-slate-400 uppercase tracking-wider">Nama Lengkap</label>
                <p class="text-slate-200 mt-1">{{ auth()->user()->name }}</p>
            </div>
            <div>
                <label class="text-xs text-slate-400 uppercase tracking-wider">NIK</label>
                <p class="text-slate-200 mt-1">{{ auth()->user()->nik }}</p>
            </div>
            <div>
                <label class="text-xs text-slate-400 uppercase tracking-wider">Alamat Email</label>
                <p class="text-slate-200 mt-1">{{ auth()->user()->email }}</p>
            </div>
        </div>
        <div class="space-y-4">
            <div>
                <label class="text-xs text-slate-400 uppercase tracking-wider">Nomor Telepon</label>
                <p class="text-slate-200 mt-1">{{ auth()->user()->phone }}</p>
            </div>
            <div>
                <label class="text-xs text-slate-400 uppercase tracking-wider">Kode Internal</label>
                <p class="font-mono text-theme-primary mt-1">{{ auth()->user()->kode }}</p>
            </div>
            <div>
                <label class="text-xs text-slate-400 uppercase tracking-wider">Alamat</label>
                <p class="text-slate-200 mt-1">{{ auth()->user()->alamat }}</p>
            </div>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
    $(document).ready(function() {
        if ($('#loginLogsTable').length > 0) {
            $('#loginLogsTable').DataTable({
                "pageLength": 5,
                "lengthMenu": [5, 10, 25, 50],
                "order": [[0, "desc"]],
                "language": {
                    "search": "Cari:",
                    "lengthMenu": "Tampilkan _MENU_ entri",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ log",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Lanjut",
                        "previous": "Kembali"
                    }
                }
            });
        }
    });
</script>
@endpush
@endsection
