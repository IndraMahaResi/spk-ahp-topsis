@extends('layouts.landing')

@section('content')
<!-- Hero Section (Professional & Clean) -->
<section id="home" class="hero-gradient text-white py-24 relative">
    <div class="max-w-5xl mx-auto px-4 text-center">

        <!-- Logo -->
        <div class="flex justify-center mb-8">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 420" width="140" height="140">
                <path d="M200 30 L370 300 L30 300 Z" stroke="#ffffff" stroke-width="14" fill="none" />
                <path d="M200 100 L290 260 L110 260 Z" stroke="#ffffff" stroke-width="10" fill="none" />
            </svg>
        </div>

        <!-- Title -->
        <h1 class="text-4xl md:text-5xl font-bold mb-5">
            Sistem Pendukung Keputusan
            <span class="block mt-2 text-yellow-300">
                Metode AHP – TOPSIS
            </span>
        </h1>

        <!-- Description -->
        <p class="text-lg md:text-xl text-blue-100 max-w-3xl mx-auto leading-relaxed">
            Aplikasi sistem pendukung keputusan berbasis metode
            <span class="font-semibold">Analytical Hierarchy Process (AHP)</span>
            dan
            <span class="font-semibold">Technique for Order Preference by Similarity to Ideal Solution (TOPSIS)</span>
            yang dirancang untuk membantu proses pengambilan keputusan multi-kriteria secara objektif,
            terstruktur, dan terukur.
        </p>

    </div>
</section>

<!-- About Section -->
<section id="about" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4 animate-on-scroll">
                Tentang <span class="text-blue-600">SPKPRO</span>
            </h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto animate-on-scroll" style="transition-delay: 0.1s;">
                Platform cerdas yang menggabungkan dua metode pengambilan keputusan terkemuka:
                <span class="font-semibold text-blue-600">AHP (Analytical Hierarchy Process)</span> dan
                <span class="font-semibold text-green-600">TOPSIS (Technique for Order Preference by Similarity to Ideal Solution)</span>
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center p-8 rounded-2xl border border-gray-100 hover:border-blue-200 transition-all duration-300 animate-on-scroll">
                <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-gradient-to-br from-blue-100 to-blue-50 flex items-center justify-center shadow-lg">
                    <i class="fas fa-cogs text-blue-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Analisis Komprehensif</h3>
                <p class="text-gray-600">Analisis multi-kriteria dengan mempertimbangkan semua faktor penting secara menyeluruh</p>
            </div>
            <div class="text-center p-8 rounded-2xl border border-gray-100 hover:border-green-200 transition-all duration-300 animate-on-scroll" style="transition-delay: 0.1s;">
                <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-gradient-to-br from-green-100 to-green-50 flex items-center justify-center shadow-lg">
                    <i class="fas fa-chart-line text-green-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Hasil Akurat</h3>
                <p class="text-gray-600">Perhitungan matematis yang presisi untuk hasil terbaik dan dapat dipertanggungjawabkan</p>
            </div>
            <div class="text-center p-8 rounded-2xl border border-gray-100 hover:border-purple-200 transition-all duration-300 animate-on-scroll" style="transition-delay: 0.2s;">
                <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-gradient-to-br from-purple-100 to-purple-50 flex items-center justify-center shadow-lg">
                    <i class="fas fa-bolt text-purple-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Proses Cepat</h3>
                <p class="text-gray-600">Otomatisasi perhitungan kompleks dalam hitungan detik, menghemat waktu dan tenaga</p>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4 animate-on-scroll">
                Fitur <span class="text-blue-600">Unggulan</span>
            </h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto animate-on-scroll" style="transition-delay: 0.1s;">
                Semua yang Anda butuhkan untuk pengambilan keputusan yang optimal dan efisien
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white rounded-xl shadow-lg p-8 feature-card animate-on-scroll">
                <div class="w-14 h-14 mb-6 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center shadow-sm">
                    <i class="fas fa-sliders-h text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Manajemen Kriteria</h3>
                <p class="text-gray-600">Definisikan kriteria dengan bobot yang sesuai menggunakan metode AHP</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-8 feature-card animate-on-scroll" style="transition-delay: 0.1s;">
                <div class="w-14 h-14 mb-6 rounded-xl bg-gradient-to-br from-green-50 to-green-100 flex items-center justify-center shadow-sm">
                    <i class="fas fa-users text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Manajemen Alternatif</h3>
                <p class="text-gray-600">Kelola berbagai alternatif yang akan dinilai berdasarkan kriteria</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-8 feature-card animate-on-scroll" style="transition-delay: 0.2s;">
                <div class="w-14 h-14 mb-6 rounded-xl bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center shadow-sm">
                    <i class="fas fa-balance-scale text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Perbandingan AHP</h3>
                <p class="text-gray-600">Lakukan perbandingan berpasangan untuk menentukan prioritas kriteria</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-8 feature-card animate-on-scroll" style="transition-delay: 0.3s;">
                <div class="w-14 h-14 mb-6 rounded-xl bg-gradient-to-br from-red-50 to-red-100 flex items-center justify-center shadow-sm">
                    <i class="fas fa-star text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Penilaian Alternatif</h3>
                <p class="text-gray-600">Beri nilai pada setiap alternatif untuk setiap kriteria yang ditetapkan</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-8 feature-card animate-on-scroll" style="transition-delay: 0.4s;">
                <div class="w-14 h-14 mb-6 rounded-xl bg-gradient-to-br from-yellow-50 to-yellow-100 flex items-center justify-center shadow-sm">
                    <i class="fas fa-calculator text-yellow-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Perhitungan TOPSIS</h3>
                <p class="text-gray-600">Otomatis hitung ranking alternatif menggunakan metode TOPSIS</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-8 feature-card animate-on-scroll" style="transition-delay: 0.5s;">
                <div class="w-14 h-14 mb-6 rounded-xl bg-gradient-to-br from-indigo-50 to-indigo-100 flex items-center justify-center shadow-sm">
                    <i class="fas fa-file-pdf text-indigo-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Laporan PDF</h3>
                <p class="text-gray-600">Ekspor hasil lengkap dalam format PDF untuk dokumentasi profesional</p>
            </div>
        </div>
    </div>
