@extends('layouts.app')

@section('title', 'Cek Pesanan — HAA Edu')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8">
        <h1 class="text-xl font-extrabold text-slate-900 mb-1">Cek Pesanan Anda</h1>
        <p class="text-sm text-slate-500 mb-6">Masukkan Kode Invoice dan Email yang digunakan saat pembelian untuk membuka kembali file atau kelas Anda.</p>

        <form action="{{ route('store.track') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kode Invoice</label>
                <input type="text" name="invoice_code" required placeholder="Contoh: INV-20261128-XXXXX"
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-600 text-sm uppercase">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat Email</label>
                <input type="email" name="buyer_email" required placeholder="nama@email.com"
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-600 text-sm">
            </div>

            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 rounded-xl transition">
                Buka Halaman Pesanan
            </button>
        </form>
    </div>
</div>
@endsection
