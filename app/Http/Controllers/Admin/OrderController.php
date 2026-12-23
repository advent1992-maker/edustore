<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('product')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function markPaid(Order $order)
    {
        $order->update([
            'status'         => 'paid',
            'payment_method' => 'Konfirmasi Manual Admin',
            'paid_at'        => now(),
        ]);

        $order->activateCourseAccess();

        return back()->with('success', 'Pesanan ' . $order->invoice_code . ' ditandai LUNAS.');
    }
}
