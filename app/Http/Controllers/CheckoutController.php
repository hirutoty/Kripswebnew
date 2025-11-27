<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $locations = config('locations.provinces');
        $cart = session()->get('cart', []);

        // Handle single product checkout
        if ($request->has('product_id') && $request->has('quantity')) {
            $product = Product::findOrFail($request->product_id);
            $quantity = $request->quantity;
            $totalPrice = $product->price * $quantity;

            $cartItems = [
                $product->id => [
                    'name' => $product->name,
                    'quantity' => $quantity,
                    'price' => $product->price,
                    'image' => $product->image,
                ]
            ];

            return view('checkout.index', [
                'cartItems' => $cartItems,
                'totalPrice' => $totalPrice,
                'user' => $user,
                'locations' => $locations,
            ]);
        }

        // Handle cart checkout
        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Keranjang Anda kosong.');
        }

        $cartItems = [];
        $totalPrice = 0;
        foreach ($cart as $id => $details) {
            $product = Product::find($id);
            if ($product) {
                $cartItems[$id] = $details;
                $cartItems[$id]['image'] = $product->image;
                $totalPrice += $details['price'] * $details['quantity'];
            }
        }

        return view('checkout.index', [
            'cartItems' => $cartItems,
            'totalPrice' => $totalPrice,
            'user' => $user,
            'locations' => $locations,
        ]);
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'province' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'subdistrict' => 'required|string|max:255',
            'village' => 'required|string|max:255',
            'customer_address' => 'required|string|max:500',
            'shipping_option' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return response()->json(['success' => false, 'message' => 'Keranjang Anda kosong.'], 400);
        }

        $totalPrice = 0;
        foreach ($cart as $id => $details) {
            $totalPrice += $details['price'] * $details['quantity'];
        }

        // Re-calculate shipping cost on the backend for security
        $shippingCost = 0;
        try {
            $shippingData = config('locations.provinces')[$request->province]['cities'][$request->city]['subdistricts'][$request->subdistrict]['villages'][$request->village]['shipping_costs'][$request->shipping_option];
            $shippingCost = $shippingData['price'];
        } catch (\Exception $e) {
            // Handle cases where location data might be invalid or manipulated
            return response()->json(['success' => false, 'message' => 'Opsi pengiriman tidak valid.'], 400);
        }

        $grandTotal = $totalPrice + $shippingCost;

        $shipping_address = $request->customer_address . ", " . $request->village . ", " . $request->subdistrict . ", " . $request->city . ", " . $request->province;

        DB::beginTransaction();

        try {
            $order = Order::create([
                'user_id' => Auth::id(),
                'total_amount' => $grandTotal,
                'shipping_address' => $shipping_address,
                'shipping_method' => $request->shipping_option,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'cod' ? 'unpaid' : 'pending',
                'status' => 'pending',
            ]);

            foreach ($cart as $id => $details) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price'],
                ]);
            }

            DB::commit();

            session()->forget('cart');

            add_notification('Pesanan berhasil dibuat dan pembayaran telah dikonfirmasi!', 'success');

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully!',
                'redirect_url' => route('profile.edit')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order placement failed: ' . $e->getMessage());

            return response()->json(['success' => false, 'message' => 'Gagal membuat pesanan. Silakan coba lagi.'], 500);
        }
    }
}