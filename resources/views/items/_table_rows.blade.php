{{-- resources/views/items/_table_rows.blade.php --}}
@forelse ($items as $item)
    <tr class="hover:bg-slate-50/70 transition-colors">
        <td class="px-5 py-3.5 font-mono text-xs text-slate-400">
            {{ $item->kode_barang }}
        </td>
        <td class="px-5 py-3.5 font-medium text-slate-700">
            {{ $item->nama_barang }}
        </td>
        <td class="px-5 py-3.5">
            @if ($item->stock_barang == 0)
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700 font-mono">● Habis</span>
            @elseif ($item->stock_barang <= 5)
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 font-mono">● {{ $item->stock_barang }}</span>
            @else
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 font-mono">● {{ $item->stock_barang }}</span>
            @endif
        </td>
        <td class="px-5 py-3.5 font-mono text-xs text-slate-600">
            Rp {{ number_format($item->harga_barang, 0, ',', '.') }}
        </td>
        <td class="px-5 py-3.5">
            <div class="flex items-center gap-2">
                <a href="{{ route('items.edit', $item->id) }}" class="text-xs font-medium px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 transition-colors">Edit</a>
                <form action="{{ route('items.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs font-medium px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition-colors">Hapus</button>
                </form>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="5" class="px-5 py-16 text-center text-slate-400">Data tidak ditemukan.</td>
    </tr>
@endforelse