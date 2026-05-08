<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    
    public function index(Request $request)
{
    $query = Item::query();

    if ($request->has('search') && $request->search != '') {
        $query->where('nama_barang', 'like', '%' . $request->search . '%');
    }

    $items = $query->latest()->get();

    // Jika request datang dari AJAX, kembalikan partial view (hanya baris tabel)
    // Di dalam ItemController.php baris 23
if ($request->ajax()) {
    // Pastikan path dan nama filenya benar: items/_item_list.blade.php
    return view('items._item_list', compact('items'))->render();
}

    return view('items.index', compact('items'));
}

    
    public function create()
    {
        return view('items.create');
    }

    
    public function store(Request $request)
{
    $request->validate([
        'nama_barang' => 'required',
        'kode_barang' => 'required|unique:items',
        'stock_barang' => 'required|numeric', // pakai k
        'harga_barang' => 'required|numeric'
    ]);

    Item::create($request->all());
    return redirect()->route('items.index');
}

    
    

    
   public function edit(Item $item)
{
    // Pastikan path ini sesuai dengan lokasi file yang baru kamu buat
    return view('items.edit', compact('item'));
}

    
    public function update(Request $request, Item $item)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kode_barang' => 'required|unique:items,kode_barang,'.$item->id,
            'stock_barang' => 'required|numeric',
            'harga_barang' => 'required|numeric'
        ]);

        $item->update($request->all());
        return redirect()->route('items.index')->with('success', 'Item berhasil diperbarui.');
    }

    
    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Item berhasil dihapus.');
    }
}
