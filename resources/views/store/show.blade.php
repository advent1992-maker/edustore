@extends('layouts.app')

@section('title', $product->title . ' — HAA Edu')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <a href="{{ route('store.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-blue-700 mb-6">
        &larr; Kembali ke Katalog
    </a>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden grid grid-cols-1 md:grid-cols-12">
        <!-- Sampul Produk -->
        <div class="md:col-span-5 bg-slate-100 flex items-center justify-center">
            @if($product->thumbnail)
                <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
            @else
                <div class="p-12 text-center text-slate-400 text-sm">Sampul Produk</div>
            @endif
        </div>

        <!-- Informasi Produk -->
        <div class="md:col-span-7 p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <span class="bg-blue-50 text-blue-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                        {{ $product->type === 'course' ? 'Kursus / Materi Belajar' : 'Perangkat & File Digital' }}
                    </span>
                    @if($product->category)
                        <span class="bg-slate-100 text-slate-600 text-xs font-medium px-2.5 py-1 rounded-md">
                            {{ $product->category }}
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-4">
                    {{ $product->title }}
                </h1>

                <div class="text-2xl font-black text-blue-800 mb-6">
                    Rp{{ number_format($product->price, 0, ',', '.') }}
                </div>

                <div class="prose prose-sm text-slate-600 max-w-none mb-6 whitespace-pre-line">
                    {{ $product->description }}
                </div>

                @if($product->type === 'course' && $product->lessons->count() > 0)
                    <div class="border-t border-slate-100 pt-4 mb-6">
                        <h3 class="text-sm font-bold text-slate-800 mb-2">Daftar Materi ({{ $product->lessons->count() }} Bagian):</h3>
                        <ul class="space-y-1.5 text-sm text-slate-600">
                            @foreach($product->lessons as $index => $lesson)
                                <li class="flex items-center gap-2">
                                    <span class="text-xs font-semibold bg-slate-100 text-slate-700 px-2 py-0.5 rounded">{{ $index + 1 }}</span>
                                    <span>{{ $lesson->title }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <div class="pt-4 border-t border-slate-100">
                <a href="{{ route('checkout.form', $product->slug) }}"
                   class="block w-full text-center bg-blue-700 hover:bg-blue-800 text-white font-bold py-3.5 px-6 rounded-xl transition">
                    Beli Sekarang (Tanpa Login)
                </a>
                <p class="text-xs text-center text-slate-400 mt-2">
                    Akses unduhan atau materi langsung terbuka otomatis setelah pembayaran selesai.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
