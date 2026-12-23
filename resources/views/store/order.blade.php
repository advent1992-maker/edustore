@extends('layouts.app')

@section('title', 'Pesanan ' . $order->invoice_code . ' — HAA Edu')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-6 border-b border-slate-100">
            <div>
                <span class="text-xs text-slate-400 block">Kode Invoice</span>
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900">{{ $order->invoice_code }}</h1>
            </div>

            @if($order->status === 'paid')
                <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1.5 rounded-full">
                    LUNAS / AKTIF
                </span>
            @else
                <span class="bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1.5 rounded-full">
                    MENUNGGU PEMBAYARAN
                </span>
            @endif
        </div>

        <!-- Detail Pembeli & Produk -->
        <div class="py-6 border-b border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-slate-400">Pembeli</p>
                <p class="font-semibold text-slate-800">{{ $order->buyer_name }}</p>
                <p class="text-slate-500">{{ $order->buyer_email }} &bull; {{ $order->buyer_whatsapp }}</p>
            </div>
            <div class="sm:text-right">
                <p class="text-slate-400">Produk</p>
                <p class="font-semibold text-slate-800">{{ $order->product->title }}</p>
                <p class="font-extrabold text-blue-800 text-base">Rp{{ number_format($order->amount, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Area Aksi Berdasarkan Status Pembayaran -->
        <div class="pt-6">
            @if($order->status === 'pending')
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 text-center">
                    <p class="text-sm text-amber-900 font-medium mb-4">
                        Silakan selesaikan pembayaran sebesar <strong>Rp{{ number_format($order->amount, 0, ',', '.') }}</strong> untuk membuka akses file/materi.
                    </p>

                    @if(!empty($snapToken))
                        <button type="button" id="pay-button"
                                class="inline-block bg-blue-700 hover:bg-blue-800 text-white font-bold px-6 py-3 rounded-xl text-sm cursor-pointer">
                            Bayar Sekarang
                        </button>
                    @endif

                    @if(app()->environment('local'))
                        <form action="{{ route('order.simulate', ['invoice' => $order->invoice_code, 'token' => $order->access_token]) }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2.5 rounded-lg text-xs">
                                [Mode Lokal] Simulasi Bayar Lunas
                            </button>
                        </form>
                    @endif
                </div>
            @elseif($order->status === 'paid')
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 text-xs text-blue-900">
                    <strong>Simpan halaman ini (Bookmark)</strong> atau catat kode invoice <strong>{{ $order->invoice_code }}</strong> agar Anda bisa mengunduh ulang materi kapan saja lewat menu <em>Cek Pesanan</em>.
                </div>

                @if($order->product->type === 'digital_file')
                    <div class="text-center py-4">
                        <a href="{{ route('order.download', ['invoice' => $order->invoice_code, 'token' => $order->access_token]) }}"
                           class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-8 py-4 rounded-xl shadow-sm transition">
                            Unduh File Perangkat / Materi
                        </a>
                    </div>
                @else
                    <!-- Kredensial Akses Ruang Belajar Berbatas Waktu -->
                    <div class="bg-slate-900 text-white rounded-2xl p-6 mb-4">
                        <span class="text-xs uppercase tracking-wider text-amber-400 font-bold">Kredensial Ruang Belajar Anda</span>
                        <h2 class="text-lg font-extrabold mt-1 mb-4">Gunakan akun di bawah ini untuk mengakses Video & Web Tryout</h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-800 rounded-xl p-4 text-sm mb-5">
                            <div>
                                <span class="text-xs text-slate-400 block">Kode Invoice (ID Login)</span>
                                <span class="font-mono font-bold text-base select-all">{{ $order->invoice_code }}</span>
                            </div>
                            <div>
                                <span class="text-xs text-slate-400 block">Password Akses</span>
                                <span class="font-mono font-bold text-base text-amber-300 select-all">{{ $order->course_password }}</span>
                            </div>
                            <div class="sm:col-span-2 pt-2 border-t border-slate-700">
                                <span class="text-xs text-slate-400">Masa Aktif: </span>
                                <span class="text-xs font-semibold text-emerald-400">
                                    {{ $order->access_expires_at ? 'Berlaku sampai ' . $order->access_expires_at->format('d M Y, H:i') . ' WIB' : 'Akses Selamanya' }}
                                </span>
                            </div>
                        </div>

                        <a href="{{ route('course.login', ['invoice' => $order->invoice_code]) }}"
                           class="inline-block w-full sm:w-auto text-center bg-blue-600 hover:bg-blue-500 text-white font-bold px-6 py-3 rounded-xl transition">
                            Masuk ke Ruang Belajar Sekarang &rarr;
                        </a>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@if($order->status === 'pending' && !empty($snapToken))
    @php
        $snapJsUrl = config('midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    @endphp
    <script src="{{ $snapJsUrl }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        document.getElementById('pay-button').addEventListener('click', function () {
            window.snap.pay('{{ $snapToken }}', {
                onSuccess: function () {
                    window.location.reload();
                },
                onPending: function () {
                    window.location.reload();
                },
                onError: function () {
                    alert('Pembayaran gagal atau dibatalkan. Silakan coba lagi.');
                }
            });
        });
    </script>
@endif
@endsection
