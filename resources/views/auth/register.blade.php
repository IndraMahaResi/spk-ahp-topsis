@extends('layouts.auth')

@section('title', 'Register')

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

    <!-- RIGHT : Register Form -->
    <div class="flex flex-col justify-center p-8">
        <div class="mb-6">
            <h3 class="text-2xl font-bold text-gray-800">Create Account</h3>
            <p class="text-sm text-gray-600">
                Daftarkan akun untuk mulai menggunakan sistem pendukung keputusan.
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Full Name
                </label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="px-4 py-3 w-full border border-gray-300 rounded-lg
                           focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Your full name">
                @error('name')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Email
                </label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="px-4 py-3 w-full border border-gray-300 rounded-lg
                           focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="nama@email.com">
                @error('email')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>
                <input
                    type="password"
                    name="password"
                    required
                    class="px-4 py-3 w-full border border-gray-300 rounded-lg
                           focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="••••••••">
                @error('password')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Confirm Password
                </label>
                <input
                    type="password"
                    name="password_confirmation"
                    required
                    class="px-4 py-3 w-full border border-gray-300 rounded-lg
                           focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="••••••••">
            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full flex justify-center items-center px-4 py-3
                       bg-blue-600 text-white rounded-lg font-semibold
                       hover:bg-blue-700 transition">
                Register
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-medium">
                Login
            </a>
        </div>
    </div>
</div>
@endsection
