@extends('layouts.app')
 
 @section('title', 'Laporan & Neraca')
 
 @section('content')
 <div class="space-y-6" x-data="{ 
     mode: '{{ $mode ?? 'date' }}', 
     reportType: '{{ $reportType ?? 'detail' }}' 
 }">
     <!-- Header & Filter -->
     <div class="bg-white rounded-lg shadow-sm p-6">
         <div class="flex flex-col gap-4">
             <div class="flex justify-between items-center">
                 <div>
                     <h2 class="text-xl font-semibold text-gray-800">Laporan & Neraca</h2>
                     <p class="text-sm text-gray-500">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
                 </div>
             </div>
             
             <form action="{{ route('admin.reports.index') }}" method="GET" class="space-y-4">
                 <!-- Filter Options -->
                 <div class="flex flex-col md:flex-row gap-6 border-t pt-4">
                     <!-- Mode Selection -->
                     <div class="flex flex-col gap-2">
                         <label class="text-sm font-medium text-gray-700">Mode Periode:</label>
                         <div class="flex items-center gap-4">
                             <label class="inline-flex items-center">
                                 <input type="radio" name="mode" value="date" x-model="mode" class="form-radio text-blue-600">
                                 <span class="ml-2 text-sm text-gray-700">Tanggal</span>
                             </label>
                             <label class="inline-flex items-center">
                                 <input type="radio" name="mode" value="month" x-model="mode" class="form-radio text-blue-600">
                                 <span class="ml-2 text-sm text-gray-700">Bulan & Tahun</span>
                             </label>
                             <label class="inline-flex items-center">
                                 <input type="radio" name="mode" value="year" x-model="mode" class="form-radio text-blue-600">
                                 <span class="ml-2 text-sm text-gray-700">Tahun</span>
                             </label>
                         </div>
                     </div>
 
                     <!-- Report Type Selection -->
                     <div class="flex flex-col gap-2">
                         <label class="text-sm font-medium text-gray-700">Jenis Laporan:</label>
                         <div class="flex items-center gap-4">
                             <label class="inline-flex items-center">
                                 <input type="radio" name="report_type" value="detail" x-model="reportType" class="form-radio text-blue-600">
                                 <span class="ml-2 text-sm text-gray-700">Detail</span>
                             </label>
                             <label class="inline-flex items-center">
                                 <input type="radio" name="report_type" value="rekap" x-model="reportType" class="form-radio text-blue-600">
                                 <span class="ml-2 text-sm text-gray-700">Rekap</span>
                             </label>
                         </div>
                     </div>
                 </div>
 
                 <!-- Inputs -->
                 <div class="flex flex-col md:flex-row gap-4 items-end">
                     <!-- Date Range Inputs -->
                     <template x-if="mode === 'date'">
                         <div class="flex gap-4">
                             <div class="flex flex-col gap-1">
                                 <label class="text-sm font-medium text-orange-700">Mulai:</label>
                                 <input type="date" name="start_date" value="{{ $startDate }}" class="rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500 text-sm text-orange-700">
                             </div>
                             <div class="flex flex-col gap-1">
                                 <label class="text-sm font-medium text-orange-700">Sampai:</label>
                                 <input type="date" name="end_date" value="{{ $endDate }}" class="rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500 text-sm text-orange-700">
                             </div>
                         </div>
                     </template>
 
                     <!-- Month/Year Inputs -->
                     <template x-if="mode === 'month'">
                         <div class="flex gap-4">
                             <div class="flex flex-col gap-1">
                                 <label class="text-sm font-medium text-orange-700">Bulan:</label>
                                 <select name="month" class="rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500 text-sm w-32 text-orange-700">
                                     @foreach(range(1, 12) as $m)
                                         <option value="{{ $m }}" {{ (isset($selectedMonth) && $selectedMonth == $m) ? 'selected' : '' }}>
                                             {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                         </option>
                                     @endforeach
                                 </select>
                             </div>
                             <div class="flex flex-col gap-1">
                                 <label class="text-sm font-medium text-orange-700">Tahun:</label>
                                 <select name="year" class="rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500 text-sm w-24 text-orange-700">
                                     @foreach(range(date('Y'), date('Y') - 5) as $y)
                                         <option value="{{ $y }}" {{ (isset($selectedYear) && $selectedYear == $y) ? 'selected' : '' }}>{{ $y }}</option>
                                     @endforeach
                                 </select>
                             </div>
                         </div>
                     </template>
 
                     <!-- Year Only Input -->
                     <template x-if="mode === 'year'">
                         <div class="flex flex-col gap-1">
                             <label class="text-sm font-medium text-orange-700">Tahun:</label>
                             <select name="year" class="rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500 text-sm w-32 text-orange-700" :disabled="mode !== 'year'">
                                 @foreach(range(date('Y'), date('Y') - 5) as $y)
                                     <option value="{{ $y }}" {{ (isset($selectedYear) && $selectedYear == $y) ? 'selected' : '' }}>{{ $y }}</option>
                                 @endforeach
                             </select>
                         </div>
                     </template>
 
                     <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 h-10">
                         Filter
                     </button>
                     
                     <a href="{{ route('admin.reports.print', request()->all()) }}" target="_blank" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-900 flex items-center gap-2 h-10 ml-auto md:ml-0">
                         <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                         </svg>
                         Cetak PDF
                     </a>
                 </div>
             </form>
         </div>
     </div>
 
     <!-- Neraca Summary Cards -->
     <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
         <!-- Aktiva Card -->
         <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 shadow-lg shadow-emerald-200/50 text-white overflow-hidden relative group">
             <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
             <div class="relative z-10">
                 <div class="flex items-center gap-3 mb-6">
                     <div class="p-2 bg-white/20 rounded-xl backdrop-blur-sm">
                         <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                         </svg>
                     </div>
                     <h3 class="text-lg font-bold tracking-tight">Aktiva (Aset)</h3>
                 </div>
                 <div class="space-y-4">
                     <div class="flex justify-between items-center bg-white/10 p-3 rounded-xl backdrop-blur-sm">
                         <span class="text-emerald-50 text-sm font-medium">Kas (Cash)</span>
                         <span class="font-bold">Rp {{ number_format($balanceSheet['assets']['cash'], 0, ',', '.') }}</span>
                     </div>
                     <div class="flex justify-between items-center bg-white/10 p-3 rounded-xl backdrop-blur-sm">
                         <span class="text-emerald-50 text-sm font-medium">Piutang Pinjaman</span>
                         <span class="font-bold">Rp {{ number_format($balanceSheet['assets']['receivables'], 0, ',', '.') }}</span>
                     </div>
                     <div class="pt-4 border-t border-white/20 flex justify-between items-end">
                         <span class="text-xs font-semibold uppercase tracking-wider text-emerald-100">Total Aset</span>
                         <span class="text-2xl font-black">Rp {{ number_format($balanceSheet['assets']['total'], 0, ',', '.') }}</span>
                     </div>
                 </div>
             </div>
         </div>
 
         <!-- Pasiva Card -->
        <div class="bg-gradient-to-br from-rose-500 to-pink-600 rounded-2xl p-6 shadow-lg shadow-rose-200/50 text-white overflow-hidden relative group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-6">
                    <div class="p-2 bg-white/20 rounded-xl backdrop-blur-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold tracking-tight">Pasiva (Kewajiban)</h3>
                </div>
                <div class="space-y-4">
                    <div class="flex justify-between items-center bg-white/10 p-3 rounded-xl backdrop-blur-sm">
                        <span class="text-rose-50 text-sm font-medium">Simpanan Nasabah</span>
                        <span class="font-bold">Rp {{ number_format($balanceSheet['liabilities']['savings'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center bg-white/10 p-3 rounded-xl backdrop-blur-sm">
                        <span class="text-rose-50 text-sm font-medium">Modal Awal</span>
                        <span class="font-bold">Rp {{ number_format($balanceSheet['liabilities']['capital'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center bg-white/10 p-3 rounded-xl backdrop-blur-sm">
                        <span class="text-rose-50 text-sm font-medium">Bunga</span>
                        <span class="font-bold">Rp {{ number_format($balanceSheet['liabilities']['net_interest'], 0, ',', '.') }}</span>
                    </div>
                    <div class="pt-4 border-t border-white/20 flex justify-between items-end">
                        <span class="text-xs font-semibold uppercase tracking-wider text-rose-100">Total Pasiva</span>
                        <span class="text-2xl font-black">Rp {{ number_format($balanceSheet['liabilities']['total'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
 
         <!-- Ekuitas Card -->
         <div class="bg-gradient-to-br from-indigo-500 to-blue-600 rounded-2xl p-6 shadow-lg shadow-indigo-200/50 text-white overflow-hidden relative group">
             <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
             <div class="relative z-10">
                 <div class="flex items-center gap-3 mb-6">
                     <div class="p-2 bg-white/20 rounded-xl backdrop-blur-sm">
                         <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011-1v5m-4 0h4"></path>
                         </svg>
                     </div>
                     <h3 class="text-lg font-bold tracking-tight">Ekuitas (Modal)</h3>
                 </div>
                 <div class="space-y-4">
                     <div class="flex justify-between items-center bg-white/10 p-3 rounded-xl backdrop-blur-sm">
                         <span class="text-indigo-50 text-sm font-medium">Modal Dasar</span>
                         <span class="font-bold">Rp {{ number_format($balanceSheet['equity']['capital'], 0, ',', '.') }}</span>
                     </div>
                     <div class="flex justify-between items-center bg-white/10 p-3 rounded-xl backdrop-blur-sm">
                         <span class="text-indigo-50 text-sm font-medium">Laba Ditahan</span>
                         <span class="font-bold">Rp {{ number_format($balanceSheet['equity']['retained_earnings'], 0, ',', '.') }}</span>
                     </div>
                     <div class="pt-4 border-t border-white/20 flex justify-between items-end">
                         <span class="text-xs font-semibold uppercase tracking-wider text-indigo-100">Total Ekuitas</span>
                         <span class="text-2xl font-black">Rp {{ number_format($balanceSheet['equity']['total'], 0, ',', '.') }}</span>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 
     <!-- Detailed Reports Tabs -->
     <template x-if="reportType === 'detail'">
         <div x-data="{ tab: 'loans' }" class="bg-white rounded-lg shadow-sm">
             <div class="border-b px-6 pt-4">
                 <nav class="-mb-px flex space-x-8 overflow-x-auto">
                     <button @click="tab = 'loans'" :class="{'border-blue-500 text-blue-600': tab === 'loans', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'loans'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                         Pinjaman ({{ $loans->count() }})
                     </button>
                     <button @click="tab = 'installments'" :class="{'border-blue-500 text-blue-600': tab === 'installments', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'installments'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                         Angsuran Masuk ({{ $installments->count() }})
                     </button>
                     <button @click="tab = 'operational'" :class="{'border-blue-500 text-blue-600': tab === 'operational', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'operational'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                         Operasional ({{ $operationals->count() }})
                     </button>
                     <button @click="tab = 'profit'" :class="{'border-blue-500 text-blue-600': tab === 'profit', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'profit'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                         Laba Rugi
                     </button>
                 </nav>
             </div>
 
             <div class="p-6">
                 <!-- Loans Table -->
                 <div x-show="tab === 'loans'">
                     <h4 class="font-medium mb-4 text-gray-900">Laporan Pencairan Pinjaman</h4>
                     <div class="overflow-x-auto">
                         <table id="loansTable" class="min-w-full divide-y divide-gray-200">
                             <thead class="bg-gray-50">
                                 <tr>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nasabah</th>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tenor</th>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bunga</th>
                                 </tr>
                             </thead>
                             <tbody class="bg-white divide-y divide-gray-200">
                                 @forelse($loans as $loan)
                                 <tr>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($loan->disbursed_at)->format('d/m/Y') }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $loan->user->name }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp {{ number_format($loan->amount, 0, ',', '.') }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loan->duration }} Bulan</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loan->interest_rate }}%</td>
                                 </tr>
                                 @empty
                                 <tr>
                                     <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Tidak ada data pinjaman pada periode ini.</td>
                                 </tr>
                                 @endforelse
                             </tbody>
                             @if($loans->count() > 0)
                             <tfoot class="bg-gray-50 font-bold">
                                 <tr>
                                     <td colspan="2" class="px-6 py-4 text-right text-sm text-gray-900 uppercase">Total Pencairan:</td>
                                     <td colspan="3" class="px-6 py-4 text-left text-sm text-gray-900">Rp {{ number_format($loans->sum('amount'), 0, ',', '.') }}</td>
                                 </tr>
                             </tfoot>
                             @endif
                         </table>
                     </div>
                 </div>
 
                 <!-- Installments Table -->
                 <div x-show="tab === 'installments'" style="display: none;">
                     <h4 class="font-medium mb-4 text-gray-900">Laporan Angsuran Masuk</h4>
                     <div class="overflow-x-auto">
                         <table id="installmentsTable" class="min-w-full divide-y divide-gray-200">
                             <thead class="bg-gray-50">
                                 <tr>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Bayar</th>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nasabah</th>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Angsuran Ke</th>
                                     <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Pokok</th>
                                     <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Bunga</th>
                                     <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                 </tr>
                             </thead>
                             <tbody class="bg-white divide-y divide-gray-200">
                                 @forelse($installments as $installment)
                                 <tr>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($installment->paid_at)->format('d/m/Y') }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $installment->loan->user->name }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $installment->installment_number }} / {{ $installment->loan->duration }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">Rp {{ number_format($installment->amount_principal, 0, ',', '.') }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600 text-right">Rp {{ number_format($installment->amount_interest, 0, ',', '.') }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 text-right">Rp {{ number_format($installment->total_amount, 0, ',', '.') }}</td>
                                 </tr>
                                 @empty
                                 <tr>
                                     <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">Tidak ada data angsuran pada periode ini.</td>
                                 </tr>
                                 @endforelse
                             </tbody>
                             @if($installments->count() > 0)
                             <tfoot class="bg-gray-50 font-bold">
                                 <tr>
                                     <td colspan="3" class="px-6 py-4 text-right text-sm text-gray-900 uppercase">Total:</td>
                                     <td class="px-6 py-4 text-right text-sm text-gray-900">Rp {{ number_format($installments->sum('amount_principal'), 0, ',', '.') }}</td>
                                     <td class="px-6 py-4 text-right text-sm text-gray-900">Rp {{ number_format($installments->sum('amount_interest'), 0, ',', '.') }}</td>
                                     <td class="px-6 py-4 text-right text-sm text-gray-900">Rp {{ number_format($installments->sum('total_amount'), 0, ',', '.') }}</td>
                                 </tr>
                             </tfoot>
                             @endif
                         </table>
                     </div>
                 </div>
 
                 <!-- Operational Table -->
                 <div x-show="tab === 'operational'" style="display: none;">
                     <h4 class="font-medium mb-4 text-gray-900">Laporan Operasional</h4>
                     <div class="overflow-x-auto">
                         <table id="operationalTable" class="min-w-full divide-y divide-gray-200">
                             <thead class="bg-gray-50">
                                 <tr>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                                     <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                 </tr>
                             </thead>
                             <tbody class="bg-white divide-y divide-gray-200">
                                 @forelse($operationals as $op)
                                 <tr>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($op->date)->format('d/m/Y') }}</td>
                                     <td class="px-6 py-4 text-sm text-gray-900">{{ $op->description }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm">
                                         <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $op->type === 'pemasukan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                             {{ ucfirst($op->type) }}
                                         </span>
                                     </td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-right {{ $op->type === 'pemasukan' ? 'text-green-600' : 'text-red-600' }}">
                                         Rp {{ number_format($op->amount, 0, ',', '.') }}
                                     </td>
                                 </tr>
                                 @empty
                                 <tr>
                                     <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">Tidak ada data operasional pada periode ini.</td>
                                 </tr>
                                 @endforelse
                             </tbody>
                         </table>
                     </div>
                 </div>
 
                  <!-- Profit Loss Statement -->
                  <div x-show="tab === 'profit'" style="display: none;">
                      <h4 class="font-medium mb-4 text-gray-900">Laporan Laba Rugi</h4>
                      <div class="bg-gray-50 rounded-lg p-6 max-w-2xl mx-auto border border-gray-200">
                          <div class="space-y-4">
                              <!-- Income -->
                              <div>
                                  <h5 class="text-sm font-bold text-gray-700 uppercase mb-2">Pendapatan</h5>
                                  <div class="flex justify-between text-sm py-1 border-b border-gray-200">
                                      <span class="text-gray-600">Pendapatan Bunga (dari Angsuran)</span>
                                      <span class="font-medium">Rp {{ number_format($interestIncome, 0, ',', '.') }}</span>
                                  </div>
                                  <div class="flex justify-between text-sm py-2 font-bold bg-green-50 px-2 -mx-2 rounded mt-1">
                                      <span class="text-green-800">Total Pendapatan</span>
                                      <span class="text-green-900">Rp {{ number_format($interestIncome, 0, ',', '.') }}</span>
                                  </div>
                              </div>

                              <!-- Expenses -->
                              <div>
                                  <h5 class="text-sm font-bold text-gray-700 uppercase mb-2">Beban / Pengeluaran</h5>
                                  @php
                                      $opExpense = $operationals->where('type', 'pengeluaran')->where('source_type', 'profit')->sum('amount');
                                      $bonusNasabah = $bonusRefunds ?? 0;
                                      $totalBeban = $opExpense + $bonusNasabah;
                                      $netProfit = $interestIncome - $totalBeban;
                                  @endphp
                                  <div class="flex justify-between text-sm py-1 border-b border-gray-200">
                                      <span class="text-gray-600">Beban Operasional (Sumber: Laba)</span>
                                      <span class="font-medium">Rp {{ number_format($opExpense, 0, ',', '.') }}</span>
                                  </div>
                                  <div class="flex justify-between text-sm py-1 border-b border-gray-200">
                                      <span class="text-gray-600">Pengembalian Laba ke Nasabah</span>
                                      <span class="font-medium">Rp {{ number_format($bonusNasabah, 0, ',', '.') }}</span>
                                  </div>
                                  <div class="flex justify-between text-sm py-2 font-bold bg-red-50 px-2 -mx-2 rounded mt-1">
                                      <span class="text-red-800">Total Beban</span>
                                      <span class="text-red-900">Rp {{ number_format($totalBeban, 0, ',', '.') }}</span>
                                  </div>
                              </div>

                              <!-- Net Profit -->
                              <div class="pt-4 border-t-2 border-gray-300">
                                  <div class="flex justify-between text-base font-bold">
                                      <span>Laba Bersih (Net Profit)</span>
                                      <span class="{{ $netProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                          Rp {{ number_format($netProfit, 0, ',', '.') }}
                                      </span>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>

             </div>
         </div>
     </template>
 </div>
 @endsection

 @push('scripts')
 <script>
     $(document).ready(function() {
         const dataTableConfig = {
             "language": {
                 "url": "https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json",
                 "search": "",
                 "searchPlaceholder": "Cari data...",
                 "lengthMenu": "_MENU_ per halaman",
                 "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                 "paginate": {
                     "first": "Pertama",
                     "last": "Terakhir",
                     "next": "→",
                     "previous": "←"
                 }
             },
             "pageLength": 10,
             "order": [],
             "responsive": true,
             "dom": '<"flex flex-col md:flex-row justify-between items-center mb-4 gap-4"lf>rt<"flex flex-col md:flex-row justify-between items-center mt-4 gap-4"ip>',
             "drawCallback": function() {
                 $('.dataTables_filter input').addClass('bg-slate-800 border-slate-700 text-white rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none');
                 $('.dataTables_length select').addClass('bg-slate-800 border-slate-700 text-white rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none');
             }
         };

         if ($('#loansTable').length) {
             $('#loansTable').DataTable(dataTableConfig);
         }
         if ($('#installmentsTable').length) {
             $('#installmentsTable').DataTable(dataTableConfig);
         }
         if ($('#operationalTable').length) {
             $('#operationalTable').DataTable(dataTableConfig);
         }
     });
 </script>
 @endpush
