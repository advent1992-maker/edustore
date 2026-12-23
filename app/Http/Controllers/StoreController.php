<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true)->latest();

        if ($request->filled('kategori')) {
            $query->where('category', $request->kategori);
        }

        if ($request->filled('cari')) {
            $query->where('title', 'like', '%' . $request->cari . '%');
        }

        $products = $query->get();
        $categories = Product::where('is_active', true)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('store.index', compact('products', 'categories'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with('lessons')
            ->firstOrFail();

        return view('store.show', compact('product'));
    }

    public function trackOrder(Request $request)
    {
        $order = null;

        if ($request->filled(['invoice_code', 'buyer_email'])) {
            $order = Order::where('invoice_code', trim($request->invoice_code))
                ->where('buyer_email', trim($request->buyer_email))
                ->first();

            if ($order) {
                return redirect()->route('order.show', [
                    'invoice' => $order->invoice_code,
                    'token'   => $order->access_token,
                ]);
            }

            return back()->with('error', 'Pesanan tidak ditemukan. Pastikan kode invoice dan email sesuai.');
        }

        return view('store.track');
    }
}
