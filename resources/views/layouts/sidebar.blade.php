<div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
     class="fixed inset-y-0 left-0 z-30 w-64 bg-[#1e293b] border-r border-slate-700/50 transition-transform duration-300 transform lg:translate-x-0 lg:static lg:inset-0">
    <div class="flex items-center justify-center h-20 border-b border-slate-700/50">
        <span class="text-xl font-bold bg-gradient-to-r from-blue-400 to-indigo-400 bg-clip-text text-transparent">LKD System</span>
    </div>

    <nav class="mt-6 px-4 space-y-2 flex flex-col h-[calc(100%-80px)]">
        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard
        </a>

        @if(auth()->user()->role === 'admin')
        <a href="{{ route('users.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('users.*') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            Kelola Pengguna
        </a>
        @endif

        <a href="{{ route('savings.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('savings.*') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Simpanan & Tabungan
        </a>

        @if(auth()->user()->role === 'nasabah')
        <a href="{{ route('withdrawals.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('withdrawals.*') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11V3m0 0l-4 4m4-4l4 4"/></svg>
            Pencairan Tabungan
        </a>
        @endif

        <a href="{{ route('loans.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('loans.*') ? 'bg-indigo-600/10 text-indigo-400' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            Pinjaman & Kredit
        </a>

        @if(in_array(auth()->user()->role, ['admin', 'pengelola']))
        <div class="pt-4 pb-1">
            <p class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Manajemen Keuangan</p>
        </div>
        <a href="{{ route('financial.capitals.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('financial.capitals.*') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            Modal
        </a>

        <a href="{{ route('financial.profits.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('financial.profits.*') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Laba
        </a>

        <a href="{{ route('financial.expenses.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('financial.expenses.*') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
            Operasional
        </a>

        <a href="{{ route('admin.withdrawals.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.withdrawals.*') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            Persetujuan Pencairan
        </a>

        <a href="{{ route('admin.registrations.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.registrations.*') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            Persetujuan Anggota
        </a>
        
        <a href="{{ route('settings.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('settings.*') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Pengaturan Sistem
        </a>
        @endif
@if(auth()->user()->role === 'pengelola')
        <a href="#" class="flex items-center px-4 py-3 hover:bg-slate-700/50 rounded-xl transition-all duration-200 text-slate-400">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            Laporan
        </a>
        @endif

        <a href="{{ route('profile.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('profile.*') ? 'bg-blue-600/10 text-blue-400' : 'hover:bg-slate-700/50 text-slate-400' }} rounded-xl transition-all duration-200">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('profile.*') ? 'text-blue-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Profil
        </a>
    </nav>
</div>
