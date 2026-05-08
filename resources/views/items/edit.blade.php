@extends('layout')

@section('page_title', 'Edit Barang')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
        {{-- Header --}}
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
            <h2 class="text-sm font-semibold text-slate-700">Edit Detail Barang</h2>
            <p class="text-xs text-slate-400 mt-0.5">Perbarui informasi stok dan harga barang kamu.</p>
        </div>

        {{-- Form --}}
        <form action="{{ route('items.update', $item->id) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                {{-- Nama Barang --}}
                <div>
                    <label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Nama Barang</label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang', $item->nama_barang) }}" 
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 transition-all @error('nama_barang') border-red-400 @enderror"
                           placeholder="Contoh: Indomie Goreng">
                    @error('nama_barang') <p class="text-red-500 text-[10px] mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                {{-- Kode Barang --}}
                <div>
                    <label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Kode Barang</label>
                    <input type="text" name="kode_barang" value="{{ old('kode_barang', $item->kode_barang) }}" 
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm font-mono text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 transition-all @error('kode_barang') border-red-400 @enderror"
                           placeholder="BRG-001">
                    @error('kode_barang') <p class="text-red-500 text-[10px] mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    {{-- Stok --}}
                    <div>
                        <label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Stok Barang</label>
                        <input type="number" name="stock_barang" value="{{ old('stock_barang', $item->stock_barang) }}" 
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 transition-all @error('stock_barang') border-red-400 @enderror">
                        @error('stock_barang') <p class="text-red-500 text-[10px] mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>

                    {{-- Harga --}}
                    <div>
                        <label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Harga Barang (Rp)</label>
                        <input type="number" name="harga_barang" value="{{ old('harga_barang', (int)$item->harga_barang) }}" 
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-400 transition-all @error('harga_barang') border-red-400 @enderror">
                        @error('harga_barang') <p class="text-red-500 text-[10px] mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Footer Form / Buttons --}}
            <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('items.index') }}" 
                   class="px-4 py-2 text-xs font-medium text-slate-400 hover:text-slate-600 transition-colors">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-slate-900 text-white text-xs font-semibold rounded-lg hover:bg-slate-700 transition-all shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection