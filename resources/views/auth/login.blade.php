@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="w-full max-w-4xl mx-auto grid md:grid-cols-2 bg-white rounded-xl shadow-lg overflow-hidden">

    <!-- LEFT : Branding -->
    <div class="hidden md:flex flex-col justify-center items-center bg-gradient-to-br from-blue-600 to-indigo-700 p-8 text-white">

        <!-- Logo -->
        <div class="mb-6">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 400 420"
                fill="none"
                width="200"
                height="200">
                <path d="M200 30 L370 300 L30 300 Z" stroke="#ffffff" stroke-width="18" stroke-linejoin="round" />
                <path d="M200 90 L300 260 L100 260 Z" stroke="#ffffff" stroke-width="14" stroke-linejoin="round" />
                <path d="M200 140 L250 230 L150 230 Z" stroke="#ffffff" stroke-width="10" stroke-linejoin="round" />
                <text
                    x="200"
                    y="360"
                    text-anchor="middle"
                    fill="#ffffff"
                    font-size="18"
                    letter-spacing="2"
                    font-family="Orbitron, Exo, Rajdhani, Arial, sans-serif">
                    DECISION SUPPORT SYSTEM
                </text>
            </svg>
        </div>

        <h2 class="text-2xl font-bold text-center mb-2 tracking-tight text-white drop-shadow-md">
            Hybrid AHP–TOPSIS Decision Engine
        </h2>
        <p class="text-sm text-slate-300 text-center leading-relaxed max-w-xl mx-auto">
            A data-driven decision engine that integrates AHP and TOPSIS
            to ensure consistent, objective, and quantifiable decision-making.
        </p>


    </div>

    <!-- RIGHT : Login Form -->
    <div class="flex flex-col justify-center p-8">
        <div class="mb-6">
            <h3 class="text-2xl font-bold text-gray-800">Login</h3>
            <p class="text-sm text-gray-600">
                Masuk ke sistem untuk mengelola kriteria, alternatif, dan perhitungan keputusan.
            </p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                    Email
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-envelope text-gray-400"></i>
                    </div>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="pl-10 pr-4 py-3 w-full border border-gray-300 rounded-lg
                               focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="nama@email.com">
                </div>
                @error('email')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-400"></i>
                    </div>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="pl-10 pr-4 py-3 w-full border border-gray-300 rounded-lg
                               focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="••••••••">
                </div>
                @error('password')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full flex justify-center items-center px-4 py-3
                       bg-blue-600 text-white rounded-lg font-semibold
                       hover:bg-blue-700 transition">
                <i class="fas fa-sign-in-alt mr-2"></i>
                Login
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-blue-600 hover:underline font-medium">
                Daftar sekarang
            </a>
        </div>
    </div>
</div>
@endsection