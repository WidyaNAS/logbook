@extends('layouts.app')
@section('title', 'Logbook Saya')

@section('content')
<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-semibold text-gray-800">Logbook Saya</h1>
            <p class="text-sm text-gray-500 mt-1">Riwayat laporan kegiatan harian</p>
        </div>
        <a href="{{ route('staff.logbooks.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
            + Isi Logbook Hari Ini
        </a>
    </div>

    @if ($logbooks->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 p-12 text-center text-gray-400">
            <div class="text-4xl mb-3">📋</div>
            <p class="font-medium">Belum ada logbook</p>
            <p class="text-sm mt-1">Mulai isi logbook harian Anda sekarang</p>
        </div>
    @else
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Tanggal</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Kegiatan</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Diverifikasi</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($logbooks as $logbook)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium text-gray-800">
                                {{ $logbook->tanggal->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-5 py-3 text-gray-600">
                                {{ $logbook->details->count() }} kegiatan
                            </td>
                            <td class="px-5 py-3">
                                @if ($logbook->isVerified())
                                    <span class="bg-green-100 text-green-700 text-xs font-medium px-2.5 py-1 rounded-full">✅ Verified</span>
                                @else
                                    <span class="bg-blue-100 text-blue-700 text-xs font-medium px-2.5 py-1 rounded-full">📤 Submitted</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-gray-500 text-xs">
                                @if ($logbook->isVerified())
                                    {{ $logbook->verified_at->format('d/m/Y H:i') }}
                                    <br>oleh {{ $logbook->verifier->name ?? '-' }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('staff.logbooks.show', $logbook) }}"
                                    class="text-blue-600 hover:underline text-xs">Lihat</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $logbooks->links() }}</div>
    @endif
</div>
@endsection
