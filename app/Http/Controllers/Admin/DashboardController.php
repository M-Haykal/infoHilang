<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrangHilang;
use App\Models\HewanHilang;
use App\Models\BarangHilang;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $missingPersons = OrangHilang::count();
        $missingAnimals = HewanHilang::count();
        $missingItems = BarangHilang::count();

        $statusCounts = collect(['Hilang', 'Ditemukan', 'Ditutup'])
            ->mapWithKeys(fn (string $status) => [$status =>
                BarangHilang::where('status', $status)->count()
                + OrangHilang::where('status', $status)->count()
                + HewanHilang::where('status', $status)->count()
            ]);

        $recentReports = collect()
            ->concat(BarangHilang::latest()->limit(5)->get())
            ->concat(OrangHilang::latest()->limit(5)->get())
            ->concat(HewanHilang::latest()->limit(5)->get())
            ->sortByDesc('created_at')
            ->take(5)
            ->values();

        // Default date range 30 hari terakhir
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        [$dates, $barangData, $orangData, $hewanData] = $this->chartSeries($start, $end);

        $chartData = [
            'labels' => $dates,
            'barang' => $barangData,
            'orang' => $orangData,
            'hewan' => $hewanData,
            'startDate' => $startDate,
            'endDate' => $endDate
        ];

        return view('dashboard.pages.dashboard', compact(
            'missingPersons', 'missingAnimals', 'missingItems', 'chartData', 'statusCounts', 'recentReports'
        ));
    }

    // Method untuk AJAX filter tanggal
    public function filterChart(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date|before_or_equal:today'
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        [$dates, $barangData, $orangData, $hewanData] = $this->chartSeries($start, $end);

        return response()->json([
            'labels' => $dates,
            'orang' => $orangData,
            'hewan' => $hewanData,
            'barang' => $barangData
        ]);
    }

    private function chartSeries(Carbon $start, Carbon $end): array
    {
        abort_if($start->diffInDays($end) > 366, 422, 'Rentang chart maksimal 1 tahun.');

        $dates = [];
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $dates[] = $date->format('Y-m-d');
        }

        $countByDay = function (string $table) use ($start, $end): array {
            return DB::table($table)
                ->selectRaw('DATE(created_at) as report_date, COUNT(*) as total')
                ->whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
                ->groupByRaw('DATE(created_at)')
                ->pluck('total', 'report_date')
                ->map(fn ($total) => (int) $total)
                ->all();
        };

        $barang = $countByDay('barang_hilangs');
        $orang = $countByDay('orang_hilangs');
        $hewan = $countByDay('hewan_hilangs');

        return [
            array_map(fn ($date) => Carbon::parse($date)->format('d M'), $dates),
            array_map(fn ($date) => $barang[$date] ?? 0, $dates),
            array_map(fn ($date) => $orang[$date] ?? 0, $dates),
            array_map(fn ($date) => $hewan[$date] ?? 0, $dates),
        ];
    }
}
