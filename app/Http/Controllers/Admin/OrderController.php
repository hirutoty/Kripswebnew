<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\FinancialTransaction;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user', 'items.product')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function sendToShipping(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:orders,id',
        ]);

        Order::whereIn('id', $request->order_ids)->update(['status' => 'processing']);

        return redirect()->route('admin.delivery.index')->with('success', 'Orders sent for shipping successfully.');
    }

    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:pending,paid,processing,shipped,delivered,cancelled',
            'payment_status' => 'required|string|in:pending,paid,failed',
        ]);

        $oldStatus = $order->status;

        $order->update([
            'status' => $request->status,
            'payment_status' => $request->payment_status,
        ]);

        // Create a financial transaction if the order is marked as delivered
        if ($request->status == 'delivered' && $oldStatus != 'delivered') {
            FinancialTransaction::create([
                'admin_name' => 'System (Online Order)',
                'amount_in' => $order->total_amount,
                'type' => 'online_sale',
                'transaction_date' => now(),
                'order_id' => $order->id,
            ]);
        }

        return redirect()->route('admin.orders.index')->with('success', 'Order updated successfully.');
    }
}
