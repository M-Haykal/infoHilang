<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LaporanDitemukan extends Model
{
    use HasFactory;

    protected $table = 'laporan_ditemukans';

    protected $fillable = [
        'nama_penemu',
        'kontak_penemu',
        'keterangan',
        'lokasi_ditemukan',
        'latitude',
        'longitude',
        'tanggal_ditemukan',
        'bukti_ditemukan',
        'user_id',
        'foundable_id',
        'foundable_type',
        'is_confirmed'
    ];

    protected $casts = [
        'bukti_ditemukan' => 'array'
    ];

    public function foundable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getNamaPengirimAttribute()
    {
        return $this->user?->name ?? 'Anonim';
    }

    public function getLinkBuktiAttribute(): string
    {
        $bukti = $this->bukti_ditemukan;
        $path = is_array($bukti) ? ($bukti[0] ?? null) : $bukti;

        return $path ? asset('storage/' . $path) : '#';
    }

    // protected static function boot()
    // {
    //     parent::boot();

    //     static::creating(function ($report) {

    //         $base = $report->nama_penemu
    //             ? $report->nama_penemu
    //             : 'laporan-ditemukan';

    //         $report->slug = Str::slug($base . '-' . now()->timestamp);
    //     });
    // }
}
