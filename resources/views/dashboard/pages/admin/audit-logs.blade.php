@extends('dashboard.layouts.index')

@section('title', 'Audit Log | InfoHilang Admin')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-dark">Audit Log</h1>
            <p class="text-sm text-netral-500 mt-1">Riwayat perubahan dan tindakan penting dalam sistem.</p>
        </div>

        <form method="GET" class="bg-white rounded-xl shadow-sm p-5 flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-sm text-netral-600 mb-1">Tindakan</label>
                <select name="action" class="border rounded px-3 py-2 text-sm">
                    <option value="">Semua tindakan</option>
                    @foreach ($actions as $action)
                        <option value="{{ $action }}" @selected(request('action') === $action)>{{ $action }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm text-netral-600 mb-1">Dari</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}"
                    class="border rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm text-netral-600 mb-1">Sampai</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}"
                    class="border rounded px-3 py-2 text-sm">
            </div>
            <button class="bg-primary text-white px-4 py-2 rounded text-sm">Filter</button>
            <a href="{{ route('admin.audit-logs') }}"
                class="bg-netral-200 text-netral-700 px-4 py-2 rounded text-sm">Reset</a>
        </form>

        <div class="bg-white rounded-xl shadow-sm overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-netral-50 border-b">
                    <tr>
                        <th class="text-left px-4 py-3">Waktu</th>
                        <th class="text-left px-4 py-3">User</th>
                        <th class="text-left px-4 py-3">Tindakan</th>
                        <th class="text-left px-4 py-3">Perubahan</th>
                        <th class="text-left px-4 py-3">Objek</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($logs as $log)
                        <tr>
                            <td class="px-4 py-3 text-netral-500">{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3">{{ $log->user?->fullname ?? ($log->user?->name ?? 'System') }}</td>
                            <td class="px-4 py-3 font-medium">{{ $log->action }}</td>
                            <td class="px-4 py-3">{{ $log->old_value ?? '-' }} → {{ $log->new_value ?? '-' }}</td>
                            <td class="px-4 py-3 text-xs text-netral-500">{{ class_basename($log->auditable_type) }}
                                #{{ $log->auditable_id ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-netral-500">Belum ada audit log.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4">{{ $logs->links() }}</div>
        </div>
    </div>
@endsection
