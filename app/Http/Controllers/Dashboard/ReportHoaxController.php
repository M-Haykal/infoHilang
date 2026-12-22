<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\LaporanDitemukan;
use App\Models\ReportHoax;
use Illuminate\Http\Request;

class ReportHoaxController extends Controller
{
    public function store(Request $request, LaporanDitemukan $laporanDitemukan)
    {
        abort_unless($laporanDitemukan->foundable?->user_id === auth()->id(), 403);

        $data = $request->validate([
            'reason' => 'required|string|min:10|max:2000',
            'evidence' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        if (ReportHoax::where('laporan_ditemukan_id', $laporanDitemukan->id)
            ->where('reported_by_user_id', auth()->id())
            ->whereIn('status', ['pending', 'under_review'])
            ->exists()) {
            return back()->with('error', 'Laporan hoaks untuk laporan ini sedang ditinjau.');
        }

        $evidence = $request->hasFile('evidence')
            ? $request->file('evidence')->store('report-hoax', 'public')
            : null;

        ReportHoax::create([
            'laporan_ditemukan_id' => $laporanDitemukan->id,
            'reported_by_user_id' => auth()->id(),
            'reason' => $data['reason'],
            'evidence' => $evidence,
        ]);

        return back()->with('success', 'Laporan hoaks berhasil diajukan dan menunggu tinjauan admin.');
    }
}
