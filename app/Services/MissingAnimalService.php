<?php

namespace App\Services;

use App\Models\HewanHilang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\GeminiConnectService;
use Illuminate\Validation\ValidationException;
use Mews\Purifier\Facades\Purifier;
use App\Services\DuplicateDetectionService;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\LaporanDitemukan;
use App\Models\AuditLog;

class MissingAnimalService
{
    protected $duplicateDetection;

    public function __construct(DuplicateDetectionService $duplicateDetection)
    {
        $this->duplicateDetection = $duplicateDetection;
    }

    public function store(Request $request): HewanHilang
    {
        $validated = $this->validateRequest($request);

        // Cek duplikat dulu
        $duplicateCheck = $this->duplicateDetection->check('hewan', $request->all());

        if ($duplicateCheck['isDuplicate']) {
            throw ValidationException::withMessages([
                'duplicate' => 'Laporan terdeteksi duplikat (' . $duplicateCheck['similarity'] . '%). ' . $duplicateCheck['reason']
            ]);
        }

        return $this->saveData($request, new HewanHilang(), $validated);
    }

    public function update(Request $request, HewanHilang $hewanHilang)
    {
        $oldStatus = $hewanHilang->status;
        $validated = $this->validateRequest($request, $hewanHilang->id);
        $this->validateStatusChange($validated['status'], $hewanHilang);
        $report = $this->saveData($request, $hewanHilang, $validated);
        if ($oldStatus !== $report->status) {
            AuditLog::create(['user_id' => auth()->id(), 'action' => 'report_status_changed', 'auditable_type' => HewanHilang::class, 'auditable_id' => $report->id, 'old_value' => $oldStatus, 'new_value' => $report->status]);
        }
        return $report;
    }

    private function validateStatusChange(string $status, HewanHilang $report): void
    {
        if ($status === 'Ditemukan' && ! LaporanDitemukan::where('foundable_type', HewanHilang::class)
            ->where('foundable_id', $report->id)
            ->where('is_confirmed', true)
            ->exists()) {
            throw ValidationException::withMessages(['status' => 'Status Ditemukan harus melalui laporan penemuan yang telah dikonfirmasi.']);
        }
    }

    public function destroy(HewanHilang $hewanHilang)
    {
        return $hewanHilang->delete();
    }

    /**
     * Validasi umum
     */
    private function validateRequest(Request $request, $id = null)
    {
        return $request->validate([
            'nama_hewan' => 'required|string|max:255',
            'deskripsi_hewan' => 'nullable|string',
            'jenis_hewan' => 'required|string|max:100',
            'ras' => 'nullable|string|max:100',
            'jenis_kelamin' => 'required|in:Jantan,Betina',
            'umur' => 'nullable|string|max:100',
            'warna' => 'nullable|string|max:100',
            'ciri_ciri' => 'nullable|array',
            'kontak' => 'nullable|array',
            'ciri_ciri_keys' => 'nullable|array',
            'ciri_ciri_values' => 'nullable|array',
            'kontak_keys' => 'nullable|array',
            'kontak_values' => 'nullable|array',
            'lokasi_terakhir_dilihat' => 'required|string|max:255',
            'latitude' => 'required|numeric|min:-90|max:90',
            'longitude' => 'required|numeric|min:-180|max:180',
            'tanggal_terakhir_dilihat' => 'nullable|date',
            'status' => 'required|in:Hilang,Ditemukan,Ditutup',
            'foto' => 'nullable|array|max:5',
            'foto.*' => 'image|mimes:jpg,jpeg,png,gif|max:2048',
            'selected_user_id' => 'nullable|exists:users,id',
        ]);
    }

    private function saveData(Request $request, HewanHilang $hewanHilang, array $validated): HewanHilang
    {
        // Format ciri-ciri
        $ciriCiri = [];

        // Ciri-ciri dari input utama
        if (!empty($validated['ciri_ciri'])) {
            foreach ($validated['ciri_ciri'] as $key => $value) {
                $key = trim($key);
                $value = trim($value);
                if ($key && $value) {
                    $ciriCiri[$key] = $value;
                }
            }
        }

        // Ciri-ciri dari input dinamis
        if (!empty($validated['ciri_ciri_keys'])) {
            foreach ($validated['ciri_ciri_keys'] as $i => $key) {
                $key = trim($key);
                $val = trim($validated['ciri_ciri_values'][$i] ?? '');
                if ($key && $val) {
                    $ciriCiri[$key] = $val;
                }
            }
        }

        // Format kontak
        $kontak = [];

        // Kontak dari input utama
        if (!empty($validated['kontak'])) {
            foreach ($validated['kontak'] as $key => $value) {
                $key = trim($key);
                $value = trim($value);
                if ($key && $value) {
                    $kontak[$key] = $value;
                }
            }
        }

        // Kontak dari input dinamis
        if (!empty($validated['kontak_keys'])) {
            foreach ($validated['kontak_keys'] as $i => $key) {
                $key = trim($key);
                $val = trim($validated['kontak_values'][$i] ?? '');
                if ($key && $val) {
                    $kontak[$key] = $val;
                }
            }
        }

        // Override kontak if a user was selected
        if ($request->filled('selected_user_id')) {
            $user = User::find($request->input('selected_user_id'));
            if ($user) {
                $kontak = is_array($user->kontak) ? $user->kontak : [];
            }
        }

        // Ambil foto lama
        $fotoPaths = $hewanHilang->foto ?? [];

        // Hapus yang di-delete
        if ($request->filled('deleted_foto')) {
            foreach ($request->deleted_foto as $path) {
                Storage::disk('public')->delete($path);
                $fotoPaths = array_filter($fotoPaths, fn($p) => $p !== $path);
            }
            $fotoPaths = array_values($fotoPaths);
        }

        // Tambah foto baru
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $fotoPaths[] = $file->store('hewan', 'public');
            }
        }

        // Batasi 5
        $fotoPaths = array_slice($fotoPaths, 0, 5);

        $cleanDescription = Purifier::clean($validated['deskripsi_hewan'] ?? '');
        $cleanLocation = Purifier::clean($validated['lokasi_terakhir_dilihat'] ?? '');

        $hewanHilang->foto = $fotoPaths;

        $userId = Auth::id();

        $hewanHilang->fill([
            'nama_hewan' => $validated['nama_hewan'],
            'deskripsi_hewan' => $cleanDescription,
            'jenis_hewan' => $validated['jenis_hewan'],
            'ras' => $validated['ras'] ?? null,
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'umur' => $validated['umur'] ?? null,
            'warna' => $validated['warna'] ?? null,
            'ciri_ciri' => $ciriCiri,
            'kontak' => $kontak,
            'lokasi_terakhir_dilihat' => $cleanLocation,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'tanggal_terakhir_dilihat' => $validated['tanggal_terakhir_dilihat'] ?? null,
            'status' => $validated['status'],
            'foto' => $fotoPaths,
            'user_id' => $userId,
        ])->save();

        return $hewanHilang;
    }
}
