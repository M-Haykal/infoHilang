@extends('dashboard.layouts.index')
@section('title', 'Report Hoaks | InfoHilang Admin')
@section('content')
<div class="space-y-6">
    <div><h1 class="text-2xl font-bold text-dark">Laporan Penemuan Hoaks</h1><p class="text-sm text-netral-500">Tinjau laporan penemuan yang dilaporkan oleh pemilik laporan kehilangan.</p></div>
    <form class="flex gap-3" method="GET">
        <select name="status" class="border rounded px-3 py-2 text-sm"><option value="">Semua Status</option>@foreach(['pending','under_review','confirmed_hoax','not_hoax'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>@endforeach</select>
        <button class="bg-primary text-white px-4 py-2 rounded text-sm">Filter</button>
    </form>
    <div class="bg-white rounded-xl shadow-sm overflow-x-auto"><table class="w-full text-sm"><thead class="bg-netral-50"><tr><th class="text-left p-4">Pelapor</th><th class="text-left p-4">Alasan</th><th class="text-left p-4">Status</th><th class="text-left p-4">Aksi</th></tr></thead><tbody class="divide-y">@forelse($reports as $report)<tr><td class="p-4">{{ $report->reporter?->fullname ?? $report->reporter?->name }}</td><td class="p-4 max-w-md">{{ $report->reason }}</td><td class="p-4">{{ $report->status }}</td><td class="p-4"><form method="POST" action="{{ route('admin.report-hoaxes.review', $report) }}" class="flex gap-2">@csrf @method('PATCH')<select name="status" class="border rounded px-2 py-1 text-xs"><option value="under_review">Tinjau</option><option value="confirmed_hoax">Konfirmasi Hoaks</option><option value="not_hoax">Bukan Hoaks</option></select><button class="bg-primary text-white rounded px-3 py-1 text-xs">Simpan</button></form></td></tr>@empty<tr><td colspan="4" class="p-8 text-center text-netral-500">Belum ada laporan hoaks.</td></tr>@endforelse</tbody></table><div class="p-4">{{ $reports->links() }}</div></div>
</div>
@endsection
