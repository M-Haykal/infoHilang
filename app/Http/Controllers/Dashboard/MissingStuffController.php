<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\MissingStuffService;
use App\Models\BarangHilang;
use App\Models\LaporanDitemukan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Mail\LaporanHilangMailable;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

class MissingStuffController extends Controller
{
    protected $missingStuffService;

    public function __construct(MissingStuffService $missingStuffService)
    {
        $this->missingStuffService = $missingStuffService;
    }

    public function index()
    {
        $userId = Auth::user()->id;
        $contacts = ['Nomor Telepon', 'Nomor WhatsApp', 'Alamat Email', 'Username Instagram', 'Username Facebook', 'Username Twitter'];

        return view('dashboard.pages.form-stuff-missing', compact('userId', 'contacts'));
    }

    public function show(BarangHilang $barangHilang)
    {
        $this->ensureOwner($barangHilang);
        $barangHilang->load([
            'comentars.user',
            'comentars.replies.user'
        ]);

        $laporanDitemukan = LaporanDitemukan::where('foundable_id', $barangHilang->id)
            ->where('foundable_type', BarangHilang::class)
            ->with('user')
            ->latest()
            ->get();

        return view('dashboard.pages.detail-stuff-missing', compact('barangHilang', 'laporanDitemukan'));
    }

    public function edit(BarangHilang $barangHilang)
    {
        $this->ensureOwner($barangHilang);
        $userId = Auth::user()->id;
        $contacts = ['Nomor Telepon', 'Nomor WhatsApp', 'Alamat Email', 'Instagram', 'Facebook', 'Twitter'];

        return view('dashboard.pages.form-edit-stuff-missing', compact('barangHilang', 'userId', 'contacts'));
    }

    public function store(Request $request)
    {
        try {
            $report = $this->missingStuffService->store($request);

            // Kirim Email
            Mail::to($request->user())->send(new LaporanHilangMailable($report, 'barang', $request->user()));

            return redirect()->back()->with('success', 'Laporan barang hilang berhasil dikirim!');
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors($e->errors());
        }
    }

    public function update(Request $request, BarangHilang $barangHilang)
    {
        $this->ensureOwner($barangHilang);
        $this->missingStuffService->update($request, $barangHilang);
        return redirect()->back()->with('success', 'Data laporan barang hilang berhasil diperbarui!');
    }

    public function destroy(BarangHilang $barangHilang)
    {
        $this->ensureOwner($barangHilang);
        $this->missingStuffService->destroy($barangHilang);
        return redirect()->back()->with('success', 'Laporan barang hilang berhasil dihapus!');
    }

    public function printPdf(BarangHilang $barangHilang)
    {
        $this->ensureOwner($barangHilang);
        $barang = $barangHilang->load('user');
        $pdf = PDF::loadView('dashboard.pdf.poster-missing-stuff', ['barang' => $barang]);
        return $pdf->stream();
    }

    private function ensureOwner(BarangHilang $barangHilang): void
    {
        abort_unless(auth()->user()?->hasRole('admin') || $barangHilang->user_id === Auth::id(), 403);
    }
}
