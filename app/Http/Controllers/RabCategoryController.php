<?php

namespace App\Http\Controllers;

use App\Models\RabCategory;
use Illuminate\Http\Request;

class RabCategoryController extends Controller
{
    public function index()
    {
        $categories = RabCategory::latest()->paginate(10);

        return view('rab_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('rab_categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'jenis' => 'required|in:Material,Jasa',
            'deskripsi' => 'nullable|string',
        ]);

        RabCategory::create($validated);

        return redirect()->route('rab-categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show(RabCategory $rabCategory)
    {
        return view('rab_categories.show', [
            'category' => $rabCategory
        ]);
    }

    public function edit(RabCategory $rabCategory)
    {
        return view('rab_categories.edit', [
            'category' => $rabCategory
        ]);
    }

    public function update(Request $request, RabCategory $rabCategory)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'jenis' => 'required|in:Material,Jasa',
            'deskripsi' => 'nullable|string',
        ]);

        $rabCategory->update($validated);

        return redirect()->route('rab-categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(RabCategory $rabCategory)
    {
        if ($rabCategory->rabItems()->exists()) {
            return redirect()->route('rab-categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan dalam RAB.');
        }

        $rabCategory->delete();

        return redirect()->route('rab-categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}