<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $appName)</title>
    @php
        $iconPath = 'storage/system/icon.png';
        $favicon = file_exists(public_path($iconPath)) ? asset($iconPath) . '?v=' . time() : asset('favicon.ico');
    @endphp
    <link rel="icon" href="{{ $favicon }}">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- DataTables & jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <style>
        :root {
            @if($appTheme === 'purple')
                --primary: #a855f7;
                --primary-hover: #9333ea;
                --secondary: #8b5cf6;
                --accent: #ec4899;
            @elseif($appTheme === 'tosca')
                --primary: #14b8a6;
                --primary-hover: #0d9488;
                --secondary: #10b981;
                --accent: #34d399;
            @else
                --primary: #3b82f6;
                --primary-hover: #2563eb;
                --secondary: #6366f1;
                --accent: #10b981;
            @endif
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        /* Theme Utility Classes */
        .bg-theme-primary { background-color: var(--primary) !important; }
        .bg-theme-primary-hover:hover { background-color: var(--primary-hover) !important; }
        .text-theme-primary { color: var(--primary) !important; }
        .border-theme-primary { border-color: var(--primary) !important; }
        .from-theme-primary { --tw-gradient-from: var(--primary) !important; --tw-gradient-to: var(--secondary) !important; --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to) !important; }
        .to-theme-secondary { --tw-gradient-to: var(--secondary) !important; }
        .shadow-theme-primary { --tw-shadow-color: var(--primary) !important; --tw-shadow: var(--tw-shadow-inset) 0 0 0 calc(0px + var(--tw-shadow-offset)) var(--tw-shadow-color) !important; }

        [x-cloak] {
            display: none !important;
        }

        /* DataTables Dark Mode Customization */
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            background-color: #1e293b !important;
            border: 1px solid #334155 !important;
            color: #f1f5f9 !important;
            border-radius: 0.75rem !important;
            padding: 0.5rem 1rem !important;
        }

        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: #94a3b8 !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--primary) !important;
            border: 1px solid var(--primary) !important;
            color: white !important;
            border-radius: 0.75rem !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #334155 !important;
            border: 1px solid #475569 !important;
            color: white !important;
            border-radius: 0.75rem !important;
        }

        table.dataTable {
            border-collapse: collapse !important;
            border-bottom: none !important;
        }

        table.dataTable thead th {
            border-bottom: 1px solid #334155 !important;
        }

        table.dataTable tbody td {
            border-bottom: 1px solid #1e293b !important;
        }
    </style>
    @stack('styles')
</head>

<body class="bg-[#0f172a] text-slate-200" x-data="{ 
    sidebarOpen: false,
    sidebarMinimized: localStorage.getItem('sidebarMinimized') === 'true',
    toggleSidebar() {
        this.sidebarMinimized = !this.sidebarMinimized;
        localStorage.setItem('sidebarMinimized', this.sidebarMinimized);
    },
    logout() {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: 'Anda akan keluar dari sesi ini!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3b82f6',
            cancelButtonColor: '#ef4444',
            confirmButtonText: 'Ya, keluar!',
            cancelButtonText: 'Batal',
            background: '#1e293b',
            color: '#f1f5f9'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('logout-form').submit();
            }
        })
    }
}">
    <div class="flex h-screen overflow-hidden">
        @include('layouts.sidebar')

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            @include('layouts.navbar')

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">
                @yield('content')

                <!-- Footer / Office Info -->
                @if($officeAddress || $officeMail || $contactSupport)
                <footer class="mt-12 py-8 border-t border-slate-700/30 text-slate-500">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
                        @if($officeAddress)
                        <div>
                            <p class="font-bold uppercase tracking-widest text-[10px] text-slate-400 mb-2">Kantor Pusat</p>
                            <p class="leading-relaxed">{{ $officeAddress }}</p>
                        </div>
                        @endif
                        @if($officeMail)
                        <div>
                            <p class="font-bold uppercase tracking-widest text-[10px] text-slate-400 mb-2">Email Support</p>
                            <a href="mailto:{{ $officeMail }}" class="text-blue-400 hover:text-blue-300">{{ $officeMail }}</a>
                        </div>
                        @endif
                        @if($contactSupport)
                        <div>
                            <p class="font-bold uppercase tracking-widest text-[10px] text-slate-400 mb-2">Hubungi Kami</p>
                            <p>{{ $contactSupport }}</p>
                        </div>
                        @endif
                    </div>
                </footer>
                @endif

                <!-- Overlay for mobile sidebar -->
                <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak
                    class="fixed inset-0 z-20 bg-black/60 backdrop-blur-sm lg:hidden"></div>
            </main>
        </div>
    </div>
    @stack('scripts')
    <script>
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                background: '#1e293b',
                color: '#f1f5f9',
                confirmButtonColor: '#3b82f6'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "{{ session('error') }}",
                background: '#1e293b',
                color: '#f1f5f9',
                confirmButtonColor: '#ef4444'
            });
        @endif
    </script>
</body>

</html>