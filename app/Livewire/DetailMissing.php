<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\BarangHilang;
use App\Models\HewanHilang;
use App\Models\OrangHilang;
use Illuminate\Http\Request;
use App\Models\LaporanDitemukan;

class DetailMissing extends Component
{
    public $reportId;
    public $data;
    public $riwayatPenemuan = [];

    public function mount($type, $slug)
    {
        // Cari data berdasarkan tipe/user
        $query = match (strtolower($type)) {
            'barang' => BarangHilang::with('user'),
            'hewan' => HewanHilang::with('user'),
            'orang' => OrangHilang::with('user'),
            default => abort(404),
        };

        $report = $query->where('slug', $slug)->firstOrFail();

        $this->reportId = $report->id;
        $user = $report->user;

        $this->riwayatPenemuan = LaporanDitemukan::with('user')
            ->where('foundable_id', $report->id)
            ->where('foundable_type', get_class($report))
            ->latest()
            ->get();

        // Hitung total laporan dari semua kategori
        $totalLaporan = $user->barangHilangs()->count() +
            $user->hewanHilangs()->count() +
            $user->orangHilangs()->count();

        // Hitung total laporan yang sudah 'Ditemukan' atau 'Kembali'
        $totalSelesai = $user->barangHilangs()->where('status', 'Ditemukan')->count() +
            $user->hewanHilangs()->where('status', 'Ditemukan')->count() +
            $user->orangHilangs()->where('status', 'Ditemukan')->count();

        $this->data = [
            'type' => ucfirst($type),
            'title' => $report->nama_barang ?? $report->nama_hewan ?? $report->nama_orang,
            'image' => is_array($report->foto) ? $report->foto : [$report->foto ?? 'default.jpg'],
            'date' => $report->tanggal_terakhir_dilihat,
            'location' => $report->lokasi_terakhir_dilihat,
            'description' => $report->deskripsi_barang ?? $report->deskripsi_hewan ?? $report->deskripsi_orang,
            'status' => $report->status,
            'raw' => $report,

            'grid_info' => $this->getGridInfo($type, $report),

            'owner_stats' => [
                'total' => $totalLaporan,
                'selesai' => $totalSelesai
            ]

            // 'grid_info'   => match (strtolower($type)) {
            //     'orang' => [
            //         ['label' => 'Gender', 'value' => $report->jenis_kelamin, 'icon' => 'fa-venus-mars'],
            //         ['label' => 'Usia', 'value' => $report->umur ?? '–', 'icon' => 'fa-user-clock'],
            //         ['label' => 'Tinggi', 'value' => $report->ciri_ciri['Tinggi Badan'] ? $report->ciri_ciri['Tinggi Badan'] : '–', 'icon' => 'fa-arrows-up-down'],
            //     ],
            //     'barang' => [
            //         ['label' => 'Jenis', 'value' => $report->jenis_barang ?? '–', 'icon' => 'fa-tag'],
            //         ['label' => 'Merek', 'value' => $report->merk_barang ?? '–', 'icon' => 'fa-copyright'],
            //         ['label' => 'Warna', 'value' => $report->warna_barang ?? '–', 'icon' => 'fa-palette'],
            //     ],
            //     'hewan' => [
            //         ['label' => 'Jenis/Ras', 'value' => $report->ras ?? '–', 'icon' => 'fa-paw'],
            //         ['label' => 'Warna Bulu', 'value' => $report->warna ?? '–', 'icon' => 'fa-palette'],
            //         ['label' => 'Usia', 'value' => $report->umur ? $report->umur . ' th' : '–', 'icon' => 'fa-hourglass-half'],
            //     ],
            //     default => [],
            // },
        ];
    }

    private function getGridInfo($type, $report)
    {
        return match (strtolower($type)) {
            'orang' => [
                ['label' => 'Gender', 'value' => $report->jenis_kelamin, 'icon' => 'fa-venus-mars'],
                ['label' => 'Usia', 'value' => $report->umur ? $report->umur . ' Thn' : '–', 'icon' => 'fa-user-clock'],
                ['label' => 'Tinggi', 'value' => ($report->ciri_ciri['Tinggi Badan'] ?? '–') . ' cm', 'icon' => 'fa-arrows-up-down'],
            ],
            'barang' => [
                ['label' => 'Jenis', 'value' => $report->jenis_barang ?? '–', 'icon' => 'fa-tag'],
                ['label' => 'Merek', 'value' => $report->merk_barang ?? '–', 'icon' => 'fa-copyright'],
                ['label' => 'Warna', 'value' => $report->warna_barang ?? '–', 'icon' => 'fa-palette'],
            ],
            'hewan' => [
                ['label' => 'Jenis/Ras', 'value' => $report->ras ?? '–', 'icon' => 'fa-paw'],
                ['label' => 'Warna', 'value' => $report->warna ?? '–', 'icon' => 'fa-palette'],
                ['label' => 'Usia', 'value' => $report->umur ? $report->umur . ' th' : '–', 'icon' => 'fa-hourglass-half'],
            ],
            default => [],
        };
    }

    public function getListeners()
    {
        return [
            "echo:report-found.{$this->reportId},.report.created" => 'handleNewReport',
            'reportCreated' => 'handleNewReport'
        ];
    }


    public function handleNewReport($event = null)
    {
        // ambil data fresh dari DB (AMAN)
        $this->riwayatPenemuan = LaporanDitemukan::with('user')
            ->where('foundable_id', $this->data['raw']->id)
            ->where('foundable_type', get_class($this->data['raw']))
            ->latest()
            ->get();
    }

    public function refreshFoundReports(): void
    {
        $this->handleNewReport();
    }

    public function render()
    {
        return view('livewire.detail-missing')
            ->layout('layouts.index')
            ->title($this->data['title'] . ' | InfoHilang');
    }
}
