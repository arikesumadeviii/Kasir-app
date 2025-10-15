<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');
        $products = Product::when($q, function($query) use ($q){
                $query->where('name','like',"%$q%")
                      ->orWhere('sku','like',"%$q%")
                      ->orWhere('category','like',"%$q%");
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('products.index', compact('products','q'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sku' => ['required','string','max:50','unique:products,sku'],
            'name' => ['required','string','max:200'],
            'category' => ['nullable','string','max:100'],
            'price' => ['required','integer','min:0'],
            'stock' => ['required','integer','min:0'],
            'image' => ['nullable','image','max:2048'],
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products','public');
        }

        Product::create([
            'sku'=>$data['sku'],
            'name'=>$data['name'],
            'category'=>$data['category'] ?? null,
            'price'=>$data['price'],
            'stock'=>$data['stock'],
            'image_path'=>$path,
        ]);

        return redirect()->route('products.index')->with('ok','Produk ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'sku' => ['required','string','max:50', Rule::unique('products','sku')->ignore($product->id)],
            'name' => ['required','string','max:200'],
            'category' => ['nullable','string','max:100'],
            'price' => ['required','integer','min:0'],
            'stock' => ['required','integer','min:0'],
            'image' => ['nullable','image','max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $product->image_path = $request->file('image')->store('products','public');
        }

        $product->fill([
            'sku'=>$data['sku'],
            'name'=>$data['name'],
            'category'=>$data['category'] ?? null,
            'price'=>$data['price'],
            'stock'=>$data['stock'],
        ])->save();

        return redirect()->route('products.index')->with('ok','Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        $product->delete();
        return back()->with('ok','Produk dihapus.');
    }
}
