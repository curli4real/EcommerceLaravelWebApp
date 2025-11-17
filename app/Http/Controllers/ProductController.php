<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch all products with their category (eager loading), get the latest ones first, and paginate
        $products = Product::with('category')->latest()->paginate(10);

        // Return the view and pass the $products variable to it
        return view('products.index', compact('products'));
    }

    /**
     * Public shop page showing products to customers.
     */
    public function shop(Request $request)
    {
        // We eager load 'category' to show it on the shop page
        // Get all products without pagination for responsive scrolling
        $query = Product::with('category');
        
        // Filter by category if provided
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }
        
        $products = $query->latest()->get();

        return view('shop.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validate the incoming data
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // 2MB max
        ]);

        $data = $request->except('image'); // Get all data *except* the image

        // 2. Handle File Upload
        if ($request->hasFile('image')) {
            // Store in 'public/products' folder
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path; // Add the path to our data array
        }

        // 3. Create the new product
        Product::create($data);

        // 4. Redirect back to the product list with a success message
        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        // 'Product $product' is Route-Model Binding.
        // Laravel automatically finds the Product with the ID from the URL.
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        // Route-Model Binding automatically fetches the product.
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        // 1. Validate the data
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // 2MB max
        ]);

        $data = $request->except('image'); // Get all data *except* the image

        // 2. Handle File Upload
        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            // Store the new image in 'public/products' folder
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path; // Add the path to our data array
        }

        // 3. Update the product
        $product->update($data);

        // 4. Redirect back with a success message
        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Delete the image file if it exists
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        // Delete the product from the database
        $product->delete();

        // Redirect back with a success message
        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
