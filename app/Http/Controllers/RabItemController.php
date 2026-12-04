<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\RabCategory;
use App\Models\RabItem;
use Illuminate\Http\Request;

class RabItemController extends Controller
{
    public function index()
    {
        $items = RabItem::with(['project', 'category'])
            ->latest()
            ->paginate(10);

        $totalRab = RabItem::sum('subtotal');

        return view('rab_items.index', compact('items', 'totalRab'));
    }

    public function create()
    {
        $projects = Project::all();
        $categories = RabCategory::all();

        return view('rab_items.create', compact('projects', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'rab_category_id' => 'required|exists:rab_categories,id',
            'nama_item' => 'required|string|max:255',
            'volume' => 'required|numeric|min:0.01',
            'satuan' => 'required|string|max:30',
            'harga_satuan' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $validated['subtotal'] = $validated['volume'] * $validated['harga_satuan'];

        RabItem::create($validated);

        return redirect()->route('rab-items.index')
            ->with('success', 'Rincian RAB berhasil ditambahkan.');
    }

    public function show(RabItem $rabItem)
    {
        $rabItem->load(['project', 'category']);

        return view('rab_items.show', compact('rabItem'));
    }

    public function edit(RabItem $rabItem)
    {
        $projects = Project::all();
        $categories = RabCategory::all();

        return view('rab_items.edit', compact('rabItem', 'projects', 'categories'));
    }

    public function update(Request $request, RabItem $rabItem)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'rab_category_id' => 'required|exists:rab_categories,id',
            'nama_item' => 'required|string|max:255',
            'volume' => 'required|numeric|min:0.01',
            'satuan' => 'required|string|max:30',
            'harga_satuan' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $validated['subtotal'] = $validated['volume'] * $validated['harga_satuan'];

        $rabItem->update($validated);

        return redirect()->route('rab-items.index')
            ->with('success', 'Rincian RAB berhasil diperbarui.');
    }

    public function destroy(RabItem $rabItem)
    {
        $rabItem->delete();

        return redirect()->route('rab-items.index')
            ->with('success', 'Rincian RAB berhasil dihapus.');
    }
}