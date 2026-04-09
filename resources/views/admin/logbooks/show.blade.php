@extends('layouts.app')
@section('title', 'Detail Logbook')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-semibold text-gray-800">Detail Logbook</h1>
            <p class="text-sm text-gray-500 mt-1">
                {{ $logbook->user->name }} — {{ $logbook->tanggal->translatedFormat('l, d F Y') }}
            </p>
        </div>
        <a href="{{ route('admin.logbooks.index') }}" class="text-sm text-blue-600 hover:underline">← Kembali</a>
    </div>

    {{-- Status --}}
    <div class="flex items-center gap-3 mb-5">
        @if ($logbook->isVerified())
            <span class="bg-green-100 text-green-700 font-medium text-sm px-3 py-1.5 rounded-full">✅ Verified</span>
            <span class="text-sm text-gray-500">
                oleh <strong>{{ $logbook->verifier->name ?? '—' }}</strong>
                pada {{ $logbook->verified_at->format('d/m/Y H:i') }}
            </span>
        @else
            <span class="bg-blue-100 text-blue-700 font-medium text-sm px-3 py-1.5 rounded-full">📤 Submitted</span>
            <span class="text-sm text-gray-500">Menunggu verifikasi</span>
        @endif
    </div>

    {{-- Info --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-4">
        <div class="grid grid-cols-3 gap-4 text-sm">
            <div>
                <p class="text-gray-500 text-xs mb-0.5">Staff</p>
                <p class="font-medium text-gray-800">{{ $logbook->user->name }}</p>
                <p class="text-gray-400 text-xs">{{ $logbook->user->email }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-xs mb-0.5">Disubmit pada</p>
                <p class="font-medium text-gray-800">{{ $logbook->submitted_at->format('d/m/Y H:i') }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-xs mb-0.5">Jumlah Kegiatan</p>
                <p class="font-medium text-gray-800">{{ $logbook->details->count() }} kegiatan</p>
            </div>
            @if ($logbook->catatan)
                <div class="col-span-3">
                    <p class="text-gray-500 text-xs mb-0.5">Catatan</p>
                    <p class="text-gray-800">{{ $logbook->catatan }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Detail kegiatan --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-medium text-gray-700">Detail Kegiatan</h2>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-gray-600 w-32">Waktu</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Kegiatan</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Output</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach ($logbook->details as $detail)
                    <tr>
                        <td class="px-5 py-3 text-gray-600 whitespace-nowrap font-mono text-xs">
                            {{ \Carbon\Carbon::createFromFormat('H:i:s', $detail->jam_mulai)->format('H:i') }}
                            –
                            {{ \Carbon\Carbon::createFromFormat('H:i:s', $detail->jam_selesai)->format('H:i') }}
                        </td>
                        <td class="px-5 py-3 text-gray-800">{{ $detail->kegiatan }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $detail->output ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
