<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Tüm kategorileri sayfalanmış olarak listeler.
     */
    public function index()
    {
        $categories = Category::latest()->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Yeni kategori oluşturma formunu gösterir.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Formdan gelen yeni kategoriyi veritabanına kaydeder.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:categories|max:255',
        ]);

        Category::create($validated);

        // DÜZELTİLDİ: Rota adı 'categories' olarak güncellendi ve mesaj tr.json'a bağlandı.
        return redirect()->route('admin.categories.index')->with('success', __('Yeni kategori başarıyla eklendi.'));
    }

    /**
     * Belirtilen kategoriyi düzenleme formunu gösterir.
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Formdan gelen güncellenmiş bilgileri veritabanına kaydeder.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories')->ignore($category->id)],
        ]);

        $category->update($validated);

        // DÜZELTİLDİ: Rota adı 'categories' olarak güncellendi ve mesaj tr.json'a bağlandı.
        return redirect()->route('admin.categories.index')->with('success', __('Kategori başarıyla güncellendi.'));
    }

    /**
     * Belirtilen kategoriyi veritabanından siler.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        // DÜZELTİLDİ: Rota adı 'categories' olarak güncellendi ve mesaj tr.json'a bağlandı.
        return redirect()->route('admin.categories.index')->with('success', __('Kategori başarıyla silindi.'));
    }
}