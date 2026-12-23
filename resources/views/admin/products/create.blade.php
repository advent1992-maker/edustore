@extends('layouts.app')

@section('title', 'Tambah Produk — Admin HAA Edu')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <a href="{{ route('admin.products.index') }}" class="text-sm text-slate-500 hover:text-blue-700 mb-4 inline-block">&larr; Kembali ke Daftar Produk</a>

    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8">
        <h1 class="text-xl font-extrabold text-slate-900 mb-6">Tambah Produk Baru</h1>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Judul Produk / Kursus</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Modul Ajar & Bank Soal IPAS Kelas 5"
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm">
                @error('title') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tipe Produk</label>
                    <select name="type" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm">
                        <option value="digital_file">File Digital (ZIP / PDF / DOCX)</option>
                        <option value="course">Kursus / Kelas Online (Bab & Video)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori</label>
                    <input type="text" name="category" value="{{ old('category') }}" placeholder="Contoh: Perangkat Ajar / Bank Soal"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', 35000) }}" required min="0"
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
                <textarea name="description" rows="5" placeholder="Jelaskan daftar isi file, format dokumen, atau materi yang dipelajari..."
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 text-sm">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Gambar Sampul (JPG/PNG, maks 2MB)</label>
                    <input type="file" name="thumbnail" accept="image/*" class="text-sm text-slate-600">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">File Produk Digital (ZIP/PDF/DOCX, maks 50MB)</label>
                    <input type="file" name="file_upload" class="text-sm text-slate-600">
                    <p class="text-xs text-slate-400 mt-1">Kosongkan jika memilih tipe Kursus Online.</p>
                </div>
            </div>

            <div class="pt-2">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300">
                    Tampilkan langsung di etalase toko (Aktif)
                </label>
            </div>

            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 rounded-xl transition">
                Simpan Produk
            </button>
        </form>
    </div>
</div>
@endsection
