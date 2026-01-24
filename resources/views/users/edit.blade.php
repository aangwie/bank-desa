@extends('layouts.app')

@section('title', 'Edit Pengguna - LKD')

@section('content')
<div class="mb-8">
    <a href="{{ route('users.index') }}" class="inline-flex items-center text-slate-400 hover:text-white transition-colors mb-4 focus:outline-none">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Daftar
    </a>
    <h2 class="text-2xl font-bold text-white">Edit Pengguna: {{ $user->name }}</h2>
    <p class="text-slate-400">Perbarui informasi profil pengguna dan peran.</p>
</div>

<div class="bg-[#1e293b] rounded-3xl border border-slate-700/50 p-8 shadow-xl max-w-4xl mx-auto">
    <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Full Name -->
            <div class="space-y-2">
                <label for="name" class="text-sm font-medium text-slate-300">Nama Lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                       class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-all @error('name') border-red-500 @enderror">
                @error('name') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Email Address -->
            <div class="space-y-2">
                <label for="email" class="text-sm font-medium text-slate-300">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                       class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-all @error('email') border-red-500 @enderror">
                @error('email') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- NIK -->
            <div class="space-y-2">
                <label for="nik" class="text-sm font-medium text-slate-300">NIK (16 Digit)</label>
                <input type="text" name="nik" id="nik" value="{{ old('nik', $user->nik) }}" maxlength="16"
                       class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-all @error('nik') border-red-500 @enderror">
                @error('nik') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Phone Number -->
            <div class="space-y-2">
                <label for="phone" class="text-sm font-medium text-slate-300">Nomor Telepon</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-all @error('phone') border-red-500 @enderror">
                @error('phone') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Role -->
            <div class="space-y-2">
                <label for="role" class="text-sm font-medium text-slate-300">Peran Pengguna</label>
                <select name="role" id="role" required 
                        class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-all @error('role') border-red-500 @enderror">
                    <option value="nasabah" {{ old('role', $user->role) === 'nasabah' ? 'selected' : '' }}>Nasabah</option>
                    <option value="pengelola" {{ old('role', $user->role) === 'pengelola' ? 'selected' : '' }}>Pengelola</option>
                    <option value="pengawas" {{ old('role', $user->role) === 'pengawas' ? 'selected' : '' }}>Pengawas</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator</option>
                </select>
                @error('role') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="text-sm font-medium text-slate-300">Kode Internal</label>
                <div class="w-full bg-slate-800/30 border border-dotted border-slate-700/50 rounded-xl px-4 py-3 text-blue-400 font-mono">
                    {{ $user->kode }}
                </div>
            </div>

            <!-- Address (Single column on mobile) -->
            <div class="md:col-span-2 space-y-2">
                <label for="alamat" class="text-sm font-medium text-slate-300">Alamat</label>
                <textarea name="alamat" id="alamat" rows="3"
                          class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-all @error('alamat') border-red-500 @enderror">{{ old('alamat', $user->alamat) }}</textarea>
                @error('alamat') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Password -->
            <div class="space-y-2">
                <label for="password" class="text-sm font-medium text-slate-300">Kata Sandi Baru (Opsional)</label>
                <input type="password" name="password" id="password"
                       placeholder="Kosongkan jika tidak ingin mengubah"
                       class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-all @error('password') border-red-500 @enderror">
                @error('password') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Password Confirmation -->
            <div class="space-y-2">
                <label for="password_confirmation" class="text-sm font-medium text-slate-300">Konfirmasi Kata Sandi Baru</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                       class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-all">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-700/50 flex justify-end">
            <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all duration-200 shadow-lg shadow-blue-600/20">
                Perbarui Pengguna
            </button>
        </div>
    </form>
</div>
@endsection
