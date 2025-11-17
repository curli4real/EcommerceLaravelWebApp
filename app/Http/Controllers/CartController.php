<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

use Illuminate\Http\RedirectResponse;

class CartController extends Controller
{
    /**
     * Display the cart contents.
     */
    public function index()
    {
        // The package automatically gets the cart from the session
        // $cartItems = Cart::content(); // This is a Collection
        // $cartTotal = Cart::total();
        // $cartCount = Cart::count();

        // No logic needed, just return the view.
        // We can access Cart::content() directly in Blade.
        return view('cart.index');
    }

    /**
     * Add a product to the cart.
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $qty = $request->input('quantity', 1);

        \Cart::add([
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => $qty,
            'attributes' => [
                'category_id' => $product->category_id ?? null,
            ],
        ]);

        return redirect()->back()->with('success', 'Product added to cart.');
    }

    /**
     * Alias for add() to match tutorial 'store' method name.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $product = Product::findOrFail($request->input('product_id'));
        $quantity = (int) $request->input('quantity', 1);

        if ($product->stock < $quantity) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Not enough stock available!'], 400);
            }
            return redirect()->back()->with('error', 'Not enough stock available!');
        }

        // Check if product already exists in cart
        $cartItems = \Cart::getContent();
        $existingItem = $cartItems->firstWhere('id', $product->id);
        
        if ($existingItem) {
            // Update quantity of existing item
            \Cart::update($existingItem->rowId, [
                'quantity' => $existingItem->quantity + $quantity,
            ]);
        } else {
            // Add new item to cart
            \Cart::add([
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'attributes' => [
                    'image' => 'default.jpg',
                    'category_id' => $product->category_id ?? null,
                ],
            ]);
        }

        // Return JSON for AJAX requests
        if ($request->expectsJson()) {
            $cartItems = \Cart::getContent();
            return response()->json([
                'success' => true,
                'message' => 'Product added to cart!',
                'cartCount' => $cartItems->count(),
                'cartTotal' => \Cart::getTotal()
            ]);
        }

        return redirect()->route('shop.index')->with('success', 'Product added to cart!');
    }

    /**
     * Remove an item from the cart.
     */
    public function remove(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);

        \Cart::remove($request->id);

        return redirect()->back()->with('success', 'Item removed from cart.');
    }

    /**
     * Alias for remove() to match tutorial 'destroy' method name.
     */
    public function destroy(string $rowId): RedirectResponse
    {
        // The cart package uses a rowId to identify unique cart items
        \Cart::remove($rowId);

        return redirect()->route('cart.index')->with('success', 'Product removed from cart.');
    }

    /**
     * Clear the entire cart.
     */
    public function clear(): RedirectResponse
    {
        // Destroy the entire cart
        \Cart::clear();

        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }
}
