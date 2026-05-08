{{-- resources/views/items/_item_list.blade.php --}}
@forelse ($items as $index => $item)
    <tr class="table-row-hover group" style="animation: fadeInUp 0.4s ease-out forwards; animation-delay: {{ $index * 50 }}ms; opacity: 0;">
        {{-- Kode --}}
        <td class="px-5 py-3.5 font-mono text-xs text-muted-foreground">
            <span class="inline-flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-accent/50 group-hover:bg-accent transition-colors duration-200"></span>
                {{ $item->kode_barang }}
            </span>
        </td>

        {{-- Nama --}}
        <td class="px-5 py-3.5 font-medium text-foreground group-hover:text-accent transition-colors duration-200">
            {{ $item->nama_barang }}
        </td>

        {{-- Stok + badge warna --}}
        <td class="px-5 py-3.5">
            @if ($item->stock_barang == 0)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium bg-destructive/10 text-destructive group-hover:bg-destructive/20 transition-colors duration-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-destructive animate-pulse"></span>
                    Habis
                </span>
            @elseif ($item->stock_barang <= 5)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium bg-yellow-500/10 text-yellow-400 group-hover:bg-yellow-500/20 transition-colors duration-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 animate-pulse"></span>
                    {{ $item->stock_barang }}
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium bg-accent/10 text-accent group-hover:bg-accent/20 transition-colors duration-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-accent"></span>
                    {{ $item->stock_barang }}
                </span>
            @endif
        </td>

        {{-- Harga --}}
        <td class="px-5 py-3.5 font-mono text-sm text-foreground">
            Rp {{ number_format($item->harga_barang, 0, ',', '.') }}
        </td>

        {{-- Aksi --}}
        <td class="px-5 py-3.5 print-hide">
            <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                <a href="{{ route('items.edit', $item->id) }}"
                   class="text-xs font-medium px-3 py-1.5 rounded-lg bg-secondary text-foreground hover:bg-accent hover:text-accent-foreground transition-all duration-200 transform hover:scale-105">
                    Edit
                </a>

                <form action="{{ route('items.destroy', $item->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin mau hapus \'{{ addslashes($item->nama_barang) }}\'?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="text-xs font-medium px-3 py-1.5 rounded-lg bg-destructive/10 text-destructive hover:bg-destructive hover:text-white transition-all duration-200 transform hover:scale-105">
                        Hapus
                    </button>
                </form>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="5" class="px-5 py-16 text-center">
            <div class="flex flex-col items-center gap-3 animate-fade-in">
                <div class="w-16 h-16 rounded-2xl bg-secondary flex items-center justify-center animate-float">
                    <svg class="w-8 h-8 text-muted-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-foreground mb-1">Tidak ada data barang</p>
                    <p class="text-xs text-muted-foreground mb-4">Mulai tambahkan barang ke inventaris Anda</p>
                    <a href="{{ route('items.create') }}" 
                       class="inline-flex items-center gap-2 text-sm font-medium px-4 py-2 rounded-lg bg-accent text-accent-foreground hover:bg-accent/90 transition-all duration-200 btn-hover">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" d="M12 5v14m-7-7h14"/>
                        </svg>
                        Tambah Barang Pertama
                    </a>
                </div>
            </div>
        </td>
    </tr>
@endforelse
