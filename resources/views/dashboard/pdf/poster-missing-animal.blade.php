<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Poster Hewan Hilang</title>
    <style>
        @page { size: A4; margin: 0; } * { box-sizing: border-box; }
        body { margin: 0; color: #111827; font-family: Georgia, 'Times New Roman', serif; }
        .poster { min-height: 297mm; padding: 10mm; border: 5px solid #dc2626; }
        .banner { background: #f00000; color: #fff; text-align: center; font: 700 52px Arial, sans-serif; letter-spacing: 8px; padding: 12px 5px; border: 4px solid #dc2626; }
        .status { display: inline-block; margin: 10px 0; padding: 5px 18px; border: 2px solid #f59e0b; color: #92400e; font: 700 14px Arial, sans-serif; text-transform: uppercase; }
        .id { color: #64748b; font: 12px Arial, sans-serif; margin-left: 8px; }
        .main { display: table; width: 100%; table-layout: fixed; }
        .details, .photo { display: table-cell; vertical-align: top; }
        .details { width: 58%; padding-right: 14px; }
        .photo { width: 42%; height: 255px; border: 1px solid #777; text-align: center; vertical-align: middle; color: #64748b; font: 16px Arial, sans-serif; }
        .photo img { width: 100%; height: 100%; object-fit: cover; }
        .row { border-bottom: 1px solid #bdbdbd; padding: 7px 0; }
        .label { display: block; color: #475569; font: 700 11px Arial, sans-serif; text-transform: uppercase; letter-spacing: 1px; }
        .value { display: block; font-size: 17px; font-weight: 700; margin-top: 3px; }
        .characteristics, .notice { margin-top: 12px; border: 2px solid #dc2626; padding: 10px; background: #fffafa; }
        .characteristics .value { font-size: 13px; font-weight: 400; line-height: 1.5; }
        .description { margin-top: 12px; border: 1px solid #999; min-height: 82px; padding: 10px; font-size: 13px; line-height: 1.4; }
        .contact-title { color: #dc2626; font: 700 18px Arial, sans-serif; text-align: center; }
        .contact { margin-top: 6px; font-size: 13px; line-height: 1.5; }
        .footer { margin-top: 18px; border-top: 2px solid #dc2626; padding-top: 8px; color: #b91c1c; text-align: center; font: 700 13px Arial, sans-serif; }
    </style>
</head>
<body>
<div class="poster">
    <div class="banner">MISSING</div>
    <div><span class="status">{{ $hewan->status }}</span><span class="id">ID: {{ $hewan->slug }}</span></div>
    <div class="main">
        <div class="details">
            <div class="row"><span class="label">Nama Hewan</span><span class="value">{{ $hewan->nama_hewan }}</span></div>
            <div class="row"><span class="label">Jenis / Ras</span><span class="value">{{ $hewan->jenis_hewan ?? '-' }} / {{ $hewan->ras ?? '-' }}</span></div>
            <div class="row"><span class="label">Jenis Kelamin</span><span class="value">{{ $hewan->jenis_kelamin ?? '-' }}</span></div>
            <div class="row"><span class="label">Warna</span><span class="value">{{ $hewan->warna ?? '-' }}</span></div>
            <div class="row"><span class="label">Dilaporkan</span><span class="value">{{ optional($hewan->created_at)->format('d M Y') }}</span></div>
            <div class="row"><span class="label">Lokasi Terakhir</span><span class="value">{{ $hewan->lokasi_terakhir_dilihat ?? '-' }}</span></div>
        </div>
        <div class="photo">
            @if (!empty($hewan->foto[0]) && file_exists(public_path('storage/' . $hewan->foto[0])))
                <img src="{{ public_path('storage/' . $hewan->foto[0]) }}" alt="Foto {{ $hewan->nama_hewan }}">
            @else
                Foto Terbaru
            @endif
        </div>
    </div>
    <div class="characteristics"><span class="label">Ciri-ciri Khusus</span><span class="value">{{ is_array($hewan->ciri_ciri) ? collect($hewan->ciri_ciri)->map(fn($v, $k) => "$k: $v")->implode(', ') : ($hewan->ciri_ciri ?: 'Tidak ada ciri-ciri tambahan.') }}</span></div>
    <div class="description"><span class="label">Informasi Tambahan</span>{{ strip_tags($hewan->deskripsi_hewan ?? 'Tidak ada informasi tambahan.') }}</div>
    <div class="notice"><div class="contact-title">JIKA MEMILIKI INFORMASI, SILAKAN HUBUNGI:</div><div class="contact">{{ is_array($hewan->kontak) ? collect($hewan->kontak)->map(fn($v, $k) => "$k: $v")->implode(' | ') : ($hewan->kontak ?: 'Hubungi pemilik melalui platform InfoHilang.') }}</div></div>
    <div class="footer">BANTU SEBARKAN INFORMASI INI &mdash; INFOHILANG</div>
</div>
</body>
</html>
