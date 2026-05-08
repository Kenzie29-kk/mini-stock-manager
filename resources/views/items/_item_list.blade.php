{{-- resources/views/items/_item_list.blade.php --}}
@forelse ($items as $item)
    <tr class="hover:bg-secondary/50 transition-colors">
        {{-- Kode --}}
        <td class="px-5 py-3.5 font-mono text-xs text-muted-foreground">
            {{ $item->kode_barang }}
        </td>

        {{-- Nama --}}
        <td class="px-5 py-3.5 font-medium text-foreground">
            {{ $item->nama_barang }}
        </td>

        {{-- Stok + badge warna --}}
        <td class="px-5 py-3.5">
            @if ($item->stock_barang == 0)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium bg-destructive/10 text-destructive">
                    <span class="w-1.5 h-1.5 rounded-full bg-destructive"></span>
                    Habis
                </span>
            @elseif ($item->stock_barang <= 5)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium bg-yellow-500/10 text-yellow-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-400"></span>
                    {{ $item->stock_barang }}
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium bg-accent/10 text-accent">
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
        <td class="px-5 py-3.5">
            <div class="flex items-center gap-2">
                <a href="{{ route('items.edit', $item->id) }}"
                   class="text-xs font-medium px-3 py-1.5 rounded-lg bg-secondary text-foreground hover:bg-secondary/80 transition-colors">
                    Edit
                </a>

                <form action="{{ route('items.destroy', $item->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin mau hapus \'{{ addslashes($item->nama_barang) }}\'?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="text-xs font-medium px-3 py-1.5 rounded-lg bg-destructive/10 text-destructive hover:bg-destructive/20 transition-colors">
                        Hapus
                    </button>
                </form>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="5" class="px-5 py-16 text-center">
            <div class="flex flex-col items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-secondary flex items-center justify-center">
                    <svg class="w-6 h-6 text-muted-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-foreground mb-1">Tidak ada data</p>
                    <p class="text-xs text-muted-foreground">Belum ada barang yang ditambahkan</p>
                </div>
            </div>
        </td>
    </tr>
@endforelse
