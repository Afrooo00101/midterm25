<?php
// app/Http/Controllers/Web/ProductController.php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function list()
    {
        $products = Product::all();
        return view('products.list', compact('products'));
    }

    public function edit($id = null)
    {
        if(!Auth::user() || !Auth::user()->hasPermissionTo('edit products')) {
            abort(403, 'Unauthorized access.');
        }
        
        if($id) {
            $product = Product::findOrFail($id);
            return view('products.edit', compact('product'));
        }
        
        return view('products.edit', ['product' => null]);
    }

    public function save(Request $request, $id = null)
    {
        if(!Auth::user() || !Auth::user()->hasPermissionTo('edit products')) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'quantity' => 'required|integer|min:0',
        ]);

        if($id) {
            $product = Product::findOrFail($id);
            $product->update($validated);
        } else {
            $product = Product::create($validated);
        }

        return redirect()->route('products_list')->with('success', 'Product saved successfully!');
    }

    public function delete($id)
    {
        if(!Auth::user() || !Auth::user()->hasPermissionTo('edit products')) {
            abort(403, 'Unauthorized access.');
        }

        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products_list')->with('success', 'Product deleted successfully!');
    }
}