@extends('layouts.app')

@section('title', 'Profil Saya - LKD')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-white">Profil Saya</h2>
    <p class="text-slate-400">Kelola detail akun dan keamanan Anda.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Profile Info -->
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-6 shadow-xl relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-5">
                <svg class="w-24 h-24 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            
            <div class="relative z-10 flex flex-col items-center">
                <div class="w-24 h-24 bg-blue-600 rounded-full flex items-center justify-center text-4xl font-bold text-white mb-4 shadow-lg shadow-blue-600/20">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <h3 class="text-xl font-bold text-white">{{ $user->name }}</h3>
                <span class="px-3 py-1 bg-slate-800 text-slate-400 text-[10px] font-bold uppercase tracking-wider rounded-lg mt-2">
                    {{ strtoupper($user->role) }}
                </span>
            </div>

            <div class="mt-8 space-y-4 pt-6 border-t border-slate-700/50">
                <div>
                    <label class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Kode Anggota</label>
                    <p class="text-blue-400 font-mono">#{{ $user->kode }}</p>
                </div>
                <div>
                    <label class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Nomor Induk Kependudukan (NIK)</label>
                    <p class="text-slate-200">{{ $user->nik }}</p>
                </div>
                <div>
                    <label class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Email</label>
                    <p class="text-slate-200">{{ $user->email }}</p>
                </div>
                <div>
                    <label class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Nomor Telepon</label>
                    <p class="text-slate-200">{{ $user->phone ?? '-' }}</p>
                </div>
                <div>
                    <label class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Alamat</label>
                    <p class="text-slate-200 text-sm italic leading-relaxed">{{ $user->address ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Security / Change Password -->
    <div class="lg:col-span-2">
        <div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 overflow-hidden shadow-xl">
            <div class="p-6 border-b border-slate-700/50">
                <h3 class="text-lg font-semibold text-white">Keamanan Akun</h3>
                <p class="text-xs text-slate-400">Ganti password Anda secara berkala untuk menjaga keamanan akun.</p>
            </div>
            
            <form action="{{ route('profile.password') }}" method="POST" class="p-8 space-y-6">
                @csrf
                
                <div class="max-w-md space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Password Saat Ini</label>
                        <input type="password" name="current_password" required
                               class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50 @error('current_password') border-red-500 @enderror">
                        @error('current_password')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1">Password Baru</label>
                            <input type="password" name="password" required
                                   class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50 @error('password') border-red-500 @enderror">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" required
                                   class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                        </div>
                    </div>
                    @error('password')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4 border-t border-slate-700/50">
                    <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all shadow-lg shadow-blue-600/20">
                        Perbarui Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
