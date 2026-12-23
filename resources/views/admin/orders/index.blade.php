@extends('layouts.app')

@section('title', 'Pesanan Masuk — Admin HAA Edu')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-200">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-lg text-sm font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                Daftar Produk
            </a>
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 rounded-lg text-sm font-bold bg-blue-700 text-white">
                Pesanan Masuk
            </a>
        </div>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="text-sm text-red-600 hover:underline px-2">Keluar</button>
        </form>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                <tr>
                    <th class="px-4 py-3">Invoice</th>
                    <th class="px-4 py-3">Pembeli</th>
                    <th class="px-4 py-3">Produk</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($orders as $order)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-bold text-slate-800">
                            {{ $order->invoice_code }}
                            <span class="block font-sans font-normal text-slate-400">{{ $order->created_at->format('d M Y H:i') }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="font-semibold text-slate-900 block">{{ $order->buyer_name }}</span>
                            <span class="text-xs text-slate-500">{{ $order->buyer_email }} &bull; {{ $order->buyer_whatsapp }}</span>
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ $order->product->title ?? '-' }}</td>
                        <td class="px-4 py-3 font-semibold">Rp{{ number_format($order->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            @if($order->status === 'paid')
                                <span class="text-xs font-bold bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full">LUNAS</span>
                            @else
                                <span class="text-xs font-bold bg-amber-100 text-amber-800 px-2.5 py-1 rounded-full">PENDING</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('order.show', ['invoice' => $order->invoice_code, 'token' => $order->access_token]) }}" target="_blank" class="text-xs text-blue-700 hover:underline">
                                Link Akses
                            </a>
                            @if($order->status !== 'paid')
                                <form action="{{ route('admin.orders.markPaid', $order) }}" method="POST" class="inline" onsubmit="return confirm('Tandai pesanan ini sudah dibayar?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">
                                        Tandai Lunas
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada transaksi masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
