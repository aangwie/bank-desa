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
 
     <!-- Neraca Summary -->
     <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
         <!-- Assets -->
         <div class="bg-green-50 rounded-lg p-6 border border-green-100">
             <h3 class="text-lg font-semibold text-green-800 mb-4">Aktiva (Aset)</h3>
             <div class="space-y-3">
                 <div class="flex justify-between text-sm">
                     <span class="text-green-700">Kas (Cash)</span>
                     <span class="font-bold text-green-900">Rp {{ number_format($balanceSheet['assets']['cash'], 0, ',', '.') }}</span>
                 </div>
                 <div class="flex justify-between text-sm">
                     <span class="text-green-700">Piutang Pinjaman</span>
                     <span class="font-bold text-green-900">Rp {{ number_format($balanceSheet['assets']['receivables'], 0, ',', '.') }}</span>
                 </div>
                 <div class="pt-3 border-t border-green-200 flex justify-between">
                     <span class="font-bold text-green-800">Total Aset</span>
                     <span class="font-bold text-green-900 text-lg">Rp {{ number_format($balanceSheet['assets']['total'], 0, ',', '.') }}</span>
                 </div>
             </div>
         </div>
 
         <!-- Liabilities -->
         <div class="bg-red-50 rounded-lg p-6 border border-red-100">
             <h3 class="text-lg font-semibold text-red-800 mb-4">Pasiva (Kewajiban)</h3>
             <div class="space-y-3">
                 <div class="flex justify-between text-sm">
                     <span class="text-red-700">Simpanan Nasabah</span>
                     <span class="font-bold text-red-900">Rp {{ number_format($balanceSheet['liabilities']['savings'], 0, ',', '.') }}</span>
                 </div>
                 <div class="pt-3 border-t border-red-200 flex justify-between mt-auto">
                     <span class="font-bold text-red-800">Total Kewajiban</span>
                     <span class="font-bold text-red-900 text-lg">Rp {{ number_format($balanceSheet['liabilities']['total'], 0, ',', '.') }}</span>
                 </div>
             </div>
         </div>
 
         <!-- Equity -->
         <div class="bg-blue-50 rounded-lg p-6 border border-blue-100">
             <h3 class="text-lg font-semibold text-blue-800 mb-4">Ekuitas (Modal)</h3>
             <div class="space-y-3">
                 <div class="flex justify-between text-sm">
                     <span class="text-blue-700">Modal Dasar</span>
                     <span class="font-bold text-blue-900">Rp {{ number_format($balanceSheet['equity']['capital'], 0, ',', '.') }}</span>
                 </div>
                 <div class="flex justify-between text-sm">
                     <span class="text-blue-700">Laba Ditahan</span>
                     <span class="font-bold text-blue-900">Rp {{ number_format($balanceSheet['equity']['retained_earnings'], 0, ',', '.') }}</span>
                 </div>
                 <div class="pt-3 border-t border-blue-200 flex justify-between">
                     <span class="font-bold text-blue-800">Total Ekuitas</span>
                     <span class="font-bold text-blue-900 text-lg">Rp {{ number_format($balanceSheet['equity']['total'], 0, ',', '.') }}</span>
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
                         <table class="min-w-full divide-y divide-gray-200">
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
                                 @if($loans->count() > 0)
                                 <tr class="bg-gray-50 font-bold">
                                     <td colspan="2" class="px-6 py-4 text-right text-sm text-gray-900">Total Pencairan:</td>
                                     <td colspan="3" class="px-6 py-4 text-left text-sm text-gray-900">Rp {{ number_format($loans->sum('amount'), 0, ',', '.') }}</td>
                                 </tr>
                                 @endif
                             </tbody>
                         </table>
                     </div>
                 </div>
 
                 <!-- Installments Table -->
                 <div x-show="tab === 'installments'" style="display: none;">
                     <h4 class="font-medium mb-4 text-gray-900">Laporan Angsuran Masuk</h4>
                     <div class="overflow-x-auto">
                         <table class="min-w-full divide-y divide-gray-200">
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
                                 @if($installments->count() > 0)
                                 <tr class="bg-gray-50 font-bold">
                                     <td colspan="3" class="px-6 py-4 text-right text-sm text-gray-900">Total:</td>
                                     <td class="px-6 py-4 text-right text-sm text-gray-900">Rp {{ number_format($installments->sum('amount_principal'), 0, ',', '.') }}</td>
                                     <td class="px-6 py-4 text-right text-sm text-gray-900">Rp {{ number_format($installments->sum('amount_interest'), 0, ',', '.') }}</td>
                                     <td class="px-6 py-4 text-right text-sm text-gray-900">Rp {{ number_format($installments->sum('total_amount'), 0, ',', '.') }}</td>
                                 </tr>
                                 @endif
                             </tbody>
                         </table>
                     </div>
                 </div>
 
                 <!-- Operational Table -->
                 <div x-show="tab === 'operational'" style="display: none;">
                     <h4 class="font-medium mb-4 text-gray-900">Laporan Operasional</h4>
                     <div class="overflow-x-auto">
                         <table class="min-w-full divide-y divide-gray-200">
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
                                 @php
                                     $opIncome = $operationals->where('type', 'pemasukan')->sum('amount');
                                     $profitOther = $profits->sum('amount');
                                 @endphp
                                 <div class="flex justify-between text-sm py-1 border-b border-gray-200">
                                     <span class="text-gray-600">Pendapatan Operasional Lain</span>
                                     <span class="font-medium">Rp {{ number_format($opIncome, 0, ',', '.') }}</span>
                                 </div>
                                 <div class="flex justify-between text-sm py-1 border-b border-gray-200">
                                     <span class="text-gray-600">Laba Lainnya</span>
                                     <span class="font-medium">Rp {{ number_format($profitOther, 0, ',', '.') }}</span>
                                 </div>
                                 <div class="flex justify-between text-sm py-2 font-bold bg-green-50 px-2 -mx-2 rounded mt-1">
                                     <span class="text-green-800">Total Pendapatan</span>
                                     <span class="text-green-900">Rp {{ number_format($interestIncome + $opIncome + $profitOther, 0, ',', '.') }}</span>
                                 </div>
                             </div>
 
                             <!-- Expenses -->
                             <div>
                                 <h5 class="text-sm font-bold text-gray-700 uppercase mb-2">Beban / Pengeluaran</h5>
                                 @php
                                     $opExpense = $operationals->where('type', 'pengeluaran')->sum('amount');
                                 @endphp
                                 <div class="flex justify-between text-sm py-1 border-b border-gray-200">
                                     <span class="text-gray-600">Beban Operasional</span>
                                     <span class="font-medium">Rp {{ number_format($opExpense, 0, ',', '.') }}</span>
                                 </div>
                                 <div class="flex justify-between text-sm py-2 font-bold bg-red-50 px-2 -mx-2 rounded mt-1">
                                     <span class="text-red-800">Total Beban</span>
                                     <span class="text-red-900">Rp {{ number_format($opExpense, 0, ',', '.') }}</span>
                                 </div>
                             </div>
 
                             <!-- Net Profit -->
                             <div class="pt-4 border-t-2 border-gray-300">
                                 <div class="flex justify-between text-base font-bold">
                                     <span>Laba Bersih (Net Profit)</span>
                                     <span class="{{ ($interestIncome + $opIncome + $profitOther - $opExpense) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                         Rp {{ number_format(($interestIncome + $opIncome + $profitOther) - $opExpense, 0, ',', '.') }}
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
