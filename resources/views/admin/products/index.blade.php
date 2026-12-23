@extends('layouts.app')

@section('title', 'Kelola Produk — Admin HAA Edu')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <!-- Navigasi Tab Admin -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-200">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-lg text-sm font-bold bg-blue-700 text-white">
                Daftar Produk
            </a>
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 rounded-lg text-sm font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                Pesanan Masuk
            </a>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.products.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold px-4 py-2 rounded-lg">
                + Tambah Produk
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-sm text-red-600 hover:underline px-2">Keluar</button>
            </form>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                <tr>
                    <th class="px-4 py-3">Produk</th>
                    <th class="px-4 py-3">Tipe</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Terjual</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($products as $product)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-slate-900">
                            {{ $product->title }}
                            @if($product->category)
                                <span class="block text-xs font-normal text-slate-400">{{ $product->category }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-medium px-2 py-1 rounded bg-slate-100 text-slate-700">
                                {{ $product->type === 'course' ? 'Kursus' : 'File Digital' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-semibold">Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            @if($product->is_active)
                                <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2 py-1 rounded">Aktif</span>
                            @else
                                <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2 py-1 rounded">Draft</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $product->orders_count }}x</td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-700 hover:underline font-medium">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-400">
                            Belum ada produk. Klik tombol <strong>+ Tambah Produk</strong> untuk mulai mengunggah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
