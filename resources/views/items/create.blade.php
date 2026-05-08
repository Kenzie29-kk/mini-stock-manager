@extends('layout')

@section('page_title', 'Tambah Barang')

@section('content')

<div class="max-w-2xl">

    {{-- Error validation global --}}
    @if ($errors->any())
        <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl px-5 py-4">
            <p class="text-sm font-medium mb-1">Mohon periksa kembali inputan:</p>
            <ul class="text-xs list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">

        {{-- Header --}}
        <div class="px-6 py-5 border-b border-slate-100">
            <h2 class="text-sm font-semibold text-slate-700">Tambah Barang Baru</h2>
            <p class="text-xs text-slate-400 mt-0.5">Isi semua field yang wajib diisi sebelum menyimpan.</p>
        </div>

        {{-- Form --}}
        <form action="{{ route('items.store') }}" method="POST">
            @csrf

            <div class="px-6 py-5 space-y-5">

                {{-- Baris 1: Nama + Kode --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    {{-- Nama Barang --}}
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1.5">
                            Nama Barang <span class="text-red-400">*</span>
                        </label>
                        <input type="text"
                               name="nama_barang"
                               value="{{ old('nama_barang') }}"
                               placeholder="cth. Laptop ASUS VivoBook"
                               required
                               class="w-full text-sm border border-slate-200 rounded-lg px-3 py-2.5
                                      bg-slate-50 text-slate-800 placeholder-slate-300
                                      focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-300
                                      transition-colors
                                      @error('nama_barang') border-red-300 bg-red-50 @enderror">
                        @error('nama_barang')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kode Barang --}}
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1.5">
                            Kode Barang <span class="text-red-400">*</span>
                        </label>
                        <input type="text"
                               name="kode_barang"
                               value="{{ old('kode_barang') }}"
                               placeholder="cth. BRG-001"
                               required
                               class="w-full text-sm font-mono border border-slate-200 rounded-lg px-3 py-2.5
                                      bg-slate-50 text-slate-800 placeholder-slate-300
                                      focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-300
                                      transition-colors
                                      @error('kode_barang') border-red-300 bg-red-50 @enderror">
                        <p class="text-xs text-slate-400 mt-1">Gunakan format unik yang mudah diidentifikasi.</p>
                        @error('kode_barang')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Baris 2: Stok + Harga --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    {{-- Stok Barang --}}
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1.5">
                            Stok Barang <span class="text-red-400">*</span>
                        </label>
                        <input type="number"
                               name="stock_barang"
                               value="{{ old('stock_barang', 0) }}"
                               min="0"
                               required
                               class="w-full text-sm font-mono border border-slate-200 rounded-lg px-3 py-2.5
                                      bg-slate-50 text-slate-800
                                      focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-300
                                      transition-colors
                                      @error('stock_barang') border-red-300 bg-red-50 @enderror">
                        <p class="text-xs text-slate-400 mt-1">Masukkan jumlah stok awal.</p>
                        @error('stock_barang')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Harga Barang --}}
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1.5">
                            Harga Barang <span class="text-red-400">*</span>
                        </label>
                        <div class="flex">
                            <span class="flex items-center px-3 text-xs font-mono text-slate-400
                                         bg-slate-100 border border-r-0 border-slate-200
                                         rounded-l-lg">
                                Rp
                            </span>
                            <input type="number"
                                   name="harga_barang"
                                   value="{{ old('harga_barang', 0) }}"
                                   min="0"
                                   required
                                   class="flex-1 text-sm font-mono border border-slate-200 rounded-r-lg px-3 py-2.5
                                          bg-slate-50 text-slate-800
                                          focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-300
                                          transition-colors
                                          @error('harga_barang') border-red-300 bg-red-50 @enderror">
                        </div>
                        @error('harga_barang')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

            </div>

            {{-- Footer Aksi --}}
            <div class="flex items-center justify-end gap-3 px-6 py-4
                        border-t border-slate-100 bg-slate-50">
                <a href="{{ route('items.index') }}"
                   class="text-xs font-medium px-4 py-2 rounded-lg border border-slate-200
                          text-slate-500 hover:bg-slate-100 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="flex items-center gap-2 text-xs font-medium px-4 py-2
                               rounded-lg bg-slate-900 text-white
                               hover:bg-slate-700 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Barang
                </button>
            </div>

        </form>
    </div>
</div>

@endsection