</section>

<!-- Methodology Section -->
<section id="method" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4 animate-on-scroll">
                Metodologi <span class="text-blue-600">Hybrid AHP-TOPSIS</span>
            </h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto animate-on-scroll" style="transition-delay: 0.1s;">
                Kombinasi dua metode terbaik untuk pengambilan keputusan multi-kriteria yang akurat
            </p>
        </div>

        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="animate-on-scroll">
                <div class="mb-12">
                    <div class="flex items-center mb-6">
                        <div class="step-number">1</div>
                        <h3 class="text-2xl font-bold text-gray-800">Analytical Hierarchy Process (AHP)</h3>
                    </div>
                    <p class="text-gray-700 mb-6 text-lg leading-relaxed">
                        Metode untuk menentukan bobot relatif setiap kriteria melalui perbandingan berpasangan.
                        Memastikan konsistensi logis dalam penilaian prioritas dengan <span class="font-semibold text-green-600">CR < 0.1</span>.
                    </p>
                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center">
                                    <i class="fas fa-check text-green-600 text-xs"></i>
                                </div>
                            </div>
                            <span class="ml-3 text-gray-700">Struktur hierarki kriteria dan sub-kriteria</span>
                        </li>
                        <li class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center">
                                    <i class="fas fa-check text-green-600 text-xs"></i>
                                </div>
                            </div>
                            <span class="ml-3 text-gray-700">Perbandingan berpasangan menggunakan skala Saaty 1-9</span>
                        </li>
                        <li class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center">
                                    <i class="fas fa-check text-green-600 text-xs"></i>
                                </div>
                            </div>
                            <span class="ml-3 text-gray-700">Perhitungan konsistensi rasio (CR < 0.1)</span>
                        </li>
                    </ul>
                </div>

                <div class="animate-on-scroll" style="transition-delay: 0.2s;">
                    <div class="flex items-center mb-6">
                        <div class="step-number">2</div>
                        <h3 class="text-2xl font-bold text-gray-800">TOPSIS Method</h3>
                    </div>
                    <p class="text-gray-700 mb-6 text-lg leading-relaxed">
                        Teknik untuk mengurutkan alternatif berdasarkan kedekatan dengan solusi ideal positif
                        dan jarak dari solusi ideal negatif.
                    </p>
                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center">
                                    <i class="fas fa-check text-blue-600 text-xs"></i>
                                </div>
                            </div>
                            <span class="ml-3 text-gray-700">Normalisasi matriks keputusan</span>
                        </li>
                        <li class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center">
                                    <i class="fas fa-check text-blue-600 text-xs"></i>
                                </div>
                            </div>
                            <span class="ml-3 text-gray-700">Penentuan solusi ideal positif (A+) dan negatif (A-)</span>
                        </li>
                        <li class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center">
                                    <i class="fas fa-check text-blue-600 text-xs"></i>
                                </div>
                            </div>
                            <span class="ml-3 text-gray-700">Perhitungan koefisien kedekatan relatif</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="relative animate-on-scroll" style="transition-delay: 0.3s;">
                <div class="bg-gradient-to-br from-blue-50 via-white to-indigo-50 rounded-2xl p-8 shadow-xl border border-blue-100">
                    <h3 class="text-2xl font-bold text-gray-800 mb-8 text-center">Alur Kerja Sistem</h3>
                    <div class="space-y-6">
                        <div class="flex items-center bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 text-white flex items-center justify-center font-bold shadow-md">
                                1
                            </div>
                            <div class="ml-6">
                                <h4 class="font-semibold text-gray-800">Input Kriteria</h4>
                                <p class="text-sm text-gray-600 mt-1">Tentukan kriteria dan jenisnya (benefit/cost)</p>
                            </div>
                        </div>
                        <div class="flex items-center bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-green-500 to-green-600 text-white flex items-center justify-center font-bold shadow-md">
                                2
                            </div>
                            <div class="ml-6">
                                <h4 class="font-semibold text-gray-800">Perbandingan AHP</h4>
                                <p class="text-sm text-gray-600 mt-1">Tentukan bobot dengan perbandingan berpasangan</p>
                            </div>
                        </div>
                        <div class="flex items-center bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-purple-500 to-purple-600 text-white flex items-center justify-center font-bold shadow-md">
                                3
                            </div>
                            <div class="ml-6">
                                <h4 class="font-semibold text-gray-800">Input Alternatif</h4>
                                <p class="text-sm text-gray-600 mt-1">Masukkan alternatif yang akan dinilai</p>
                            </div>
                        </div>
                        <div class="flex items-center bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-yellow-500 to-yellow-600 text-white flex items-center justify-center font-bold shadow-md">
                                4
                            </div>
                            <div class="ml-6">
                                <h4 class="font-semibold text-gray-800">Penilaian Alternatif</h4>
                                <p class="text-sm text-gray-600 mt-1">Beri nilai untuk setiap kriteria</p>
                            </div>
                        </div>
                        <div class="flex items-center bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-red-500 to-red-600 text-white flex items-center justify-center font-bold shadow-md">
                                5
                            </div>
                            <div class="ml-6">
                                <h4 class="font-semibold text-gray-800">Perhitungan TOPSIS</h4>
                                <p class="text-sm text-gray-600 mt-1">Sistem menghitung ranking otomatis</p>
                            </div>
                        </div>
                        <div class="flex items-center bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-500 to-indigo-600 text-white flex items-center justify-center font-bold shadow-md">
                                6
                            </div>
                            <div class="ml-6">
                                <h4 class="font-semibold text-gray-800">Hasil & Laporan</h4>
                                <p class="text-sm text-gray-600 mt-1">Lihat ranking dan ekspor hasil</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Guide Section -->
