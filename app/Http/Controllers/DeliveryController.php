<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function index()
    {
        $orders = \App\Models\Order::where('status', 'processing')
                                   ->orWhere('status', 'shipped')
                                   ->orWhere('status', 'delivered')
                                   ->with('user', 'items.product')
                                   ->orderByRaw("CASE WHEN status = 'delivered' THEN 1 ELSE 0 END")
                                   ->latest()
                                   ->paginate(10);

        return view('admin.delivery.index', compact('orders'));
    }

    public function edit(Order $order)
    {
        return view('admin.delivery.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:processing,shipped,delivered',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->route('admin.delivery.index')->with('success', 'Order status updated successfully.');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('admin.delivery.index')->with('success', 'Order deleted successfully.');
    }
}