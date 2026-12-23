<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseLesson;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::withCount('orders')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:200',
            'type'        => 'required|in:digital_file,course',
            'category'    => 'nullable|string|max:100',
            'price'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'thumbnail'   => 'nullable|image|max:2048',
            'file_upload' => 'nullable|file|max:51200', // Maks 50 MB
            'is_active'   => 'nullable|boolean',
        ]);

        $slug = Str::slug($validated['title']) . '-' . strtolower(Str::random(4));

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $filePath = null;
        if ($request->hasFile('file_upload')) {
            $filePath = $request->file('file_upload')->store('products', 'local');
        }

        $product = Product::create([
            'title'       => $validated['title'],
            'slug'        => $slug,
            'type'        => $validated['type'],
            'category'    => $validated['category'],
            'price'       => $validated['price'],
            'description' => $validated['description'],
            'thumbnail'   => $thumbnailPath,
            'file_path'   => $filePath,
            'is_active'   => $request->has('is_active'),
        ]);

        if ($product->type === 'course') {
            return redirect()->route('admin.products.edit', $product)
                ->with('success', 'Kursus berhasil dibuat. Silakan tambahkan daftar bab materi di bawah.');
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $product->load('lessons');
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:200',
            'type'        => 'required|in:digital_file,course',
            'category'    => 'nullable|string|max:100',
            'price'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'thumbnail'   => 'nullable|image|max:2048',
            'file_upload' => 'nullable|file|max:51200',
            'is_active'   => 'nullable|boolean',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($product->thumbnail) {
                Storage::disk('public')->delete($product->thumbnail);
            }
            $product->thumbnail = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        if ($request->hasFile('file_upload')) {
            if ($product->file_path) {
                Storage::disk('local')->delete($product->file_path);
            }
            $product->file_path = $request->file('file_upload')->store('products', 'local');
        }

        $product->update([
            'title'       => $validated['title'],
            'type'        => $validated['type'],
            'category'    => $validated['category'],
            'price'       => $validated['price'],
            'description' => $validated['description'],
            'thumbnail'   => $product->thumbnail,
            'file_path'   => $product->file_path,
            'is_active'   => $request->has('is_active'),
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Perubahan produk berhasil disimpan.');
    }

    public function destroy(Product $product)
    {
        if ($product->orders()->exists()) {
            return back()->with('error', 'Produk sudah memiliki riwayat transaksi, nonaktifkan saja centang Aktif-nya.');
        }

        if ($product->thumbnail) {
            Storage::disk('public')->delete($product->thumbnail);
        }
        if ($product->file_path) {
            Storage::disk('local')->delete($product->file_path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function storeLesson(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:200',
            'video_url'   => 'nullable|url|max:255',
            'tryout_html' => 'nullable|file|mimes:html,htm|max:10240',
            'content'     => 'nullable|string',
            'sort_order'  => 'nullable|integer|min:1',
        ]);

        $tryoutPath = null;
        if ($request->hasFile('tryout_html')) {
            $tryoutPath = $request->file('tryout_html')->store('tryouts', 'local');
        }

        $product->lessons()->create([
            'title'       => $validated['title'],
            'video_url'   => $validated['video_url'],
            'tryout_file' => $tryoutPath,
            'content'     => $validated['content'],
            'sort_order'  => $validated['sort_order'] ?? ($product->lessons()->count() + 1),
        ]);

        return back()->with('success', 'Bab materi berhasil ditambahkan.');
    }

    public function destroyLesson(CourseLesson $lesson)
    {
        if ($lesson->tryout_file) {
            Storage::disk('local')->delete($lesson->tryout_file);
        }
        $lesson->delete();
        return back()->with('success', 'Bab materi dihapus.');
    }
}
