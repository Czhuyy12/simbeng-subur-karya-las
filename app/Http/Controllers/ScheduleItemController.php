<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ScheduleItem;
use Illuminate\Http\Request;

class ScheduleItemController extends Controller
{
    public function index()
    {
        $schedules = ScheduleItem::with('project')
            ->latest()
            ->paginate(10);

        return view('schedule_items.index', compact('schedules'));
    }

    public function create()
    {
        $projects = Project::all();

        return view('schedule_items.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'nama_pekerjaan' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:Belum Dimulai,Berjalan,Selesai',
            'progres' => 'required|integer|min:0|max:100',
            'keterangan' => 'nullable|string',
        ]);

        ScheduleItem::create($validated);

        return redirect()->route('schedule-items.index')
            ->with('success', 'Jadwal pekerjaan berhasil ditambahkan.');
    }

    public function show(ScheduleItem $scheduleItem)
    {
        $scheduleItem->load('project');

        return view('schedule_items.show', compact('scheduleItem'));
    }

    public function edit(ScheduleItem $scheduleItem)
    {
        $projects = Project::all();

        return view('schedule_items.edit', compact('scheduleItem', 'projects'));
    }

    public function update(Request $request, ScheduleItem $scheduleItem)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'nama_pekerjaan' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:Belum Dimulai,Berjalan,Selesai',
            'progres' => 'required|integer|min:0|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $scheduleItem->update($validated);

        return redirect()->route('schedule-items.index')
            ->with('success', 'Jadwal pekerjaan berhasil diperbarui.');
    }

    // Menampilkan form pembaruan progres Operator
    public function editProgress(ScheduleItem $scheduleItem)
    {
        $scheduleItem->load('project');

        return view('schedule_items.progress', compact('scheduleItem'));
    }

    // Memperbarui status dan progres oleh Operator
    public function updateProgress(Request $request, ScheduleItem $scheduleItem)
    {
        $validated = $request->validate([
            'status' => 'required|in:Belum Dimulai,Berjalan,Selesai',
            'progres' => 'required|integer|min:0|max:100',
        ]);

        $scheduleItem->update([
            'status' => $validated['status'],
            'progres' => $validated['progres'],
        ]);

        return redirect()->route('schedule-items.show', $scheduleItem)
            ->with('success', 'Progres pekerjaan berhasil diperbarui.');
    }

    public function destroy(ScheduleItem $scheduleItem)
    {
        $scheduleItem->delete();

        return redirect()->route('schedule-items.index')
            ->with('success', 'Jadwal pekerjaan berhasil dihapus.');
    }
}