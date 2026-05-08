{{-- resources/views/items/_item_list.blade.php --}}
@forelse ($items as $item)
    <tr class="hover:bg-slate-50/70 transition-colors">
        {{-- Kode --}}
        <td class="px-5 py-3.5 font-mono text-xs text-slate-400">
            {{ $item->kode_barang }}
        </td>

        {{-- Nama --}}
        <td class="px-5 py-3.5 font-medium text-slate-700">
            {{ $item->nama_barang }}
        </td>

        {{-- Stok + badge warna --}}
        <td class="px-5 py-3.5">
            @if ($item->stock_barang == 0)
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700 font-mono">
                    ● Habis
                </span>
            @elseif ($item->stock_barang <= 5)
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 font-mono">
                    ● {{ $item->stock_barang }}
                </span>
            @else
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 font-mono">
                    ● {{ $item->stock_barang }}
                </span>
            @endif
        </td>

        {{-- Harga --}}
        <td class="px-5 py-3.5 font-mono text-xs text-slate-600">
            Rp {{ number_format($item->harga_barang, 0, ',', '.') }}
        </td>

        {{-- Aksi --}}
        <td class="px-5 py-3.5">
            <div class="flex items-center gap-2">
                <a href="{{ route('items.edit', $item->id) }}"
                   class="text-xs font-medium px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 transition-colors">
                    Edit
                </a>

                <form action="{{ route('items.destroy', $item->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin mau hapus \'{{ addslashes($item->nama_barang) }}\'?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="text-xs font-medium px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition-colors">
                        Hapus
                    </button>
                </form>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="5" class="px-5 py-16 text-center">
            <div class="flex flex-col items-center gap-2">
                <svg class="w-10 h-10 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                    <path stroke-linecap="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4"/>
                </svg>
                <p class="text-sm text-slate-400">Data tidak ditemukan.</p>
            </div>
        </td>
    </tr>
@endforelse