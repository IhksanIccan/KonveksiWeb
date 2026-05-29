<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // 1. Menampilkan Halaman Daftar Produk
    public function index()
    {
        $products = Product::latest()->get(); 
        
        // MENGARAH KE FOLDER: resources/views/admin/produk/index.blade.php
        return view('admin.produk.index', compact('products'));
    }

    // 2. Menampilkan Form Tambah Produk
    public function create()
    {
        // MENGARAH KE FOLDER: resources/views/admin/produk/create.blade.php
        return view('admin.produk.create');
    }

    // 3. Menyimpan Data Produk Baru ke Database
    public function store(Request $request)
    {
        // Menambahkan validasi 'status'
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required',
            'price' => 'required|numeric',
            'status' => 'required|in:Tersedia,Kosong', // Validasi status
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('image_url');
        
        // Baris $data['min_order'] = 1; sudah DIHAPUS

        if ($request->hasFile('image_url')) {
            $image = $request->file('image_url');
            $imageName = time() . '_' . uniqid() . '.' . $image->extension();
            $image->storeAs('products', $imageName, 'public');
            $data['image_url'] = $imageName;
        }

        Product::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    // ====================================================
    // FUNGSI BARU: Menampilkan Detail (Deskripsi) Produk
    // ====================================================
    public function show($id)
    {
        $product = Product::findOrFail($id);
        
        // MENGARAH KE FOLDER: resources/views/admin/produk/show.blade.php
        return view('admin.produk.show', compact('product'));
    }

    // 4. Menampilkan Form Edit Produk
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        
        // MENGARAH KE FOLDER: resources/views/admin/produk/edit.blade.php
        return view('admin.produk.edit', compact('product'));
    }

    // 5. Menyimpan Perubahan Data Produk
    public function update(Request $request, $id)
    {
        // Menambahkan validasi 'status'
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required',
            'price' => 'required|numeric',
            'status' => 'required|in:Tersedia,Kosong', // Validasi status
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $product = Product::findOrFail($id);
        $data = $request->except('image_url');
        
        // Baris $data['min_order'] = 1; sudah DIHAPUS

        if ($request->hasFile('image_url')) {
            if ($product->image_url && Storage::disk('public')->exists('products/' . $product->image_url)) {
                Storage::disk('public')->delete('products/' . $product->image_url);
            }

            $image = $request->file('image_url');
            $imageName = time() . '_' . uniqid() . '.' . $image->extension();
            $image->storeAs('products', $imageName, 'public');
            $data['image_url'] = $imageName;
        }

        $product->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Data produk berhasil diperbarui!');
    }

    // 6. Menghapus Produk
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        if ($product->image_url && Storage::disk('public')->exists('products/' . $product->image_url)) {
            Storage::disk('public')->delete('products/' . $product->image_url);
        }

        $product->delete();
        
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus!');
    }
}