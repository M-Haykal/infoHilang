<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportHoax extends Model
{
    use HasFactory;

    protected $fillable = ['laporan_ditemukan_id', 'reported_by_user_id', 'reason', 'evidence', 'status', 'reviewed_by_user_id', 'reviewed_at'];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function laporanDitemukan() { return $this->belongsTo(LaporanDitemukan::class); }
    public function reporter() { return $this->belongsTo(User::class, 'reported_by_user_id'); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewed_by_user_id'); }
}
