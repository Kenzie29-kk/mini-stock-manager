@extends('layout')

@section('page_title', 'Daftar Barang')

@section('content')

{{-- Stat Cards --}}
<div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-6">
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Total Barang</p>
        <p class="text-2xl font-semibold text-slate-800 font-mono">{{ $items->count() }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Stok Rendah</p>
        <p class="text-2xl font-semibold text-amber-600 font-mono">
            {{ $items->filter(fn($i) => $i->stock_barang > 0 && $i->stock_barang <= 5)->count() }}
        </p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Stok Habis</p>
        <p class="text-2xl font-semibold text-red-500 font-mono">
            {{ $items->filter(fn($i) => $i->stock_barang == 0)->count() }}
        </p>
    </div>
</div>

{{-- Tabel Card --}}
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">

    {{-- Header tabel --}}
    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
        <h2 class="text-sm font-semibold text-slate-700">Daftar Barang</h2>
        <div class="flex items-center gap-3">
            {{-- Search (opsional, bisa dihubungkan ke filter controller) --}}
            <input type="text"
                   placeholder="Cari barang..."
                   class="text-sm border border-slate-200 rounded-lg px-3 py-1.5
                          bg-slate-50 text-slate-700 placeholder-slate-400
                          focus:outline-none focus:ring-2 focus:ring-blue-100 w-40 lg:w-52">
            <a href="{{ route('items.create') }}"
               class="flex items-center gap-1.5 bg-slate-900 text-white text-xs
                      font-medium px-3.5 py-2 rounded-lg hover:bg-slate-700 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" d="M12 5v14m-7-7h14"/>
                </svg>
                Tambah
            </a>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="px-5 py-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider w-28">Kode</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider">Nama Barang</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider w-28">Stok</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider w-36">Harga</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-slate-400 uppercase tracking-wider w-32">Aksi</th>
                </tr>
            </thead>
           <tbody id="item-table-body" class="divide-y divide-slate-50">
    {{-- Cukup baris ini saja, jangan ada @forelse lagi di bawahnya --}}
    @include('items._item_list')
</tbody>
            </tbody>
        </table>
    </div>
</div>
<script>
    // Cari input search berdasarkan placeholder atau tambahkan id="search-input" di HTML-nya
    const searchInput = document.querySelector('input[placeholder="Cari barang..."]');
    const tableBody = document.getElementById('item-table-body');

    searchInput.addEventListener('input', function() {
        let query = this.value;

        fetch(`{{ route('items.index') }}?search=${query}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(data => {
            tableBody.innerHTML = data;
        })
        .catch(error => console.error('Error:', error));
    });
</script>

@endsection