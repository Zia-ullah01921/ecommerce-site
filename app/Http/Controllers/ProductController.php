<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{

    public function product()
    {
        // categories ko DB se lao aur view ko bhejo
        $categories = Category::orderBy('name')->get(['id', 'name']);

        // yahan sirf product.blade.php ko return karna hai
        return view('product', compact('categories'));
    }
    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'required|string',
            'quantity'    => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'      => 'required|boolean',
        ]);

        $product = new Product();
        $product->name = $request->name;
        $product->price = $request->price;
        $product->description = $request->description;
        $product->quantity = $request->quantity;
        $product->category_id = $request->category_id;
        $product->status = $request->status;

        if ($request->hasFile('image')) {
            // Save inside storage/app/public/products
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image = $imagePath; // e.g. "products/abc.jpg"
        }

        $product->save();

        return redirect()->back()->with('success', 'Product added successfully!');
    }


    // yaha se age produtcs ko database se fetch kervaya edit or delete ker ha jani ok 
    public function allProducts()
    {
        $products = Product::all();
        return view('product_list', compact('products'));
    }

    public function deleteProduct($id)
    {
        $product = Product::find($id);
        $product->delete();
        return redirect()->back()->with('danger', 'data deleted successfully');
    }
    // ya ju form ke ander categories ga rahe he un ko be fetch kervana  ha 
    public function create()
    {
        $categories = Category::all(); // sari categories fetch kar lo
        return view('product', compact('categories'));
    }
    public function editProduct($id)
    {
        $product = Product::find($id);
        $categories = Category::all();
        return view('product_edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, $id)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'required|string',
            'quantity'    => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'      => 'required|boolean',
        ]);

        $product = Product::find($id);
        $product->name = $request->name;
        $product->price = $request->price;
        $product->description = $request->description;
        $product->quantity = $request->quantity;
        $product->category_id = $request->category_id;
        $product->status = $request->status;

        if ($request->hasFile('image')) {
            // Save inside storage/app/public/products
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image = $imagePath; // e.g. "products/abc.jpg"
        }

        $product->save();

        return redirect()->route('products.all')->with('success', 'Product updated successfully!');
    }


    // ya search ke leye ha code ok jani
    public function search(Request $request)
    {
        $query = $request->input('q');

        // Database se products filter karo
        $products = Product::where('name', 'LIKE', "%{$query}%")->orWhere('description', 'LIKE', "%{$query}%")->get();

        return view('search', compact('products', 'query'));
    }

    // ya jab card per click hu ga tab ya ak new age pe product show hu ge 
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('show', compact('product'));
    }

    // ya contact page ko load kerne ke leye 

    public function contact(){
        return view('contact');
        
    }
}
