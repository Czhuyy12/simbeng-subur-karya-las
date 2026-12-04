<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\RabItem;
use App\Models\ScheduleItem;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung total proyek
        $totalProyek = Project::count();

        // Menghitung total seluruh anggaran RAB
        $totalAnggaran = RabItem::sum('subtotal');

        // Menghitung total pekerjaan
        $totalPekerjaan = ScheduleItem::count();

        // Menghitung pekerjaan yang sudah selesai
        $pekerjaanSelesai = ScheduleItem::where('status', 'Selesai')->count();

        // Mengambil proyek terbaru
        $proyekTerbaru = Project::latest()->take(5)->get();

        // Mengambil jadwal pekerjaan terbaru
        $jadwalTerbaru = ScheduleItem::with('project')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalProyek',
            'totalAnggaran',
            'totalPekerjaan',
            'pekerjaanSelesai',
            'proyekTerbaru',
            'jadwalTerbaru'
        ));
    }
}