<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK AHP-TOPSIS - @yield('title', 'Sistem Pendukung Keputusan')</title>
    
    <!-- Vite untuk load CSS dan JS -->
    @vite(['resources/css/app.css'])
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Landing Page Styles */
        .landing-nav {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.08);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            position: relative;
            overflow: hidden;
        }
        
        .hero-gradient::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%233b82f6' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
            opacity: 0.1;
        }
        
        .feature-card {
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.1);
            border-color: #3b82f6;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            color: white;
            font-weight: bold;
            margin-right: 15px;
            box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2);
        }
        
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }
        
        .animate-on-scroll.animated {
            opacity: 1;
            transform: translateY(0);
        }
        
        .logo-text {
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 1px;
        }
        
        .badge {
            background: linear-gradient(135deg, #10b981, #34d399);
            color: white;
            font-size: 0.7rem;
            padding: 2px 8px;
            border-radius: 12px;
            margin-left: 8px;
            vertical-align: middle;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 font-sans">
    <!-- Navigation -->
    <nav class="landing-nav fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center space-x-4">
                        <!-- Logo dengan SVG -->
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center shadow-md">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 420" fill="none" width="28" height="28">
                                <path d="M200 30 L370 300 L30 300 Z" stroke="#ffffff" stroke-width="18" stroke-linejoin="round" />
                                <path d="M200 90 L300 260 L100 260 Z" stroke="#ffffff" stroke-width="14" stroke-linejoin="round" />
                                <path d="M200 140 L250 230 L150 230 Z" stroke="#ffffff" stroke-width="10" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div>
                            <span class="text-2xl font-bold text-gray-800 logo-text">SPK<span class="text-blue-600">PRO</span></span>
                            <span class="text-xs text-gray-500 block mt-1">Hybrid Decision Engine</span>
                        </div>
                    </div>
                </div>
                
                <div class="hidden md:flex items-center space-x-6">
                    <a href="#home" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium transition-colors">Home</a>
                    <a href="#features" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium transition-colors">Fitur</a>
                    <a href="#method" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium transition-colors">Metode</a>
                    <a href="#guide" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium transition-colors">Panduan</a>
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                        </a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white hover:from-blue-700 hover:to-indigo-700 px-6 py-2.5 rounded-lg text-sm font-medium transition-all duration-300 shadow-md hover:shadow-lg">
                            <i class="fas fa-user-plus mr-2"></i>Register
                        </a>
                    </div>
                </div>
                
                <!-- Mobile menu button -->
                <button id="mobile-menu-button" class="md:hidden text-gray-700 hover:text-blue-600">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
            
            <!-- Mobile menu -->
            <div id="mobile-menu" class="md:hidden hidden py-4 border-t border-gray-100">
                <div class="flex flex-col space-y-4">
                    <a href="#home" class="text-gray-700 hover:text-blue-600 px-3 py-2">Home</a>
                    <a href="#features" class="text-gray-700 hover:text-blue-600 px-3 py-2">Fitur</a>
                    <a href="#method" class="text-gray-700 hover:text-blue-600 px-3 py-2">Metode</a>
                    <a href="#guide" class="text-gray-700 hover:text-blue-600 px-3 py-2">Panduan</a>
                    <div class="pt-4 border-t border-gray-100 space-y-3">
                        <a href="{{ route('login') }}" class="block text-center text-blue-600 hover:text-blue-800 px-4 py-2 rounded-lg border border-blue-600">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                        </a>
                        <a href="{{ route('register') }}" class="block text-center bg-gradient-to-r from-blue-600 to-indigo-600 text-white hover:from-blue-700 hover:to-indigo-700 px-4 py-2 rounded-lg">
                            <i class="fas fa-user-plus mr-2"></i>Register
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div>
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 420" fill="none" width="24" height="24">
                                <path d="M200 30 L370 300 L30 300 Z" stroke="#ffffff" stroke-width="18" stroke-linejoin="round" />
                                <path d="M200 90 L300 260 L100 260 Z" stroke="#ffffff" stroke-width="14" stroke-linejoin="round" />
                                <path d="M200 140 L250 230 L150 230 Z" stroke="#ffffff" stroke-width="10" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div>
                            <span class="text-2xl font-bold logo-text">SPK<span class="text-blue-400">PRO</span></span>
                            <p class="text-sm text-blue-300">AHP-TOPSIS System</p>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm mb-6 leading-relaxed">
                        Sistem Pendukung Keputusan berbasis Hybrid AHP-TOPSIS untuk pengambilan keputusan yang objektif dan terukur.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-8 h-8 rounded-full bg-gray-800 hover:bg-blue-600 flex items-center justify-center transition-colors">
                            <i class="fab fa-twitter text-sm"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-gray-800 hover:bg-blue-600 flex items-center justify-center transition-colors">
                            <i class="fab fa-facebook-f text-sm"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-gray-800 hover:bg-blue-600 flex items-center justify-center transition-colors">
                            <i class="fab fa-linkedin-in text-sm"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-gray-800 hover:bg-blue-600 flex items-center justify-center transition-colors">
                            <i class="fab fa-github text-sm"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-6 text-white">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="#home" class="text-gray-400 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-xs text-blue-400"></i> Home</a></li>
                        <li><a href="#features" class="text-gray-400 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-xs text-blue-400"></i> Fitur</a></li>
                        <li><a href="#method" class="text-gray-400 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-xs text-blue-400"></i> Metodologi</a></li>
                        <li><a href="#guide" class="text-gray-400 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-xs text-blue-400"></i> Panduan</a></li>
                        <li><a href="{{ route('login') }}" class="text-gray-400 hover:text-white transition-colors flex items-center"><i class="fas fa-chevron-right mr-2 text-xs text-blue-400"></i> Login</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h3 class="text-lg font-semibold mb-6 text-white">Kontak Kami</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1 mr-4 text-blue-400"></i>
                            <span class="text-gray-400 text-sm">Jl. Kalimalang<br>Kota Kabupaten Bekasi, 12345</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-4 text-blue-400"></i>
                            <span class="text-gray-400 text-sm">spk-mahasiswa@spkpro.com</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone mr-4 text-blue-400"></i>
                            <span class="text-gray-400 text-sm">+6281391663152</span>
                        </li>
                    </ul>
                </div>

                <!-- Development Team -->
                <div>
                    <h3 class="text-lg font-semibold mb-6 text-white">Tim Pengembang</h3>
                    <p class="text-gray-400 text-sm mb-4">
                        Sistem ini dikembangkan dengan dedikasi oleh tim mahasiswa:
                    </p>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-blue-900 flex items-center justify-center mr-3">
                                <i class="fas fa-user text-blue-300 text-xs"></i>
                            </div>
                            <span class="text-gray-300 text-sm">Aldi Satriya</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-blue-900 flex items-center justify-center mr-3">
                                <i class="fas fa-user text-blue-300 text-xs"></i>
                            </div>
                            <span class="text-gray-300 text-sm">M Ilham Firdaus</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-blue-900 flex items-center justify-center mr-3">
                                <i class="fas fa-user text-blue-300 text-xs"></i>
                            </div>
                            <span class="text-gray-300 text-sm">Asep Jelpa Nasution</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-blue-900 flex items-center justify-center mr-3">
                                <i class="fas fa-user text-blue-300 text-xs"></i>
                            </div>
                            <span class="text-gray-300 text-sm">Alisya Katsulya S</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-blue-900 flex items-center justify-center mr-3">
                                <i class="fas fa-user text-blue-300 text-xs"></i>
                            </div>
                            <span class="text-gray-300 text-sm">Indra Maha Resi</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-gray-800 mt-12 pt-8 text-center">
                <p class="text-gray-500 text-sm">&copy; 2024 <span class="text-blue-400 font-semibold">SPKPRO</span> - Sistem Pendukung Keputusan. All rights reserved.</p>
                <p class="text-gray-500 text-sm mt-2">Version 1.0.0 | Built with <i class="fas fa-heart text-red-500 mx-1"></i> by White Project</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    // Close mobile menu if open
                    document.getElementById('mobile-menu').classList.add('hidden');
                    
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Animation on scroll
        function animateOnScroll() {
            const elements = document.querySelectorAll('.animate-on-scroll');
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                
                if (elementTop < windowHeight - 100) {
                    element.classList.add('animated');
                }
            });
        }

        // Navbar background on scroll
        function updateNavbar() {
            const nav = document.querySelector('nav');
            if (window.scrollY > 50) {
                nav.classList.add('shadow-lg');
                nav.style.backgroundColor = 'rgba(255, 255, 255, 0.98)';
            } else {
                nav.classList.remove('shadow-lg');
                nav.style.backgroundColor = 'rgba(255, 255, 255, 0.98)';
            }
        }

        window.addEventListener('scroll', () => {
            animateOnScroll();
            updateNavbar();
        });
        
        document.addEventListener('DOMContentLoaded', () => {
            animateOnScroll();
            updateNavbar();
        });
    </script>
</body>
</html>