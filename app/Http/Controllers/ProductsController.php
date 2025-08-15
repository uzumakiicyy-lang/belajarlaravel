<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use Illuminate\support\facades\storage;
use Illuminate\support\str;
use App\Models\Suppliers;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Products::with('suppliers')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Suppliers::orderBy('name', 'asc')->get();
        return view('products.create', compact('suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|min:3|max:64',
            'images'      => 'mimes:jpg,jpeg,png|max:2048',
            'stock'       => 'required|numeric|min:0|max:1000',
            'unit'        => 'required|max:4',
            'price'       => 'required',
            'discount'    => 'required',
            'description' => 'required',
        ]);
        $images = $request->file('images');
        $directory = 'images/';
        $filename = Str::random(10) . '.'. $images->getClientOriginalExtension();
        Storage::putFileAs($directory, $images, $filename);

        $products = products::create([
            'supplier_id' => $request->supplier_id,
            'name' => $request->name,
            'images' =>$filename,
            'stock' => $request->stock,
            'unit' => $request->unit,
            'price' => $request->price,
            'discount' => $request->discount,
            'description' => $request->description,
        ]);

        Products::create($request->all());

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $products = Products::findOrFail($id);
        return view('products.show', compact('products'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $products  = Products::findOrFail($id);
        $suppliers = Suppliers::all();

        return view('products.edit', compact('products', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'        => 'required|min:3|max:64',
            'images'      => 'required',
            'stock'       => 'required',
            'unit'        => 'required',
            'price'       => 'required',
            'discount'    => 'required',
            'description' => 'required',
        ], [
            'name.required'        => 'Nama produk harus diisi',
            'images.required'      => 'Gambar harus diisi',
            'stock.required'       => 'Stok harus diisi',
            'unit.required'        => 'Satuan harus diisi',
            'price.required'       => 'Harga harus diisi',
            'discount.required'    => 'Diskon harus diisi',
            'description.required' => 'Deskripsi harus diisi',
        ]);

        $products = Products::findOrFail($id);
        $filename = $product->images;
        if ($request = $request->hasFile('images')){
            $images = $request->File('images');
            $filname = Str::random(10) .'.'. $images->getClientOriginalExtension();
        Storage::putFileAs($directory, $images, $filename);
        };
        $products = update([
            'supplier_id' => $request->supplier_id,
            'name' => $request->name,
            'images' =>$filename,
            'stock' => $request->stock,
            'unit' => $request->unit,
            'price' => $request->price,
            'discount' => $request->discount,
            'description' => $request->description,
        ]);
        $products->update($request->only([
            'name', 'images', 'stock', 'unit', 'price', 'discount', 'description', 'category_id'
        ]));

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $products = Products::findOrFail($id);
        $products->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}