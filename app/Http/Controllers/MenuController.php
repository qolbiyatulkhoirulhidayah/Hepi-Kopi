<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Category;

class MenuController extends Controller
{
    public function index()
    {
        $produk = Menu::with('category')->get();
        $categories = Category::all(); // ambil semua kategori untuk filter
        return view('kelola-menu', compact('produk', 'categories'));
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        $categories = Category::all(); // ambil semua kategori
        return view('edit-menu', compact('menu', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'boolean',
        ]);
        $menu->update($request->only(['nama', 'harga', 'stok', 'category_id', 'is_active']));
        if ($request->hasFile('gambar')) {
            $imageName = str_replace(' ', '_', $menu->nama) . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('images/menu'), $imageName);
        }
        return redirect()->route('kelola.menu')->with('success', 'Menu berhasil diupdate');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();
        return response()->json(['success' => true]);
    }

    // ========== METHOD AJAX UNTUK KATEGORI ==========
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'color' => 'required|string|max:7'
        ]);

        $category = Category::create([
            'name' => $request->name,
            'color' => $request->color
        ]);

        return response()->json([
            'id' => $category->id,
            'name' => $category->name,
            'color' => $category->color
        ]);
    }

    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'color' => 'required|string|max:7'
        ]);

        $category->update([
            'name' => $request->name,
            'color' => $request->color
        ]);

        return response()->json(['success' => true]);
    }

    public function destroyCategory($id)
    {
        $category = Category::findOrFail($id);

        if ($category->menus()->count() > 0) {
            return response()->json(['error' => 'Kategori sedang digunakan oleh menu, tidak bisa dihapus.'], 422);
        }

        $category->delete();
        return response()->json(['success' => true]);
    }


    public function create()
    {
        $categories = Category::all();
        return view('create-menu', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'boolean',
            'gambar' => 'nullable|image|mimes:png,jpg,jpeg|max:2048'
        ]);

        $menu = Menu::create($request->only(['nama', 'harga', 'stok', 'category_id', 'is_active']));

        if ($request->hasFile('gambar')) {
            $imageName = str_replace(' ', '_', $menu->nama) . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('images/menu'), $imageName);
        }

        return redirect()->route('kelola.menu')->with('success', 'Menu berhasil ditambahkan');
    }
}
