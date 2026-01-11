@extends('layouts.app')

@section('title', 'Kelola Pengguna - LKD')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-white">Kelola Pengguna</h2>
        <p class="text-slate-400">Daftar semua pengguna dalam sistem LKD.</p>
    </div>
    <a href="{{ route('users.create') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-all duration-200 flex items-center shadow-lg shadow-blue-600/20">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Pengguna
    </a>
</div>

<!-- Search & Filter -->
<div class="mb-6">
    <form action="{{ route('users.index') }}" method="GET" class="flex gap-4">
        <div class="flex-1 relative">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </span>
            <input type="text" name="search" value="{{ request('search') }}" 
                   class="w-full bg-[#1e293b] border border-slate-700/50 rounded-xl pl-10 pr-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-all" 
                   placeholder="Cari nama, email atau NIK...">
        </div>
        <button type="submit" class="px-6 py-2.5 bg-slate-700 hover:bg-slate-600 text-white rounded-xl transition-all">Cari</button>
        @if(request('search'))
            <a href="{{ route('users.index') }}" class="px-6 py-2.5 bg-slate-800 text-slate-400 rounded-xl hover:text-white transition-all flex items-center">Reset</a>
        @endif
    </form>
</div>

<!-- Users Table -->
<div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 overflow-hidden shadow-xl">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-800/50 text-xs font-semibold text-slate-400 uppercase tracking-wider">
                    <th class="px-6 py-4">Kode</th>
                    <th class="px-6 py-4">Nama Lengkap</th>
                    <th class="px-6 py-4">NIK</th>
                    <th class="px-6 py-4">Peran</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/50 text-sm">
                @forelse($users as $user)
                <tr class="hover:bg-slate-800/30 transition-colors">
                    <td class="px-6 py-4 font-mono text-blue-400">#{{ $user->kode }}</td>
                    <td class="px-6 py-4 text-slate-200">{{ $user->name }}</td>
                    <td class="px-6 py-4 text-slate-400">{{ $user->nik }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg
                            {{ $user->role === 'admin' ? 'bg-indigo-400/10 text-indigo-400' : ($user->role === 'pengelola' ? 'bg-amber-400/10 text-amber-400' : 'bg-emerald-400/10 text-emerald-400') }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('users.edit', $user) }}" class="inline-flex items-center px-3 py-1.5 bg-slate-700/50 hover:bg-slate-700 text-slate-300 rounded-lg transition-colors text-xs">
                            Edit
                        </a>
                        @if($user->id !== auth()->id())
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline-block" onsubmit="return confirmDelete(event, this)">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-slate-400 hover:text-red-400 transition-colors rounded-lg hover:bg-slate-700/50">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-400 italic">Tidak ada pengguna ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="px-6 py-4 bg-slate-800/30 border-t border-slate-700/50">
        {{ $users->links() }}
    </div>
    @endif
</div>

@push('scripts')
<script>
    function confirmDelete(e, form) {
        e.preventDefault();
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Pengguna ini akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3b82f6',
            cancelButtonColor: '#ef4444',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            background: '#1e293b',
            color: '#f1f5f9'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        })
    }
</script>
@endpush
@endsection
