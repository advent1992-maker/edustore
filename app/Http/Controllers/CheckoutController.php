<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production', false);
        Config::$isSanitized = (bool) config('midtrans.is_sanitized', true);
        Config::$is3ds = (bool) config('midtrans.is_3ds', true);
    }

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

$snapToken = $order->snap_token;

        // Buat Snap Token HANYA jika pesanan masih pending dan belum punya token
        if ($order->status === 'pending' && empty($snapToken)) {
            $params = [
                'transaction_details' => [
                    'order_id'     => $order->invoice_code,
                    'gross_amount' => (int) $order->amount,
                ],
                'customer_details' => [
                    'first_name' => $order->buyer_name,
                    'email'      => $order->buyer_email,
                    'phone'      => $order->buyer_whatsapp,
                ],
                'item_details' => [
                    [
                        'id'       => (string) $order->product->id,
                        'price'    => (int) $order->amount,
                        'quantity' => 1,
                        'name'     => Str::limit($order->product->title, 50, ''),
                    ],
                ],
            ];

            $snapToken = Snap::getSnapToken($params);
            $order->update(['snap_token' => $snapToken]);
        }


        return view('store.order', compact('order', 'snapToken'));
    }

    // Webhook notifikasi otomatis dari Midtrans
    public function midtransNotification(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $hashed = hash(
            'sha512',
            $request->order_id . $request->status_code . $request->gross_amount . $serverKey
        );

        if ($hashed !== $request->signature_key) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $order = Order::where('invoice_code', $request->order_id)->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $transactionStatus = $request->transaction_status;
        $paymentType = $request->payment_type;

        if ($transactionStatus === 'capture' || $transactionStatus === 'settlement') {
            if ($order->status !== 'paid') {
                $order->update([
                    'status'         => 'paid',
                    'payment_method' => strtoupper(str_replace('_', ' ', $paymentType)),
                    'paid_at'        => now(),
                ]);

                $order->activateCourseAccess();
            }
        } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
            $order->update([
                'status' => 'failed',
            ]);
        }

        return response()->json(['message' => 'OK']);
    }

    // Simulasi bayar lunas untuk testing lokal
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
