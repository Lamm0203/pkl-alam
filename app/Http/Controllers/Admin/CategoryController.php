<?php
// app/Http/Controllers/Admin/CategoryController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
<<<<<<< HEAD
     * Menampilkan daftar kategori dengan caching dan pagination.
     */
 public function index()
{
    // Mengambil data langsung tanpa cache agar method links() dan modal edit berfungsi normal
    $categories = Category::select('id', 'name', 'slug', 'is_active', 'image', 'created_at')
        ->withCount('products')
        ->latest()
        ->paginate(10);
=======
     * Menampilkan daftar kategori dengan caching per halaman.
     */
    public function index(Request $request)
    {
        $page = $request->get('page', 1); // Ambil halaman saat ini
        $perPage = 10; // Jumlah item per halaman

        // Cache per halaman
        $categories = Cache::remember("global_categories_page_$page", 3600, function () use ($perPage) {
            return Category::select('id', 'name', 'slug', 'is_active', 'image', 'created_at')
                ->withCount('products') // Hitung jumlah produk per kategori
                ->latest()
                ->paginate($perPage);
        });
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b

    return view('admin.categories.index', compact('categories'));
}

    /**
     * Menyimpan kategori baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories',
            'description' => 'nullable|string|max:500',
            'image' => 'nullable|image|max:1024',
            'is_active' => 'boolean',
        ]);

<<<<<<< HEAD
        // Upload gambar jika ada
=======
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('categories', 'public');
        }

<<<<<<< HEAD
        // Generate slug otomatis
        $validated['slug'] = Str::slug($validated['name']);

        // Simpan ke database
        Category::create($validated);

        // Hapus cache agar data terbaru muncul
        Cache::forget('global_categories');
=======
        $validated['slug'] = Str::slug($validated['name']);

        Category::create($validated);

        // Hapus semua cache halaman
        $this->clearCategoryCache();
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b

        return back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Memperbarui kategori.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
            'description' => 'nullable|string|max:500',
            'image' => 'nullable|image|max:1024',
            'is_active' => 'boolean',
        ]);

<<<<<<< HEAD
        // Handle ganti gambar
=======
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b
        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $validated['image'] = $request->file('image')
                ->store('categories', 'public');
        }

<<<<<<< HEAD
        // Update slug sesuai nama terbaru
        $validated['slug'] = Str::slug($validated['name']);

        // Update database
        $category->update($validated);

        // Hapus cache agar data terbaru muncul
        Cache::forget('global_categories');
=======
        $validated['slug'] = Str::slug($validated['name']);

        $category->update($validated);

        // Hapus semua cache halaman
        $this->clearCategoryCache();
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b

        return back()->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Menghapus kategori.
     */
    public function destroy(Category $category)
    {
<<<<<<< HEAD
        // Cegah hapus kategori jika masih ada produk
=======
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b
        if ($category->products()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk.');
        }

<<<<<<< HEAD
        // Hapus file gambar jika ada
=======
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

<<<<<<< HEAD
        // Hapus record dari database
        $category->delete();

        // Hapus cache agar daftar kategori terbaru muncul
        Cache::forget('global_categories');
=======
        $category->delete();

        // Hapus semua cache halaman
        $this->clearCategoryCache();
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b

        return back()->with('success', 'Kategori berhasil dihapus!');
    }

    /**
     * Hapus semua cache kategori (semua halaman).
     */
    protected function clearCategoryCache()
    {
        $pages = ceil(Category::count() / 10); // jumlah halaman cache
        for ($i = 1; $i <= $pages; $i++) {
            Cache::forget("global_categories_page_$i");
        }
    }
}
