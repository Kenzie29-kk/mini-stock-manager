@extends('layout')

@section('page_title', 'Daftar Barang')

@section('content')

{{-- Stat Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-card border border-border rounded-xl p-5 hover:border-accent/50 transition-colors">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-accent/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                </svg>
            </div>
            <span class="text-[10px] font-medium tracking-wider text-muted-foreground uppercase">Total</span>
        </div>
        <p class="text-3xl font-bold text-foreground mb-1">{{ $items->count() }}</p>
        <p class="text-sm text-muted-foreground">Barang tersedia</p>
    </div>
    
    <div class="bg-card border border-border rounded-xl p-5 hover:border-yellow-500/50 transition-colors">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-yellow-500/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                </svg>
            </div>
            <span class="text-[10px] font-medium tracking-wider text-muted-foreground uppercase">Rendah</span>
        </div>
        <p class="text-3xl font-bold text-yellow-400 mb-1">
            {{ $items->filter(fn($i) => $i->stock_barang > 0 && $i->stock_barang <= 5)->count() }}
        </p>
        <p class="text-sm text-muted-foreground">Stok rendah</p>
    </div>
    
    <div class="bg-card border border-border rounded-xl p-5 hover:border-destructive/50 transition-colors">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-destructive/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-destructive" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
            <span class="text-[10px] font-medium tracking-wider text-muted-foreground uppercase">Habis</span>
        </div>
        <p class="text-3xl font-bold text-destructive mb-1">
            {{ $items->filter(fn($i) => $i->stock_barang == 0)->count() }}
        </p>
        <p class="text-sm text-muted-foreground">Stok habis</p>
    </div>
</div>

{{-- Table Card --}}
<div class="bg-card border border-border rounded-xl overflow-hidden">

    {{-- Table Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-4 border-b border-border">
        <h2 class="text-sm font-semibold text-foreground">Daftar Barang</h2>
        <div class="flex items-center gap-3">
            {{-- Search --}}
            <div class="relative flex-1 sm:flex-none">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input type="text"
                       id="search-input"
                       placeholder="Cari barang..."
                       class="w-full sm:w-52 text-sm bg-secondary border-0 rounded-lg pl-9 pr-4 py-2
                              text-foreground placeholder-muted-foreground
                              focus:outline-none focus:ring-2 focus:ring-accent/50">
            </div>
            <a href="{{ route('items.create') }}"
               class="flex items-center gap-2 bg-accent text-accent-foreground text-sm
                      font-medium px-4 py-2 rounded-lg hover:bg-accent/90 transition-colors shadow-lg shadow-accent/20">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M12 5v14m-7-7h14"/>
                </svg>
                <span class="hidden sm:inline">Tambah</span>
            </a>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-secondary/50 border-b border-border">
                    <th class="px-5 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider w-28">Kode</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider">Nama Barang</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider w-28">Stok</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider w-36">Harga</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-muted-foreground uppercase tracking-wider w-32">Aksi</th>
                </tr>
            </thead>
            <tbody id="item-table-body" class="divide-y divide-border">
                @include('items._item_list')
            </tbody>
        </table>
    </div>
</div>

<script>
    const searchInput = document.getElementById('search-input');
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
