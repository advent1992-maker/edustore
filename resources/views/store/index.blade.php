@extends('layouts.app')

@section('content')
<!-- Hero Banner Putih Bersih -->
<!-- Hero Banner Putih Bersih -->
<section class="bg-white border-b border-slate-200 py-12 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <!-- Brand Wordmark HAA Edu & Subjudul -->
        <div class="inline-flex flex-col items-center mb-6">
            <div class="text-4xl sm:text-5xl font-black tracking-tight text-[#002878] leading-none select-none">
                HAA Edu
            </div>
            <!-- Lengkungan Garis Emas Khas HAA Edu -->
            <svg class="w-56 sm:w-64 h-4 mt-1.5" viewBox="0 0 300 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M5 17C85 2 215 2 295 17C215 9 85 9 5 17Z" fill="#FBBF24"/>
            </svg>
            <p class="text-base sm:text-lg font-medium text-slate-800 tracking-wide mt-1">
                Hari Advent Apps Education
            </p>
        </div>

        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight mb-4">
            Perangkat Pembelajaran Siap Pakai
        </h1>
        <p class="text-slate-600 max-w-2xl mx-auto mb-6">
            Pilih Perangkat yang anda butuhkan
        </p>

        <!-- Form Pencarian -->
        <form action="{{ route('store.index') }}" method="GET" class="max-w-lg mx-auto flex gap-2">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari modul ajar, bank soal, atau kelas..."
                class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-blue-600 text-sm">
            <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white font-medium px-5 py-2.5 rounded-lg text-sm">
                Cari
            </button>
        </form>
    </div>
</section>

<!-- Filter Kategori & Daftar Produk -->
<section class="max-w-6xl mx-auto px-4 py-10">
    @if($categories->count() > 0)
        <div class="flex flex-wrap gap-2 mb-8">
            <a href="{{ route('store.index') }}"
               class="px-4 py-1.5 rounded-full text-sm font-medium {{ !request('kategori') ? 'bg-blue-700 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                Semua
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('store.index', ['kategori' => $cat]) }}"
                   class="px-4 py-1.5 rounded-full text-sm font-medium {{ request('kategori') == $cat ? 'bg-blue-700 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    @endif

    @if($products->isEmpty())
        <div class="bg-white border border-slate-200 rounded-xl p-10 text-center">
            <p class="text-slate-600 font-medium mb-1">Belum ada produk yang ditampilkan.</p>
            <p class="text-sm text-slate-400">Silakan masuk ke halaman Admin untuk mengunggah perangkat pembelajaran atau kursus pertama Anda.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $product)
                <div class="bg-white border border-slate-200 rounded-xl overflow-hidden flex flex-col hover:shadow-md transition">
                    <div class="aspect-video bg-slate-100 relative overflow-hidden">
                        @if($product->thumbnail)
                            <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">
                                Sampul Produk
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 bg-white/90 backdrop-blur text-slate-800 text-xs font-semibold px-2.5 py-1 rounded-md shadow-sm">
                            {{ $product->type === 'course' ? 'Kursus Online' : 'File Digital' }}
                        </span>
                    </div>

                    <div class="p-5 flex-1 flex flex-col">
                        @if($product->category)
                            <span class="text-xs font-medium text-blue-700 mb-1">{{ $product->category }}</span>
                        @endif
                        <h2 class="font-bold text-slate-900 text-lg leading-snug mb-2">
                            <a href="{{ route('store.show', $product->slug) }}" class="hover:text-blue-700">
                                {{ $product->title }}
                            </a>
                        </h2>
                        <p class="text-sm text-slate-500 line-clamp-2 mb-4 flex-1">
                            {{ Str::limit(strip_tags($product->description), 100) }}
                        </p>
                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="font-extrabold text-lg text-slate-900">
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </span>
                            <a href="{{ route('store.show', $product->slug) }}"
                               class="bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2 rounded-lg">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
