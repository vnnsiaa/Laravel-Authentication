<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    // Hanya admin boleh create/edit/delete
    private function authorizeAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
    }

    // INDEX (WEB) – tampilkan daftar produk di Blade
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // CREATE FORM
    public function create()
    {
        $this->authorizeAdmin();
        return view('products.create');
    }

    // STORE
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name'  => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'sku'   => 'required|unique:products',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dibuat');
    }

    // EDIT FORM
    public function edit(Product $product)
    {
        $this->authorizeAdmin();
        return view('products.edit', compact('product'));
    }

    // UPDATE
    public function update(Request $request, Product $product)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name'  => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'sku'   => 'required|unique:products,sku,' . $product->id,
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui');
    }

    // DELETE
    public function destroy(Product $product)
    {
        $this->authorizeAdmin();

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus');
    }
}
