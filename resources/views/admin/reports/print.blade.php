<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - {{ date('d M Y') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { -webkit-print-color-adjust: exact; }
            .no-print { display: none; }
        }
        body { font-family: 'Times New Roman', serif; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; font-size: 12px; }
        th { background-color: #f3f3f3; }
        h1, h2, h3 { text-align: center; margin: 10px 0; }
        .text-right { text-align: right; }
        .section { margin-bottom: 30px; page-break-inside: avoid; }
    </style>
</head>
<body class="bg-white p-8" onload="window.print()">

    <div class="mb-8 border-b-2 border-black pb-4">
        <h1 class="text-2xl font-bold uppercase">Laporan Keuangan & Neraca</h1>
        <h2 class="text-lg">Lembaga Keuangan Desa</h2>
        <p class="text-center text-sm">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
    </div>

    <!-- NERACA Summary -->
    <div class="section">
        <h3 class="text-lg font-bold border-b border-black mb-4">RINGKASAN NERACA (PER {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }})</h3>
        <table style="border: none; margin-bottom: 0;">
            <tr style="border: none;">
                <!-- Column AKTIVA -->
                <td style="border: none; width: 48%; vertical-align: top; padding: 0;">
                    <table class="w-full">
                        <thead>
                            <tr>
                                <th colspan="2" class="text-center bg-gray-100">AKTIVA (ASET)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Kas (Cash)</td>
                                <td class="text-right">Rp {{ number_format($balanceSheet['assets']['cash'], 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>Piutang Pinjaman</td>
                                <td class="text-right">Rp {{ number_format($balanceSheet['assets']['receivables'], 0, ',', '.') }}</td>
                            </tr>
                            <tr class="font-bold bg-gray-50">
                                <td>TOTAL AKTIVA</td>
                                <td class="text-right">Rp {{ number_format($balanceSheet['assets']['total'], 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </td>

                <td style="border: none; width: 4%;"></td> <!-- Spacer -->

                <!-- Column PASIVA -->
                <td style="border: none; width: 48%; vertical-align: top; padding: 0;">
                    <table class="w-full">
                        <thead>
                            <tr>
                                <th colspan="2" class="text-center bg-gray-100">PASIVA (KEWAJIBAN + EKUITAS)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="2" style="background-color: #f9f9f9; font-weight: bold; font-size: 11px;">A. KEWAJIBAN (LIABILITIES)</td>
                            </tr>
                            <tr>
                                <td>Simpanan Wajib Nasabah</td>
                                <td class="text-right">Rp {{ number_format($balanceSheet['liabilities']['savings'], 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="2" style="background-color: #f9f9f9; font-weight: bold; font-size: 11px;">B. EKUITAS (EQUITY)</td>
                            </tr>
                            <tr>
                                <td>Modal Awal</td>
                                <td class="text-right">Rp {{ number_format($balanceSheet['liabilities']['capital'], 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>Laba Berjalan (Bunga)</td>
                                <td class="text-right">Rp {{ number_format($balanceSheet['liabilities']['retained_earnings'], 0, ',', '.') }}</td>
                            </tr>
                            <!-- Total -->
                            <tr class="font-bold bg-gray-50">
                                <td>TOTAL PASIVA</td>
                                <td class="text-right">Rp {{ number_format($balanceSheet['liabilities']['total'], 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </table>
    </div>


    <!-- LABA RUGI -->
    <div class="section">
        <h3 class="text-lg font-bold border-b border-black mb-2">RINGKASAN LABA RUGI</h3>
        @php
            $opExpense = $operationals->where('type', 'pengeluaran')->where('source_type', 'profit')->sum('amount');
            $bonusNasabah = $bonusRefunds ?? 0;
            $totalBeban = $opExpense + $bonusNasabah;
            $netProfit = $interestIncome - $totalBeban;
        @endphp
        <table>
            <tr>
                <td>Total Pendapatan (Bunga)</td>
                <td class="text-right">Rp {{ number_format($interestIncome, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Beban Operasional (Sumber: Laba)</td>
                <td class="text-right">(Rp {{ number_format($opExpense, 0, ',', '.') }})</td>
            </tr>
            <tr>
                <td>Pengembalian Laba ke Nasabah</td>
                <td class="text-right">(Rp {{ number_format($bonusNasabah, 0, ',', '.') }})</td>
            </tr>
            <tr class="font-bold">
                <td>LABA BERSIH</td>
                <td class="text-right">Rp {{ number_format($netProfit, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    @if($reportType !== 'rekap')
    <div class="section page-break">
        <h3 class="text-lg font-bold mb-2">RINCIAN PINJAMAN CAIR</h3>
        <table>
            <thead>
                <tr>
                    <th>Tgl</th>
                    <th>Nasabah</th>
                    <th class="text-right">Jumlah</th>
                    <th class="text-center">Tenor</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loans as $loan)
                @php
                    $remainingBalance = $loan->installments->where('status', 'unpaid')->sum('total_amount');
                    $isLunas = $loan->status === 'completed' || $remainingBalance <= 0;
                @endphp
                <tr>
                    <td>{{ \Carbon\Carbon::parse($loan->disbursed_at)->format('d/m/Y') }}</td>
                    <td>{{ $loan->user->name }}</td>
                    <td class="text-right">Rp {{ number_format($loan->amount, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $loan->duration }} Bln</td>
                    <td class="text-center">
                        @if($isLunas)
                            <span style="color: green; font-weight: bold;">Lunas</span>
                        @else
                            <span style="color: #850707;">Sisa: Rp {{ number_format($remainingBalance, 0, ',', '.') }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
                @if($loans->isEmpty())
                <tr><td colspan="5" class="text-center">Tidak ada data.</td></tr>
                @endif
                @if(!$loans->isEmpty())
                <tr class="font-bold">
                    <td colspan="2" class="text-right">Total</td>
                    <td class="text-right">Rp {{ number_format($loans->sum('amount'), 0, ',', '.') }}</td>
                    <td colspan="2"></td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="section">
        <h3 class="text-lg font-bold mb-2">RINCIAN OPERASIONAL</h3>
        <table>
            <thead>
                <tr>
                    <th>Tgl</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Sumber</th>
                    <th class="text-center">Jenis</th>
                    <th class="text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $capitalTakenPeriod = $operationals->where('type', 'pengeluaran')->where('source_type', 'capital')->sum('amount');
                    $profitTakenPeriod = $operationals->where('type', 'pengeluaran')->where('source_type', 'profit')->sum('amount');
                @endphp
                @foreach($operationals as $op)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($op->date)->format('d/m/Y') }}</td>
                    <td>{{ $op->description }}</td>
                    <td class="text-center">{{ $op->source_type == 'capital' ? 'Modal' : 'Laba' }}</td>
                    <td class="text-center">{{ ucfirst($op->type) }}</td>
                    <td class="text-right">Rp {{ number_format($op->amount, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                @if($operationals->isEmpty())
                <tr><td colspan="5" class="text-center">Tidak ada data.</td></tr>
                @endif
                @if(!$operationals->isEmpty())
                <tr class="font-bold" style="background-color: #f9f9f9;">
                    <td colspan="4" class="text-right">Total Modal Diambil:</td>
                    <td class="text-right">Rp {{ number_format($capitalTakenPeriod, 0, ',', '.') }}</td>
                </tr>
                <tr class="font-bold" style="background-color: #f9f9f9;">
                    <td colspan="4" class="text-right">Total Laba Bersih Diambil:</td>
                    <td class="text-right">Rp {{ number_format($profitTakenPeriod, 0, ',', '.') }}</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
    @endif

    <div class="mt-8 pt-8">
        <table style="border: none;">
            <tr style="border: none;">
                <td style="border: none; text-align: center; width: 33%;">
                    <br><br>
                    Diketahui Oleh,<br>
                    <strong>Ketua</strong>
                    <br><br><br><br>
                    (..........................)
                </td>
                <td style="border: none; width: 33%;"></td>
                <td style="border: none; text-align: center; width: 33%;">
                    {{ \Carbon\Carbon::now()->format('d F Y') }}<br>
                    Dibuat Oleh,<br>
                    <strong>Bendahara</strong>
                    <br><br><br><br>
                    (..........................)
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
