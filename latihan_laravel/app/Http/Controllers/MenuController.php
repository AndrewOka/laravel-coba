<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // 1. TAMPILKAN SEMUA DATA (Read)
    public function index()
    {
        $menus = Menu::all();
        return view('menu.index', compact('menus'));
    }

    // 2. TAMPILKAN FORM TAMBAH (Create)
    public function create()
    {
        return view('menu.create');
    }

    // 3. PROSES SIMPAN DATA (Create)
    public function store(Request $request)
    {
        $request->validate([
            'nama menu' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric',
        ]);

        Menu::create($request->all());
        return redirect()->route('menu.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    // 4. TAMPILKAN FORM EDIT (Update)
    public function edit(Menu $menu)
    {
        return view('menu.edit', compact('menu'));
    }

    // 5. PROSES UBAH DATA (Update)
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'nama_menu' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric',
        ]);

        $menu->update($request->all());
        return redirect()->route('menu.index')->with('success', 'Menu berhasil diubah!');
    }

    // 6. PROSES HAPUS DATA (Delete)
    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus!');
    }
}