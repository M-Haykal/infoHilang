<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReportHoax;
use Illuminate\Http\Request;

class ReportHoaxController extends Controller
{
    public function index(Request $request)
    {
        $reports = ReportHoax::with(['reporter', 'laporanDitemukan'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()->paginate(20)->withQueryString();

        return view('dashboard.pages.admin.report-hoaxes', compact('reports'));
    }

    public function review(Request $request, ReportHoax $reportHoax)
    {
        $data = $request->validate(['status' => 'required|in:under_review,confirmed_hoax,not_hoax']);
        $reportHoax->update([
            'status' => $data['status'],
            'reviewed_by_user_id' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Status laporan hoaks berhasil diperbarui.');
    }
}
