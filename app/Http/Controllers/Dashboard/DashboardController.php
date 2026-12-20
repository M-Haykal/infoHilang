<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrangHilang;
use App\Models\HewanHilang;
use App\Models\BarangHilang;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $missingPersons = OrangHilang::where('user_id', $userId)->count();
        $missingAnimals = HewanHilang::where('user_id', $userId)->count();
        $missingItems = BarangHilang::where('user_id', $userId)->count();

        $statusCounts = collect(['Hilang', 'Ditemukan', 'Ditutup'])
            ->mapWithKeys(function (string $status) use ($userId) {
                return [$status =>
                    BarangHilang::where('user_id', $userId)->where('status', $status)->count()
                    + OrangHilang::where('user_id', $userId)->where('status', $status)->count()
                    + HewanHilang::where('user_id', $userId)->where('status', $status)->count()
                ];
            });

        $recentReports = collect()
            ->concat(BarangHilang::where('user_id', $userId)->latest()->limit(5)->get())
            ->concat(OrangHilang::where('user_id', $userId)->latest()->limit(5)->get())
            ->concat(HewanHilang::where('user_id', $userId)->latest()->limit(5)->get())
            ->sortByDesc('created_at')
            ->take(5)
            ->values();

        return view('dashboard.pages.dashboard', compact(
            'missingPersons', 'missingAnimals', 'missingItems', 'statusCounts', 'recentReports'
        ));
    }
}
