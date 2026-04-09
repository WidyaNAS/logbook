@extends('layouts.app')
@section('title', 'Audit Log')

@section('content')
<div>
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-800">Audit Log Aktivitas</h1>
        <p class="text-sm text-gray-500 mt-1">Rekam jejak seluruh tindakan di sistem</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Waktu</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">User</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Aksi</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Keterangan</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($logs as $log)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-gray-500 text-xs whitespace-nowrap">
                            {{ $log->created_at->format('d/m/Y H:i:s') }}
                        </td>
                        <td class="px-5 py-3 text-gray-800">
                            {{ $log->user->name }}<br>
                            <span class="text-xs text-gray-400">{{ $log->user->role }}</span>
                        </td>
                        <td class="px-5 py-3">
                            <span class="font-mono text-xs px-2 py-1 rounded
                                {{ str_contains($log->action, 'VERIFY') ? 'bg-green-100 text-green-700' : '' }}
                                {{ str_contains($log->action, 'CREATE') ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ str_contains($log->action, 'DELETE') ? 'bg-red-100 text-red-700' : '' }}
                                {{ str_contains($log->action, 'UPDATE') ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ str_contains($log->action, 'ASSIGN') ? 'bg-purple-100 text-purple-700' : '' }}
                            ">{{ $log->action }}</span>
                        </td>
                        <td class="px-5 py-3 text-gray-600">{{ $log->description }}</td>
                        <td class="px-5 py-3 text-gray-400 text-xs font-mono">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-gray-400">Belum ada log aktivitas</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
</div>
@endsection
