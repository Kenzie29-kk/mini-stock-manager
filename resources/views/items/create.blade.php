@extends('layout')

@section('page_title', 'Tambah Barang')

@section('content')

<div class="max-w-2xl">

    {{-- Error validation global --}}
    @if ($errors->any())
        <div class="mb-5 bg-destructive/10 border border-destructive/20 rounded-xl px-5 py-4">
            <p class="text-sm font-medium text-destructive mb-1">Mohon periksa kembali inputan:</p>
            <ul class="text-xs text-destructive/80 list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-card border border-border rounded-xl overflow-hidden">

        {{-- Header --}}
        <div class="px-6 py-5 border-b border-border">
            <h2 class="text-sm font-semibold text-foreground">Tambah Barang Baru</h2>
            <p class="text-xs text-muted-foreground mt-0.5">Isi semua field yang wajib diisi sebelum menyimpan.</p>
        </div>

        {{-- Form --}}
        <form action="{{ route('items.store') }}" method="POST">
            @csrf

            <div class="px-6 py-5 space-y-5">

                {{-- Baris 1: Nama + Kode --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    {{-- Nama Barang --}}
                    <div>
                        <label class="block text-xs font-medium text-muted-foreground mb-1.5">
                            Nama Barang <span class="text-destructive">*</span>
                        </label>
                        <input type="text"
                               name="nama_barang"
                               value="{{ old('nama_barang') }}"
                               placeholder="cth. Laptop ASUS VivoBook"
                               required
                               class="w-full text-sm border border-border rounded-lg px-3 py-2.5
                                      bg-secondary text-foreground placeholder-muted-foreground
                                      focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent
                                      transition-colors
                                      @error('nama_barang') border-destructive bg-destructive/10 @enderror">
                        @error('nama_barang')
                            <p class="text-xs text-destructive mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kode Barang --}}
                    <div>
                        <label class="block text-xs font-medium text-muted-foreground mb-1.5">
                            Kode Barang <span class="text-destructive">*</span>
                        </label>
                        <input type="text"
                               name="kode_barang"
                               value="{{ old('kode_barang') }}"
                               placeholder="cth. BRG-001"
                               required
                               class="w-full text-sm font-mono border border-border rounded-lg px-3 py-2.5
                                      bg-secondary text-foreground placeholder-muted-foreground
                                      focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent
                                      transition-colors
                                      @error('kode_barang') border-destructive bg-destructive/10 @enderror">
                        <p class="text-xs text-muted-foreground mt-1">Gunakan format unik yang mudah diidentifikasi.</p>
                        @error('kode_barang')
                            <p class="text-xs text-destructive mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Baris 2: Stok + Harga --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    {{-- Stok Barang --}}
                    <div>
                        <label class="block text-xs font-medium text-muted-foreground mb-1.5">
                            Stok Barang <span class="text-destructive">*</span>
                        </label>
                        <input type="number"
                               name="stock_barang"
                               value="{{ old('stock_barang', 0) }}"
                               min="0"
                               required
                               class="w-full text-sm font-mono border border-border rounded-lg px-3 py-2.5
                                      bg-secondary text-foreground
                                      focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent
                                      transition-colors
                                      @error('stock_barang') border-destructive bg-destructive/10 @enderror">
                        <p class="text-xs text-muted-foreground mt-1">Masukkan jumlah stok awal.</p>
                        @error('stock_barang')
                            <p class="text-xs text-destructive mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Harga Barang --}}
                    <div>
                        <label class="block text-xs font-medium text-muted-foreground mb-1.5">
                            Harga Barang <span class="text-destructive">*</span>
                        </label>
                        <div class="flex">
                            <span class="flex items-center px-3 text-xs font-mono text-muted-foreground
                                         bg-secondary border border-r-0 border-border
                                         rounded-l-lg">
                                Rp
                            </span>
                            <input type="number"
                                   name="harga_barang"
                                   value="{{ old('harga_barang', 0) }}"
                                   min="0"
                                   required
                                   class="flex-1 text-sm font-mono border border-border rounded-r-lg px-3 py-2.5
                                          bg-secondary text-foreground
                                          focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent
                                          transition-colors
                                          @error('harga_barang') border-destructive bg-destructive/10 @enderror">
                        </div>
                        @error('harga_barang')
                            <p class="text-xs text-destructive mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

            </div>

            {{-- Footer Aksi --}}
            <div class="flex items-center justify-end gap-3 px-6 py-4
                        border-t border-border bg-secondary/50">
                <a href="{{ route('items.index') }}"
                   class="text-sm font-medium px-4 py-2 rounded-lg border border-border
                          text-muted-foreground hover:bg-secondary hover:text-foreground transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="flex items-center gap-2 text-sm font-medium px-4 py-2
                               rounded-lg bg-accent text-accent-foreground
                               hover:bg-accent/90 transition-colors shadow-lg shadow-accent/20">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Barang
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
