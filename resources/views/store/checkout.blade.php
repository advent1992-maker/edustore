@extends('layouts.app')

@section('title', 'Checkout — ' . $product->title)

@section('content')
<div class="max-w-xl mx-auto px-4 py-10">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8">
        <h1 class="text-xl font-extrabold text-slate-900 mb-1">Formulir Pemesanan</h1>
        <p class="text-sm text-slate-500 mb-6">Isi data di bawah ini untuk menerima tautan akses produk Anda.</p>

        <!-- Ringkasan Produk -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 mb-6 flex items-center justify-between gap-4">
            <div>
                <span class="text-xs text-blue-700 font-semibold">{{ $product->type === 'course' ? 'Kursus Online' : 'File Digital' }}</span>
                <h2 class="font-bold text-slate-900 text-sm sm:text-base">{{ $product->title }}</h2>
            </div>
            <div class="font-extrabold text-slate-900 whitespace-nowrap">
                Rp{{ number_format($product->price, 0, ',', '.') }}
            </div>
        </div>

        <form action="{{ route('checkout.process', $product->slug) }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="buyer_name" value="{{ old('buyer_name') }}" required placeholder="Contoh: Budi Santoso, S.Pd."
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-600 text-sm">
                @error('buyer_name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat Email Aktif</label>
                <input type="email" name="buyer_email" value="{{ old('buyer_email') }}" required placeholder="nama@email.com"
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-600 text-sm">
                <p class="text-xs text-slate-400 mt-1">Digunakan untuk mencocokkan pesanan jika Anda mengecek ulang nanti.</p>
                @error('buyer_email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor WhatsApp</label>
                <input type="text" name="buyer_whatsapp" value="{{ old('buyer_whatsapp') }}" required placeholder="081234567890"
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-600 text-sm">
                @error('buyer_whatsapp') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3.5 rounded-xl transition mt-2">
                Lanjut ke Pembayaran
            </button>
        </form>
    </div>
</div>
@endsection
