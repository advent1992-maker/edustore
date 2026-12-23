<?php

namespace App\Http\Controllers;

use App\Models\CourseLesson;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CoursePortalController extends Controller
{
    public function showLogin()
    {
        if (session()->has('course_order_id')) {
            return redirect()->route('course.classroom');
        }

        return view('course.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'invoice_code'    => 'required|string',
            'course_password' => 'required|string',
        ]);

        $order = Order::where('invoice_code', trim(strtoupper($validated['invoice_code'])))
            ->where('course_password', trim($validated['course_password']))
            ->where('status', 'paid')
            ->with('product')
            ->first();

        if (!$order || !$order->product || $order->product->type !== 'course') {
            return back()->with('error', 'Kode Invoice atau Password Ruang Belajar tidak sesuai.');
        }

        if (!$order->isCourseActive()) {
            return back()->with('error', 'Masa aktif akses kursus Anda telah berakhir pada ' . $order->access_expires_at->format('d M Y H:i') . '.');
        }

        session(['course_order_id' => $order->id]);

        return redirect()->route('course.classroom');
    }

    public function classroom(Request $request)
    {
        $order = $this->getActiveOrder();

        if (!$order) {
            return redirect()->route('course.login')
                ->with('error', 'Sesi berakhir atau masa aktif kursus Anda sudah habis. Silakan login kembali.');
        }

        $lessons = $order->product->lessons;
        $activeLesson = null;

        if ($lessons->count() > 0) {
            $activeLesson = $request->filled('bab')
                ? $lessons->firstWhere('id', (int) $request->bab) ?? $lessons->first()
                : $lessons->first();
        }

        return view('course.classroom', compact('order', 'lessons', 'activeLesson'));
    }

    // Menyajikan file HTML Web Tryout secara aman hanya untuk peserta aktif
    public function showTryout(CourseLesson $lesson)
    {
        $order = $this->getActiveOrder();

        if (!$order || $lesson->product_id !== $order->product_id) {
            abort(403, 'Akses ditolak atau masa aktif kursus telah berakhir.');
        }

        if (!$lesson->tryout_file || !Storage::disk('local')->exists($lesson->tryout_file)) {
            abort(404, 'File web tryout belum tersedia.');
        }

        $htmlContent = Storage::disk('local')->get($lesson->tryout_file);

        return response($htmlContent, 200)->header('Content-Type', 'text/html; charset=UTF-8');
    }

    public function logout()
    {
        session()->forget('course_order_id');
        return redirect()->route('course.login')->with('success', 'Anda telah keluar dari Ruang Belajar.');
    }

    private function getActiveOrder(): ?Order
    {
        $orderId = session('course_order_id');
        if (!$orderId) {
            return null;
        }

        $order = Order::with('product.lessons')->find($orderId);

        if (!$order || !$order->isCourseActive()) {
            session()->forget('course_order_id');
            return null;
        }

        return $order;
    }
}
