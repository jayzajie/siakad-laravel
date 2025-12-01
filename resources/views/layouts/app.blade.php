<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIAKAD')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Prevent horizontal scroll */
        html, body {
            overflow-x: hidden;
            max-width: 100vw;
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar Overlay for Mobile -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2>SIAKAD</h2>
                <p class="text-sm text-white text-opacity-70 mt-1">Sistem Informasi Akademik</p>
            </div>

            <nav class="sidebar-nav">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                @if(auth()->user()->isAdmin())
                <!-- Data Master (Collapsible) -->
                <div class="sidebar-group">
                    <button class="sidebar-item sidebar-toggle" data-target="data-master">
                        <div class="flex items-center gap-3 flex-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            <span>Data Master</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform sidebar-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="sidebar-submenu" id="data-master">
                        <a href="{{ route('users.index') }}" class="sidebar-subitem {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            Manajemen Pengguna
                        </a>
                        <a href="{{ route('info-sekolah.index') }}" class="sidebar-subitem {{ request()->routeIs('info-sekolah.*') ? 'active' : '' }}">
                            Info Sekolah
                        </a>
                        <a href="{{ route('guru.index') }}" class="sidebar-subitem {{ request()->routeIs('guru.*') ? 'active' : '' }}">
                            Data SDM
                        </a>
                        <a href="{{ route('jurusan.index') }}" class="sidebar-subitem {{ request()->routeIs('jurusan.*') ? 'active' : '' }}">
                            Jurusan & Kelas
                        </a>
                    </div>
                </div>
                @endif

                @if(auth()->user()->hasAnyRole(['admin', 'guru']))
                <!-- Data Akademik (Collapsible) -->
                <div class="sidebar-group">
                    <button class="sidebar-item sidebar-toggle" data-target="data-akademik">
                        <div class="flex items-center gap-3 flex-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <span>Data Akademik</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform sidebar-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="sidebar-submenu" id="data-akademik">
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('mata-pelajaran.index') }}" class="sidebar-subitem {{ request()->routeIs('mata-pelajaran.*') ? 'active' : '' }}">
                            Mata Pelajaran
                        </a>
                        @endif
                        <a href="{{ route('jadwal.index') }}" class="sidebar-subitem {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
                            Jadwal Pelajaran
                        </a>
                        <a href="{{ route('siswa.index') }}" class="sidebar-subitem {{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                            Data Siswa
                        </a>
                        <a href="{{ route('absensi.index') }}" class="sidebar-subitem {{ request()->routeIs('absensi.*') ? 'active' : '' }}">
                            Absensi
                        </a>
                        <a href="{{ route('nilai.index') }}" class="sidebar-subitem {{ request()->routeIs('nilai.*') ? 'active' : '' }}">
                            Nilai
                        </a>
                        <a href="{{ route('ekstrakurikuler.index') }}" class="sidebar-subitem {{ request()->routeIs('ekstrakurikuler.*') ? 'active' : '' }}">
                            Ekstrakurikuler
                        </a>
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('prestasi.index') }}" class="sidebar-subitem {{ request()->routeIs('prestasi.*') ? 'active' : '' }}">
                            Prestasi
                        </a>
                        @endif
                    </div>
                </div>

                <!-- Sistem LMS (Collapsible) -->
                <div class="sidebar-group">
                    <button class="sidebar-item sidebar-toggle" data-target="sistem-lms">
                        <div class="flex items-center gap-3 flex-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                            <span>Sistem LMS</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform sidebar-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="sidebar-submenu" id="sistem-lms">
                        <a href="{{ route('jurnal.index') }}" class="sidebar-subitem {{ request()->routeIs('jurnal.*') ? 'active' : '' }}">
                            Jurnal Pembelajaran
                        </a>
                        <a href="{{ route('forum.index') }}" class="sidebar-subitem {{ request()->routeIs('forum.*') ? 'active' : '' }}">
                            Forum Diskusi
                        </a>
                        <a href="{{ route('quiz.index') }}" class="sidebar-subitem {{ request()->routeIs('quiz.*') ? 'active' : '' }}">
                            Quiz/Ujian Online
                        </a>
                    </div>
                </div>
                @endif

                @if(auth()->user()->isAdmin())
                <!-- Laporan (Collapsible) -->
                <div class="sidebar-group">
                    <button class="sidebar-item sidebar-toggle" data-target="laporan">
                        <div class="flex items-center gap-3 flex-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Laporan</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform sidebar-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="sidebar-submenu" id="laporan">
                        <a href="{{ route('laporan.absensi') }}" class="sidebar-subitem {{ request()->routeIs('laporan.absensi') ? 'active' : '' }}">
                            Laporan Absensi
                        </a>
                        <a href="{{ route('dokumen.index') }}" class="sidebar-subitem {{ request()->routeIs('dokumen.*') ? 'active' : '' }}">
                            Dokumen Administrasi
                        </a>
                        <a href="{{ route('rapor.index') }}" class="sidebar-subitem {{ request()->routeIs('rapor.*') ? 'active' : '' }}">
                            Rapor Elektronik
                        </a>
                        <a href="{{ route('laporan.kinerja') }}" class="sidebar-subitem {{ request()->routeIs('laporan.kinerja') ? 'active' : '' }}">
                            Laporan Kinerja Siswa
                        </a>
                        <a href="{{ route('keuangan.index') }}" class="sidebar-subitem {{ request()->routeIs('keuangan.*') ? 'active' : '' }}">
                            Laporan Keuangan
                        </a>
                    </div>
                </div>

                <!-- PSB Online -->
                <a href="{{ route('pendaftar.index') }}" class="sidebar-item {{ request()->routeIs('pendaftar.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    <span>PSB Online</span>
                </a>

                <!-- Pengaturan -->
                <a href="{{ route('pengaturan.index') }}" class="sidebar-item {{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Pengaturan</span>
                </a>
                @endif
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Navbar -->
            <nav class="navbar">
                <div class="flex items-center gap-4">
                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-btn" class="mobile-menu-btn">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h2 class="text-lg font-semibold">@yield('page-title', 'Dashboard')</h2>
                </div>
                
                <!-- Profile Dropdown -->
                <div class="relative">
                    <button id="profile-dropdown-btn" class="flex items-center gap-3 hover:bg-gray-50 rounded-lg px-3 py-2 transition">
                        <!-- Avatar with Initials -->
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold text-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <!-- Name -->
                        <span class="text-sm font-medium hidden md:inline">{{ auth()->user()->name }}</span>
                        <!-- Dropdown Icon -->
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="profile-dropdown-menu" class="profile-dropdown-menu">
                        <div class="px-4 py-3 border-b">
                            <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ auth()->user()->email }}</p>
                        </div>
                        <div class="py-2">
                            <a href="{{ route('profile.edit') }}" class="profile-dropdown-item">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span>Profile Saya</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="profile-dropdown-item w-full text-left text-red-600 hover:bg-red-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Content -->
            <div class="content-wrapper">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Mobile Menu & Accordion Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const profileDropdownBtn = document.getElementById('profile-dropdown-btn');
            const profileDropdownMenu = document.getElementById('profile-dropdown-menu');

            // Toggle sidebar on mobile menu button click
            if (mobileMenuBtn) {
                mobileMenuBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('active');
                    overlay.classList.toggle('active');
                });
            }

            // Close sidebar when overlay is clicked
            if (overlay) {
                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                });
            }

            // Close sidebar when a link is clicked on mobile
            const sidebarLinks = sidebar.querySelectorAll('.sidebar-item');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 768) {
                        sidebar.classList.remove('active');
                        overlay.classList.remove('active');
                    }
                });
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 768) {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                }
            });

            // Profile dropdown toggle
            if (profileDropdownBtn && profileDropdownMenu) {
                profileDropdownBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    profileDropdownMenu.classList.toggle('show');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!profileDropdownBtn.contains(e.target) && !profileDropdownMenu.contains(e.target)) {
                        profileDropdownMenu.classList.remove('show');
                    }
                });
            }

            // Sidebar Accordion Toggle
            const sidebarToggles = document.querySelectorAll('.sidebar-toggle');
            sidebarToggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('data-target');
                    const submenu = document.getElementById(targetId);
                    
                    if (submenu) {
                        // Toggle current submenu
                        const isOpen = submenu.classList.contains('open');
                        
                        // Close all other submenus
                        document.querySelectorAll('.sidebar-submenu').forEach(menu => {
                            menu.classList.remove('open');
                        });
                        document.querySelectorAll('.sidebar-toggle').forEach(btn => {
                            btn.classList.remove('open');
                        });
                        
                        // Toggle current
                        if (!isOpen) {
                            submenu.classList.add('open');
                            this.classList.add('open');
                        }
                    }
                });
            });

            // Auto-open active submenu on page load
            const activeSubitem = document.querySelector('.sidebar-subitem.active');
            if (activeSubitem) {
                const parentSubmenu = activeSubitem.closest('.sidebar-submenu');
                if (parentSubmenu) {
                    parentSubmenu.classList.add('open');
                    const toggleBtn = document.querySelector(`[data-target="${parentSubmenu.id}"]`);
                    if (toggleBtn) {
                        toggleBtn.classList.add('open');
                    }
                }
            }
        });
    </script>
</body>
</html>
