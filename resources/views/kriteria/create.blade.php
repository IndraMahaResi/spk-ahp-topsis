@extends('layouts.app')

@section('title', isset($kriteria) ? 'Edit Kriteria' : 'Tambah Kriteria')
@section('subtitle', isset($kriteria) ? 'Perbarui data kriteria' : 'Tambahkan kriteria baru ke sistem')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow">
        <!-- Card Header -->
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center">
                        <i class="fas fa-list-check text-purple-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800">
                        {{ isset($kriteria) ? 'Edit Kriteria' : 'Tambah Kriteria Baru' }}
                    </h3>
                    <p class="text-sm text-gray-600">
                        {{ isset($kriteria)
                            ? 'Ubah informasi kriteria yang sudah ada'
                            : 'Isi form berikut untuk menambahkan kriteria' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Form -->
        <form method="POST"
              action="{{ isset($kriteria) ? route('kriteria.update', $kriteria->id) : route('kriteria.store') }}">
            @csrf
            @isset($kriteria)
                @method('PUT')
            @endisset

            <div class="p-6 space-y-6">
                <!-- Kode Kriteria -->
                <div>
                    <label for="kode" class="block text-sm font-medium text-gray-700 mb-1">
                        Kode Kriteria <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-hashtag text-gray-400"></i>
                        </div>
                        <input type="text"
                               id="kode"
                               name="kode"
                               value="{{ old('kode', $kriteria->kode ?? '') }}"
                               class="pl-10 pr-4 py-3 w-full border border-gray-300 rounded-lg
                                      focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-colors"
                               placeholder="Contoh: C1, C2"
                               required>
                    </div>
                    @error('kode')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Kode harus unik dan konsisten</p>
                </div>

                <!-- Nama Kriteria -->
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Kriteria <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-font text-gray-400"></i>
                        </div>
                        <input type="text"
                               id="nama"
                               name="nama"
                               value="{{ old('nama', $kriteria->nama ?? '') }}"
                               class="pl-10 pr-4 py-3 w-full border border-gray-300 rounded-lg
                                      focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-colors"
                               placeholder="Contoh: Harga, Kualitas"
                               required>
                    </div>
                    @error('nama')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Gunakan nama yang deskriptif</p>
                </div>

                <!-- Jenis Kriteria -->
                <div>
                    <label for="jenis" class="block text-sm font-medium text-gray-700 mb-1">
                        Jenis Kriteria <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-sliders-h text-gray-400"></i>
                        </div>
                        <select id="jenis"
                                name="jenis"
                                class="pl-10 pr-4 py-3 w-full border border-gray-300 rounded-lg
                                       focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-colors"
                                required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="benefit"
                                {{ old('jenis', $kriteria->jenis ?? '') == 'benefit' ? 'selected' : '' }}>
                                Benefit (nilai besar lebih baik)
                            </option>
                            <option value="cost"
                                {{ old('jenis', $kriteria->jenis ?? '') == 'cost' ? 'selected' : '' }}>
                                Cost (nilai kecil lebih baik)
                            </option>
                        </select>
                    </div>
                    @error('jenis')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tips -->
                <div class="border-t border-gray-200 pt-6">
                    <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-lightbulb text-purple-400"></i>
                            </div>
                            <div class="ml-3">
                                <h5 class="text-sm font-medium text-purple-800">Tips Kriteria</h5>
                                <ul class="mt-2 text-sm text-purple-700 list-disc list-inside space-y-1">
                                    <li>Jenis Benefit → semakin besar semakin baik</li>
                                    <li>Jenis Cost → semakin kecil semakin baik</li>
                                    <li>Kriteria akan digunakan pada perhitungan AHP & TOPSIS</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Footer -->
            <div class="px-6 py-4 bg-gray-50 rounded-b-lg border-t border-gray-200">
                <div class="flex justify-between items-center">
                    <a href="{{ route('kriteria.index') }}"
                       class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700
                              rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>

                    <div class="flex space-x-3">
                        <button type="reset"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700
                                       rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="fas fa-redo mr-2"></i>
                            Reset
                        </button>

                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-purple-600 text-white
                                       rounded-lg hover:bg-purple-700 transition-colors">
                            <i class="fas fa-save mr-2"></i>
                            {{ isset($kriteria) ? 'Update Kriteria' : 'Simpan Kriteria' }}
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
