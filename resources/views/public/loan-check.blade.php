<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Sisa Angsuran - LKD</title>
    @php
        $iconPath = 'storage/system/icon.png';
        $favicon = file_exists(public_path($iconPath)) ? asset($iconPath) . '?v=' . time() : asset('favicon.ico');
    @endphp
    <link rel="icon" href="{{ $favicon }}">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#0f172a] flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-2xl">
        <div class="text-center mb-10">
            <a href="/" class="inline-flex items-center justify-center w-16 h-16 bg-slate-800 rounded-2xl mb-4 hover:bg-slate-700 transition-colors">
                <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h1 class="text-3xl font-bold text-white tracking-tight">Cek Sisa Angsuran</h1>
            <p class="text-slate-400 mt-2">Masukkan NIK dan Kode Internal Anda</p>
        </div>

        <div class="bg-[#1e293b] rounded-3xl p-8 shadow-2xl border border-slate-700/50 backdrop-blur-sm">
            @if(session('error'))
                <div class="bg-red-500/10 border border-red-500/20 rounded-xl p-4 mb-6 flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <p class="text-red-400 text-sm">{{ session('error') }}</p>
                </div>
            @endif

            <form action="{{ route('public.loan.check') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">NIK (Nomor Induk Kependudukan)</label>
                    <input type="text" name="nik" value="{{ request('nik') }}" required minlength="16" maxlength="16"
                           class="w-full bg-[#0f172a] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all font-mono"
                           placeholder="Masukkan 16 digit NIK">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Kode Internal</label>
                    <input type="text" name="kode" value="{{ request('kode') }}" required maxlength="5"
                           class="w-full bg-[#0f172a] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all font-mono uppercase"
                           placeholder="5 Digit">
                </div>
                <div class="md:col-span-3">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3.5 rounded-xl shadow-lg hover:shadow-blue-500/20 transition-all">
                        Cek Status
                    </button>
                </div>
            </form>

            @if(isset($loan))
                <div class="border-t border-slate-700/50 pt-8 mt-8">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <p class="text-slate-400 text-xs uppercase tracking-widest font-bold">Total Pinjaman</p>
                            <p class="text-xl font-bold text-white font-mono">Rp {{ number_format($loan->amount, 0, ',', '.') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-slate-400 text-xs uppercase tracking-widest font-bold">Status</p>
                            <span class="inline-block px-3 py-1 bg-green-500/10 text-green-400 rounded-lg text-xs font-bold uppercase tracking-wider mt-1">
                                {{ $loan->status }}
                            </span>
                        </div>
                    </div>

                    <div class="bg-[#0f172a] rounded-2xl overflow-hidden border border-slate-700/50">
                        <table class="w-full text-left">
                            <thead class="bg-slate-800/50 border-b border-slate-700/50">
                                <tr>
                                    <th class="px-4 py-3 text-[10px] uppercase tracking-widest text-slate-400 font-bold">Angsuran Ke</th>
                                    <th class="px-4 py-3 text-[10px] uppercase tracking-widest text-slate-400 font-bold text-right">Jumlah</th>
                                    <th class="px-4 py-3 text-[10px] uppercase tracking-widest text-slate-400 font-bold text-center">Status</th>
                                    <th class="px-4 py-3 text-[10px] uppercase tracking-widest text-slate-400 font-bold text-right">Tanggal Bayar</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-700/50">
                                @forelse($loan->installments as $installment)
                                    <tr class="hover:bg-slate-800/20 transition-colors">
                                        <td class="px-4 py-3 text-sm text-white font-medium">
                                            #{{ $installment->installment_number }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-slate-300 font-mono text-right">
                                            Rp {{ number_format($installment->total_amount, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            @if($installment->status == 'paid')
                                                <span class="text-[10px] font-bold text-green-400 bg-green-500/10 px-2 py-0.5 rounded uppercase tracking-wider">Lunas</span>
                                            @else
                                                <span class="text-[10px] font-bold text-slate-500 bg-slate-700/30 px-2 py-0.5 rounded uppercase tracking-wider">Belum</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-xs text-slate-500 text-right">
                                            {{ $installment->paid_at ? \Carbon\Carbon::parse($installment->paid_at)->format('d/m/Y') : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-slate-500 text-sm italic">Belum ada data angsuran.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
