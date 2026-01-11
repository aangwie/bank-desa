@extends('layouts.app')

@section('title', 'Persetujuan Anggota - LKD')

@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">Persetujuan Pendaftaran Anggota</h2>
        <p class="text-slate-400">Tinjau dan verifikasi pendaftaran anggota baru.</p>
    </div>

    <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table id="registrationsTable" class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="bg-slate-800/50 border-b border-slate-700/50 text-slate-400 uppercase text-[10px] tracking-widest">
                        <th class="px-6 py-4 font-bold">Data Diri</th>
                        <th class="px-6 py-4 font-bold">Kontak</th>
                        <th class="px-6 py-4 font-bold">Dokumen KTP</th>
                        <th class="px-6 py-4 font-bold">Waktu Daftar</th>
                        <th class="px-6 py-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($pendingUsers as $user)
                        <tr class="hover:bg-slate-700/20 transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-white">{{ $user->name }}</div>
                                <div class="text-[10px] font-mono text-slate-500 uppercase tracking-tighter">{{ $user->nik }}
                                </div>
                                <div class="text-xs text-slate-400 mt-1">{{ $user->alamat }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-300">
                                <div>{{ $user->email }}</div>
                                <div class="text-xs text-slate-500">{{ $user->phone }}</div>
                                <div class="mt-1 flex items-center gap-1">
                                    <span
                                        class="bg-blue-500/10 text-blue-400 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider font-mono">CODE:
                                        {{ $user->kode }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($user->ktp_path)
                                    <button type="button" onclick="showKtp('{{ $user->name }}', '{{ route('admin.registrations.ktp', $user->id) }}')"
                                        class="inline-flex items-center gap-2 text-xs font-bold text-blue-400 hover:text-blue-300 transition-colors bg-blue-500/10 px-3 py-2 rounded-lg border border-blue-500/20 hover:bg-blue-500/20">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        Lihat KTP
                                    </button>
                                @else
                                    <span class="text-slate-500 text-xs italic">Tidak ada dokumen</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-xs text-slate-500">
                                {{ $user->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <form action="{{ route('admin.registrations.approve', $user->id) }}" method="POST"
                                        onsubmit="return confirm('Setujui anggota ini? Anggota akan dapat mengakses sistem setelah disetujui.')">
                                        @csrf
                                        <button type="submit"
                                            class="bg-green-600 hover:bg-green-700 text-white text-[10px] font-bold px-4 py-2 rounded-xl transition-all shadow-lg hover:shadow-green-500/20 uppercase tracking-wider">
                                            Setujui
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.registrations.reject', $user->id) }}" method="POST"
                                        onsubmit="return confirm('Tolak dan HAPUS data pendaftaran ini? Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-500/10 hover:bg-red-500/20 text-red-400 text-[10px] font-bold px-4 py-2 rounded-xl transition-all uppercase tracking-wider">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500 italic text-sm">
                                Tidak ada pendaftaran baru yang menunggu persetujuan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                $('#registrationsTable').DataTable({
                    responsive: true,
                    language: {
                        search: "Cari:",
                        lengthMenu: "Tampilkan _MENU_ data per halaman",
                        zeroRecords: "Tidak ada pendaftaran baru yang menunggu persetujuan.",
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

            function showKtp(name, imageUrl) {
                Swal.fire({
                    title: 'Dokumen KTP',
                    html: `
                        <p class="text-slate-400 mb-4">${name}</p>
                        <img src="${imageUrl}" alt="KTP ${name}" class="max-w-full rounded-xl shadow-lg" style="max-height: 70vh;" onerror="this.onerror=null; this.src=''; this.alt='Gambar tidak dapat dimuat'; this.parentElement.innerHTML='<div class=\\'p-8 text-red-400\\'>Gambar tidak dapat dimuat</div>';">
                    `,
                    showCloseButton: true,
                    showConfirmButton: false,
                    width: '90%',
                    background: '#1e293b',
                    color: '#f1f5f9',
                    customClass: {
                        popup: 'rounded-3xl border border-slate-700'
                    }
                });
            }
        </script>
    @endpush
@endsection