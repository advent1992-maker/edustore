<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function form($slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();
        return view('store.checkout', compact('product'));
    }

    public function process(Request $request, $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $validated = $request->validate([
            'buyer_name'     => 'required|string|max:120',
            'buyer_email'    => 'required|email|max:120',
            'buyer_whatsapp' => 'required|string|max:25',
        ]);

        $order = Order::create([
            'invoice_code'   => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'access_token'   => Str::random(48),
            'buyer_name'     => $validated['buyer_name'],
            'buyer_email'    => $validated['buyer_email'],
            'buyer_whatsapp' => $validated['buyer_whatsapp'],
            'product_id'     => $product->id,
            'amount'         => $product->price,
            'status'         => 'pending',
        ]);

        return redirect()->route('order.show', [
            'invoice' => $order->invoice_code,
            'token'   => $order->access_token,
        ]);
    }

    public function showOrder(Request $request, $invoice)
    {
        $token = $request->query('token');

        $order = Order::where('invoice_code', $invoice)
            ->where('access_token', $token)
            ->with('product.lessons')
            ->firstOrFail();

        return view('store.order', compact('order'));
    }

    // Simulasi bayar lunas untuk testing lokal (nanti diganti webhook Tripay/Midtrans)
    public function simulatePay(Request $request, $invoice)
    {
        abort_unless(app()->environment('local'), 403);

        $order = Order::where('invoice_code', $invoice)
            ->where('access_token', $request->query('token'))
            ->firstOrFail();

       $order->update([
            'status'         => 'paid',
            'payment_method' => 'Simulasi QRIS',
            'paid_at'        => now(),
        ]);

        $order->activateCourseAccess();

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi! Akses materi Anda sudah terbuka.');
    }

    // Unduh file privat hanya jika status 'paid' dan token cocok
    public function downloadFile(Request $request, $invoice)
    {
        $order = Order::where('invoice_code', $invoice)
            ->where('access_token', $request->query('token'))
            ->where('status', 'paid')
            ->with('product')
            ->firstOrFail();

        $filePath = $order->product->file_path;

        if (!$filePath || !Storage::disk('local')->exists($filePath)) {
            abort(404, 'File produk tidak ditemukan di server.');
        }

        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $downloadName = Str::slug($order->product->title) . '.' . $extension;

        return Storage::disk('local')->download($filePath, $downloadName);
    }
}
