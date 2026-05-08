@extends('layout')

@section('page_title', 'Edit Barang')

@section('content')
<div class="max-w-2xl">
    <div class="bg-card border border-border rounded-xl overflow-hidden">
        {{-- Header --}}
        <div class="px-6 py-5 border-b border-border">
            <h2 class="text-sm font-semibold text-foreground">Edit Detail Barang</h2>
            <p class="text-xs text-muted-foreground mt-0.5">Perbarui informasi stok dan harga barang kamu.</p>
        </div>

        {{-- Form --}}
        <form action="{{ route('items.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="px-6 py-5 space-y-5">
                {{-- Nama Barang --}}
                <div>
                    <label class="block text-xs font-medium text-muted-foreground uppercase tracking-wider mb-2">
                        Nama Barang <span class="text-destructive">*</span>
                    </label>
                    <input type="text" 
                           name="nama_barang" 
                           value="{{ old('nama_barang', $item->nama_barang) }}" 
                           class="w-full px-4 py-2.5 bg-secondary border border-border rounded-lg text-sm text-foreground 
                                  focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent transition-all 
                                  @error('nama_barang') border-destructive @enderror"
                           placeholder="Contoh: Indomie Goreng">
                    @error('nama_barang') 
                        <p class="text-destructive text-xs mt-1">{{ $message }}</p> 
                    @enderror
                </div>

                {{-- Kode Barang --}}
                <div>
                    <label class="block text-xs font-medium text-muted-foreground uppercase tracking-wider mb-2">
                        Kode Barang <span class="text-destructive">*</span>
                    </label>
                    <input type="text" 
                           name="kode_barang" 
                           value="{{ old('kode_barang', $item->kode_barang) }}" 
                           class="w-full px-4 py-2.5 bg-secondary border border-border rounded-lg text-sm font-mono text-foreground 
                                  focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent transition-all 
                                  @error('kode_barang') border-destructive @enderror"
                           placeholder="BRG-001">
                    @error('kode_barang') 
                        <p class="text-destructive text-xs mt-1">{{ $message }}</p> 
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    {{-- Stok --}}
                    <div>
                        <label class="block text-xs font-medium text-muted-foreground uppercase tracking-wider mb-2">
                            Stok Barang <span class="text-destructive">*</span>
                        </label>
                        <input type="number" 
                               name="stock_barang" 
                               value="{{ old('stock_barang', $item->stock_barang) }}" 
                               class="w-full px-4 py-2.5 bg-secondary border border-border rounded-lg text-sm font-mono text-foreground 
                                      focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent transition-all 
                                      @error('stock_barang') border-destructive @enderror">
                        @error('stock_barang') 
                            <p class="text-destructive text-xs mt-1">{{ $message }}</p> 
                        @enderror
                    </div>

                    {{-- Harga --}}
                    <div>
                        <label class="block text-xs font-medium text-muted-foreground uppercase tracking-wider mb-2">
                            Harga Barang (Rp) <span class="text-destructive">*</span>
                        </label>
                        <div class="flex">
                            <span class="flex items-center px-3 text-xs font-mono text-muted-foreground
                                         bg-secondary border border-r-0 border-border
                                         rounded-l-lg">
                                Rp
                            </span>
                            <input type="number" 
                                   name="harga_barang" 
                                   value="{{ old('harga_barang', (int)$item->harga_barang) }}" 
                                   class="flex-1 px-4 py-2.5 bg-secondary border border-border rounded-r-lg text-sm font-mono text-foreground 
                                          focus:outline-none focus:ring-2 focus:ring-accent/50 focus:border-accent transition-all 
                                          @error('harga_barang') border-destructive @enderror">
                        </div>
                        @error('harga_barang') 
                            <p class="text-destructive text-xs mt-1">{{ $message }}</p> 
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Footer Form / Buttons --}}
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-border bg-secondary/50">
                <a href="{{ route('items.index') }}" 
                   class="px-4 py-2 text-sm font-medium text-muted-foreground hover:text-foreground transition-colors">
                    Batal
                </a>
                <button type="submit" 
                        class="flex items-center gap-2 px-5 py-2 bg-accent text-accent-foreground text-sm font-medium rounded-lg 
                               hover:bg-accent/90 transition-all shadow-lg shadow-accent/20">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
