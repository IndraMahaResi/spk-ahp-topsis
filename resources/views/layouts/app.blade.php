<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK AHP-TOPSIS - @yield('title')</title>

    <!-- Vite untuk load CSS dan JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])


    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Alpine JS -->
    <script src="//unpkg.com/alpinejs" defer></script>


    <style>
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #3b82f6;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #2563eb;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-900">
    @auth
    <div class="min-h-screen flex" x-data="{ sidebarOpen: window.innerWidth >= 768 }">
        <!-- Mobile Sidebar Toggle -->
        <button @click="sidebarOpen = !sidebarOpen"
            class="md:hidden fixed top-4 left-4 z-50 p-2 rounded-lg bg-primary-600 text-white shadow-lg">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Sidebar Backdrop Mobile -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-black bg-opacity-50 md:hidden"
            x-transition.opacity></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="sidebar fixed md:relative z-40 w-64 transform transition-transform duration-300 ease-in-out md:translate-x-0 md:flex md:flex-shrink-0">

            <div class="flex flex-col flex-1 pt-8 pb-4">
                <div class="flex items-center justify-center px-4 mb-8">
                    <div class="flex items-center space-x-3">

                        <!-- Logo -->
                        <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-600 to-indigo-700 
                    flex items-center justify-center shadow-md">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 400 420"
                                fill="none"
                                width="28"
                                height="28">
                                <path d="M200 30 L370 300 L30 300 Z" stroke="#ffffff" stroke-width="18" stroke-linejoin="round" />
                                <path d="M200 90 L300 260 L100 260 Z" stroke="#ffffff" stroke-width="14" stroke-linejoin="round" />
                                <path d="M200 140 L250 230 L150 230 Z" stroke="#ffffff" stroke-width="10" stroke-linejoin="round" />
                            </svg>
                        </div>

                        <!-- Text -->
                        <div class="leading-tight">
                            <h1 class="text-lg font-bold text-white tracking-tight">
                                SPK AHP–TOPSIS
                            </h1>
                            <p class="text-blue-200 text-xs tracking-wide uppercase">
                                Decision Support System
                            </p>
                        </div>

                    </div>
                </div>

                <!-- User Info -->
                <div class="px-4 mb-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-full bg-primary-700 flex items-center justify-center">
                            <span class="text-white font-semibold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="text-white font-medium truncate">{{ Auth::user()->name }}</p>
                            <p class="text-primary-200 text-sm">{{ Auth::user()->role }}</p>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-2 space-y-1">
                    <a href="{{ route('dashboard') }}"
                        class="sidebar-link {{ request()->is('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home sidebar-icon"></i>
                        Dashboard
                    </a>

                    <a href="{{ route('kriteria.index') }}"
                        class="sidebar-link {{ request()->is('kriteria*') ? 'active' : '' }}">
                        <i class="fas fa-list-check sidebar-icon"></i>
                        Kriteria
                    </a>

                    <a href="{{ route('alternatif.index') }}"
                        class="sidebar-link {{ request()->is('alternatif*') ? 'active' : '' }}">
                        <i class="fas fa-users sidebar-icon"></i>
                        Alternatif
                    </a>

                    <a href="{{ route('ahp.index') }}"
                        class="sidebar-link {{ request()->is('ahp*') ? 'active' : '' }}">
                        <i class="fas fa-balance-scale sidebar-icon"></i>
                        AHP (Bobot)
                    </a>

                    <a href="{{ route('topsis.index') }}"
                        class="sidebar-link {{ request()->is('topsis*') ? 'active' : '' }}">
                        <i class="fas fa-calculator sidebar-icon"></i>
                        TOPSIS (Nilai)
                    </a>

                    <a href="{{ route('topsis.hasil') }}"
                        class="sidebar-link {{ request()->is('hasil*') || request()->is('topsis/hasil') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar sidebar-icon"></i>
                        Hasil & Ranking
                    </a>

                    {{-- Tambahkan di sidebar --}}
                    <a href="{{ route('reset.index') }}"
                        class="flex items-center px-3 py-2 text-sm rounded-md text-red-200 hover:bg-red-900/20 hover:text-red-100">
                        <i class="fas fa-redo w-5 mr-3"></i>
                        Reset Data
                    </a>
                    <!-- Divider -->
                    <div class="border-t border-primary-700 my-4"></div>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="px-2">
                        @csrf
                        <button type="submit"
                            class="w-full sidebar-link text-danger-200 hover:text-danger-100 hover:bg-danger-900/20">
                            <i class="fas fa-sign-out-alt sidebar-icon"></i>
                            Logout
                        </button>
                    </form>
                </nav>

                <!-- Footer Sidebar -->
                <div class="px-4 pt-4 mt-4 border-t border-primary-700">
                    <p class="text-primary-300 text-xs text-center">
                        SPK AHP-TOPSIS v1.0<br>
                        Hybrid Decision Support System
                    </p>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col min-h-screen">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="px-6 py-4">
                    <h2 class="text-2xl font-bold text-gray-800">@yield('title', 'Dashboard')</h2>
                    <p class="text-gray-600 text-sm mt-1">@yield('subtitle', 'Sistem Pendukung Keputusan Hybrid AHP-TOPSIS')</p>
                </div>
            </header>

            <!-- Content -->
            <div class="flex-1 p-6">
                <!-- Alert Messages -->
                @if(session('success'))
                <div class="alert alert-success animate-fade-in" role="alert">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3 text-success-600"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button"
                        class="ml-auto text-success-600 hover:text-success-800"
                        onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger animate-fade-in" role="alert">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-3 text-danger-600"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button"
                        class="ml-auto text-danger-600 hover:text-danger-800"
                        onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger animate-fade-in" role="alert">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle mr-3 text-danger-600"></i>
                        <div>
                            <h4 class="font-semibold">Terjadi kesalahan:</h4>
                            <ul class="list-disc list-inside text-sm mt-1">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button"
                        class="ml-auto text-danger-600 hover:text-danger-800"
                        onclick="this.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                @endif

                <!-- Main Content -->
                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 py-4 px-6">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-600 text-sm">
                        &copy; {{ date('Y') }} SPK AHP-TOPSIS. Sistem Pendukung Keputusan.
                    </p>
                    <div class="flex space-x-4 mt-2 md:mt-0">
                        <span class="text-gray-500 text-sm">
                            <i class="fas fa-user mr-1"></i> {{ Auth::user()->name }}
                        </span>
                        <span class="text-gray-500 text-sm">
                            <i class="fas fa-calendar mr-1"></i> {{ now()->format('d M Y') }}
                        </span>
                    </div>
                </div>
            </footer>
        </main>
    </div>

    @else
    <!-- Guest Layout (Login/Register) -->
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-primary-50 to-gray-100 p-4">
        @yield('content')
    </div>
    @endauth

    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @stack('scripts')
</body>

</html>