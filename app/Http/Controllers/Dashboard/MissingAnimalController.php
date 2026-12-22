<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\HewanHilang;
use App\Models\AnimalType;
use App\Models\AnimalBreed;
use App\Models\LaporanDitemukan;
use Illuminate\Http\Request;
use App\Services\MissingAnimalService;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\LaporanHilangMailable;
use Illuminate\Support\Facades\Mail;

class MissingAnimalController extends Controller
{
    protected $missingAnimalService;

    public function __construct(MissingAnimalService $missingAnimalService)
    {
        $this->missingAnimalService = $missingAnimalService;
    }

    public function index()
    {
        $firstAidPath = public_path('json/firstAidSteps.json');
        $contacts = ['Nomor Telepon', 'Nomor WhatsApp', 'Alamat Email', 'Username Instagram', 'Username Facebook', 'Username Twitter'];
        $jenisHewan = AnimalType::orderBy('name')->pluck('name')->all();
        $rasHewan = AnimalType::with(['breeds' => fn ($q) => $q->orderBy('name')])->get()->mapWithKeys(fn ($type) => [$type->name => $type->breeds->pluck('name')->all()])->all();
        $firstAidSteps = json_decode(file_get_contents($firstAidPath), true);

        return view('dashboard.pages.form-animal-missing', compact('jenisHewan', 'rasHewan', 'firstAidSteps', 'contacts'));
    }

    public function show(HewanHilang $hewanHilang)
    {
        $this->ensureOwner($hewanHilang);
        $hewanHilang->load([
            'comentars.user',
            'comentars.replies.user'
        ]);

        $laporanDitemukan = LaporanDitemukan::where('foundable_id', $hewanHilang->id)
            ->where('foundable_type', HewanHilang::class)
            ->with('user')
            ->latest()
            ->get();

        return view('dashboard.pages.detail-animal-missing', compact('hewanHilang', 'laporanDitemukan'));
    }

    // Di controller
    public function tambahJenis(Request $request)
    {
        $request->validate(['jenis' => 'required|string|min:2|max:50']);

        $jenisBaru = ucwords(strtolower(trim($request->jenis)));

        if (AnimalType::where('name', $jenisBaru)->exists()) {
            return response()->json(['success' => false, 'message' => 'Sudah ada']);
        }
        AnimalType::create(['name' => $jenisBaru]);

        return response()->json(['success' => true]);
    }

    // Di controller
    public function tambahRas(Request $request)
    {
        $request->validate([
            'jenis' => 'required|string|min:2|max:100',
            'ras' => 'required|string|min:2|max:100'
        ]);

        $jenis = ucwords(trim($request->jenis));
        $ras = ucwords(trim($request->ras));

        $type = AnimalType::where('name', $jenis)->first();
        if (! $type) {
            return response()->json(['success' => false, 'message' => 'Jenis hewan tidak ditemukan']);
        }
        if (AnimalBreed::where('animal_type_id', $type->id)->where('name', $ras)->exists()) {
            return response()->json(['success' => false, 'message' => 'Ras sudah ada']);
        }
        AnimalBreed::create(['animal_type_id' => $type->id, 'name' => $ras]);

        return response()->json(['success' => true]);
    }

    public function store(Request $request)
    {

        // dd($request->all());
        try {
            $report = $this->missingAnimalService->store($request);
            
            // Kirim Email
            Mail::to($request->user())->send(new LaporanHilangMailable($report, 'hewan', $request->user()));

            return redirect()->back()
                ->with('success', 'Laporan hewan hilang berhasil dibuat!');
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        }
    }

    public function edit(HewanHilang $hewanHilang)
    {
        $this->ensureOwner($hewanHilang);
        $firstAidPath = public_path('json/firstAidSteps.json');
        $contacts = ['Nomor Telepon', 'Nomor WhatsApp', 'Alamat Email', 'Instagram', 'Facebook', 'Twitter'];

        $jenisHewan = AnimalType::orderBy('name')->pluck('name')->all();
        $rasHewan = AnimalType::with(['breeds' => fn ($q) => $q->orderBy('name')])->get()->mapWithKeys(fn ($type) => [$type->name => $type->breeds->pluck('name')->all()])->all();
        $firstAidSteps = json_decode(file_get_contents($firstAidPath), true);

        return view('dashboard.pages.form-edit-animal-missing', compact('hewanHilang', 'jenisHewan', 'rasHewan', 'firstAidSteps', 'contacts'));
    }

    public function update(Request $request, HewanHilang $hewanHilang)
    {
        $this->ensureOwner($hewanHilang);
        // dd($request->all());
        try {
            $this->missingAnimalService->update($request, $hewanHilang);
            return redirect()->back()
                ->with('success', 'Laporan hewan hilang berhasil diperbarui!');
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        }
    }

    public function destroy(HewanHilang $hewanHilang)
    {
        $this->ensureOwner($hewanHilang);
        $this->missingAnimalService->destroy($hewanHilang);
        return redirect()->back()->with('success', 'Laporan hewan hilang berhasil dihapus!');
    }

    public function printPdf(HewanHilang $hewanHilang)
    {
        $this->ensureOwner($hewanHilang);
        $hewan = $hewanHilang->load('user');
        $pdf = PDF::loadView('dashboard.pdf.poster-missing-animal', ['hewan' => $hewan]);
        return $pdf->stream();
    }

    private function ensureOwner(HewanHilang $hewanHilang): void
    {
        abort_unless(auth()->user()?->hasRole('admin') || $hewanHilang->user_id === Auth::id(), 403);
    }
}
