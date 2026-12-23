@extends('layouts.app')

@section('title', 'Edit Produk — Admin HAA Edu')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8 space-y-8">
    <div>
        <a href="{{ route('admin.products.index') }}" class="text-sm text-slate-500 hover:text-blue-700 mb-4 inline-block">&larr; Kembali ke Daftar Produk</a>

        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8">
            <h1 class="text-xl font-extrabold text-slate-900 mb-6">Edit Produk: {{ $product->title }}</h1>

            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Judul Produk / Kursus</label>
                    <input type="text" name="title" value="{{ old('title', $product->title) }}" required
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Tipe Produk</label>
                        <select name="type" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm">
                            <option value="digital_file" @selected($product->type === 'digital_file')>File Digital (ZIP / PDF / DOCX)</option>
                            <option value="course" @selected($product->type === 'course')>Kursus / Kelas Online (Bab & Video)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori</label>
                        <input type="text" name="category" value="{{ old('category', $product->category) }}"
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" required min="0"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Masa Aktif Kursus (Hari)</label>
                    <input type="number" name="access_days" value="{{ old('access_days', $product->access_days ?? 30) }}" min="0"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm">
                    <p class="text-xs text-slate-400 mt-1">Khusus tipe Kursus (7 = 1 minggu, 30 = 1 bulan, 0 = selamanya).</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi Lengkap</label>
                    <textarea name="description" rows="5" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Ganti Sampul (Opsional)</label>
                        <input type="file" name="thumbnail" accept="image/*" class="text-sm text-slate-600">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Ganti File Produk (Opsional)</label>
                        <input type="file" name="file_upload" class="text-sm text-slate-600">
                        @if($product->file_path)
                            <p class="text-xs text-emerald-700 mt-1">File saat ini sudah terunggah.</p>
                        @endif
                    </div>
                </div>

                <div class="pt-2">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                        <input type="checkbox" name="is_active" value="1" @checked($product->is_active) class="rounded border-slate-300">
                        Tampilkan di etalase toko (Aktif)
                    </label>
                </div>

                <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 rounded-xl transition">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <!-- Manajemen Materi Bab (Khusus Tipe Course) -->
    @if($product->type === 'course')
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8">
            <h2 class="text-lg font-extrabold text-slate-900 mb-4">Daftar Materi / Bab Kursus</h2>

            @if($product->lessons->count() > 0)
                <div class="space-y-3 mb-6">
                    @foreach($product->lessons as $lesson)
                        <div class="flex items-center justify-between border border-slate-200 rounded-lg p-3 text-sm">
                            <div>
                                <span class="font-bold text-slate-800">{{ $lesson->sort_order }}. {{ $lesson->title }}</span>
                                @if($lesson->video_url)
                                    <span class="block text-xs text-blue-600 truncate max-w-md">{{ $lesson->video_url }}</span>
                                @endif
                            </div>
                            <form action="{{ route('admin.lessons.destroy', $lesson) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif

           <form action="{{ route('admin.products.lessons.store', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-3 border-t border-slate-100 pt-4">
                @csrf
                <h3 class="text-sm font-bold text-slate-700">+ Tambah Bab Materi Baru</h3>
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                    <input type="number" name="sort_order" value="{{ $product->lessons->count() + 1 }}" min="1" placeholder="Urutan"
                        class="px-3 py-2 rounded-lg border border-slate-300 text-sm">
                    <input type="text" name="title" required placeholder="Judul Bab / Pertemuan"
                        class="sm:col-span-3 px-3 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
                <input type="url" name="video_url" placeholder="Link Video YouTube Unlisted (Opsional)"
                    class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Unggah File Web Tryout (.html, Opsional)</label>
                    <input type="file" name="tryout_html" accept=".html,.htm" class="text-xs text-slate-600">
                </div>
                <textarea name="content" rows="3" placeholder="Penjelasan materi atau petunjuk pengerjaan tryout..."
                    class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm"></textarea>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded-lg text-sm">
                    Tambahkan Bab
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
