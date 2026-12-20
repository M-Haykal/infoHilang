<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaporanDitemukan;
use App\Models\BarangHilang;
use App\Models\OrangHilang;
use App\Models\HewanHilang;
use App\Models\AuditLog;

class ReportFoundController extends Controller
{
    public function index()
    {
        $reports = LaporanDitemukan::with('user')
            ->whereHasMorph('foundable', [BarangHilang::class, OrangHilang::class, HewanHilang::class], function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->get();
        return view('dashboard.pages.report-found', compact('reports'));
    }

    public function toggleConfirm($id)
    {
        $report = LaporanDitemukan::whereKey($id)
            ->whereHasMorph('foundable', [BarangHilang::class, OrangHilang::class, HewanHilang::class], function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->firstOrFail();

        $report->is_confirmed = !$report->is_confirmed;
        $report->save();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'found_report_confirmation_changed',
            'auditable_type' => LaporanDitemukan::class,
            'auditable_id' => $report->id,
            'old_value' => $report->is_confirmed ? '0' : '1',
            'new_value' => $report->is_confirmed ? '1' : '0',
        ]);

        return redirect()->back()->with('success', 'Status laporan berhasil diperbarui');
    }
}
