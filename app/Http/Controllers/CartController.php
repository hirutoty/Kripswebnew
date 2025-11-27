<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $suggestedProducts = Product::whereNotIn('id', array_keys($cart))->inRandomOrder()->limit(4)->get();

        return view('cart.index', compact('cart', 'suggestedProducts'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $cart = session()->get('cart', []);

        if(isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $request->quantity;
        } else {
            $cart[$product->id] = [
                "name" => $product->name,
                "quantity" => $request->quantity,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);

        $message = $request->quantity . ' ' . $product->name . ' berhasil ditambahkan ke keranjang!';
        add_notification($message, 'success');

        return response()->json([
            'success' => $message,
            'cart_count' => count(session()->get('cart', [])),
            'notification_count' => count(session()->get('notifications', []))
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart');
        if(isset($cart[$request->product_id])) {
            $cart[$request->product_id]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }

        return response()->json(['success' => 'Keranjang berhasil diperbarui']);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $cart = session()->get('cart');
        if(isset($cart[$request->product_id])) {
            unset($cart[$request->product_id]);
            session()->put('cart', $cart);
        }

        return response()->json(['success' => 'Produk berhasil dihapus dari keranjang']);
    }

    public function buyNow(Request $request, $product_id)
    {
        // Find the product
        $product = Product::findOrFail($product_id);

        // Clear the cart first
        session()->forget('cart');

        // Add the selected product to the cart
        $cart[$product->id] = [
            "name" => $product->name,
            "quantity" => 1, // Default to 1
            "price" => $product->price,
            "image" => $product->image
        ];

        session()->put('cart', $cart);

        // Add a notification
        add_notification($product->name . ' siap untuk di-checkout!', 'success');

        // Redirect to the cart page
        return redirect()->route('cart.index');
    }
}