<section id="guide" class="py-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4 animate-on-scroll">
                Cara Menggunakan <span class="text-blue-600">SPKPRO</span>
            </h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto animate-on-scroll" style="transition-delay: 0.1s;">
                Langkah-langkah sederhana untuk mulai membuat keputusan yang lebih baik dan terukur
            </p>
        </div>

        <div class="max-w-5xl mx-auto">
            <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12 border border-gray-100 animate-on-scroll">
                <div class="space-y-10">
                    @php
                    $steps = [
                    ['icon' => 'fa-user-plus', 'color' => 'blue', 'title' => 'Registrasi Akun', 'desc' => 'Daftar akun baru dengan mengisi formulir registrasi. Proses cepat dan gratis.'],
                    ['icon' => 'fa-list', 'color' => 'green', 'title' => 'Buat Kriteria', 'desc' => 'Tentukan kriteria penilaian beserta jenisnya (benefit atau cost).'],
                    ['icon' => 'fa-balance-scale-left', 'color' => 'purple', 'title' => 'Perbandingan AHP', 'desc' => 'Lakukan perbandingan berpasangan untuk menentukan bobot setiap kriteria.'],
                    ['icon' => 'fa-users', 'color' => 'yellow', 'title' => 'Tambah Alternatif', 'desc' => 'Masukkan alternatif-alternatif yang akan dinilai berdasarkan kriteria.'],
                    ['icon' => 'fa-star', 'color' => 'red', 'title' => 'Beri Nilai', 'desc' => 'Beri nilai untuk setiap alternatif pada setiap kriteria yang telah dibuat.'],
                    ['icon' => 'fa-chart-bar', 'color' => 'indigo', 'title' => 'Lihat Hasil', 'desc' => 'Sistem akan menghitung dan menampilkan ranking alternatif terbaik.'],
                    ];
                    @endphp

                    @foreach($steps as $index => $step)
                    <div class="flex items-start group" style="animation-delay: {{ $index * 0.1 }}s">
                        <div class="flex-shrink-0">
                            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-{{ $step['color'] }}-50 to-{{ $step['color'] }}-100 flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow duration-300">
                                <i class="fas {{ $step['icon'] }} text-{{ $step['color'] }}-600 text-xl"></i>
                            </div>
                        </div>
                        <div class="ml-6 pt-1">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $index + 1 }}. {{ $step['title'] }}</h3>
                            <p class="text-gray-600 leading-relaxed">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-16 pt-12 border-t border-gray-200 text-center bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-8">
                    <h4 class="text-2xl font-bold text-gray-800 mb-4">Siap membuat keputusan yang lebih baik?</h4>
                    <p class="text-lg text-gray-700 mb-8 max-w-2xl mx-auto">
                        Bergabunglah dengan ribuan profesional yang telah menggunakan SPKPRO untuk pengambilan keputusan yang lebih baik
                    </p>
                    <a href="{{ route('register') }}" class="group inline-flex items-center px-10 py-5 bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-xl font-bold hover:from-blue-700 hover:to-indigo-800 transition-all duration-300 shadow-xl hover:shadow-2xl hover:scale-105">
                        <i class="fas fa-rocket mr-4 text-xl group-hover:animate-bounce"></i>
                        Daftar Sekarang - Gratis!
                    </a>
                    <p class="mt-6 text-sm text-gray-600">
                        <i class="fas fa-shield-alt mr-2"></i> 100% Aman •
                        <i class="fas fa-clock mr-2 ml-4"></i> Setup dalam 5 menit •
                        <i class="fas fa-life-ring mr-2 ml-4"></i> Support 24/7
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-blue-900 via-blue-800 to-indigo-900 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-64 h-64 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-pulse" style="animation-delay: 2s"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h2 class="text-3xl md:text-5xl font-bold mb-6 animate-on-scroll">
            Mulai Perjalanan Keputusan Anda <span class="text-yellow-300">Hari Ini</span>
        </h2>
        <p class="text-xl md:text-2xl mb-10 max-w-3xl mx-auto animate-on-scroll" style="transition-delay: 0.1s;">
            Bergabung dengan ratusan pengguna yang telah membuat keputusan lebih baik dengan SPKPRO
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-8 animate-on-scroll" style="transition-delay: 0.2s;">
            <a href="{{ route('register') }}" class="group bg-white text-blue-600 hover:text-blue-700 px-10 py-5 rounded-xl text-lg font-bold transition-all duration-300 shadow-2xl hover:shadow-3xl hover:scale-105 transform">
                <i class="fas fa-user-plus mr-3 group-hover:rotate-12 transition-transform"></i>
                Buat Akun Gratis
            </a>
            <a href="{{ route('login') }}" class="group border-2 border-white hover:bg-white hover:text-blue-600 px-10 py-5 rounded-xl text-lg font-bold transition-all duration-300 hover:scale-105 transform">
                <i class="fas fa-sign-in-alt mr-3 group-hover:animate-bounce"></i>
                Login ke Akun
            </a>
        </div>

        <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto animate-on-scroll" style="transition-delay: 0.3s;">
            <div class="text-center">
                <div class="text-3xl font-bold text-yellow-300">LIVE</div>
                <div class="text-blue-200 text-sm mt-2">Live Data</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-yellow-300">98%</div>
                <div class="text-blue-200 text-sm mt-2">Kepuasan Pengguna</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-yellow-300">24/7</div>
                <div class="text-blue-200 text-sm mt-2">Support Online</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-yellow-300">∞</div>
                <div class="text-blue-200 text-sm mt-2">Perhitungan Gratis</div>
            </div>
        </div>
    </div>
</section>
@endsection