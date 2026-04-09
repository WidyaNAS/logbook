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
        <a href="{{ route('verifier.logbooks.index') }}" class="text-sm text-blue-600 hover:underline">← Kembali</a>
    </div>

    {{-- Status --}}
    <div class="flex items-center gap-3 mb-5">
        @if ($logbook->isVerified())
            <span class="bg-green-100 text-green-700 font-medium text-sm px-3 py-1.5 rounded-full">✅ Sudah Diverifikasi</span>
            <span class="text-sm text-gray-500">{{ $logbook->verified_at->format('d/m/Y H:i') }}</span>
        @else
            <span class="bg-orange-100 text-orange-700 font-medium text-sm px-3 py-1.5 rounded-full">⏳ Menunggu Verifikasi</span>
        @endif
    </div>

    {{-- Info --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-4">
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-500 text-xs mb-0.5">Nama Staff</p>
                <p class="font-medium text-gray-800">{{ $logbook->user->name }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-xs mb-0.5">Disubmit pada</p>
                <p class="font-medium text-gray-800">{{ $logbook->submitted_at->format('d/m/Y H:i') }}</p>
            </div>
            @if ($logbook->catatan)
                <div class="col-span-2">
                    <p class="text-gray-500 text-xs mb-0.5">Catatan Staff</p>
                    <p class="text-gray-800">{{ $logbook->catatan }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Detail kegiatan --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-5">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-medium text-gray-700">Detail Kegiatan ({{ $logbook->details->count() }})</h2>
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
                        <td class="px-5 py-3 text-gray-600 whitespace-nowrap">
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

    {{-- Tombol Verifikasi --}}
    @if ($logbook->isSubmitted())
        <div class="bg-white border border-green-200 rounded-xl p-5">
            <p class="text-sm text-gray-700 mb-4">
                Dengan menekan tombol di bawah, Anda menyatakan sudah memeriksa dan menyetujui laporan ini.
                Tindakan ini tidak dapat dibatalkan.
            </p>
            <form method="POST" action="{{ route('verifier.logbooks.verify', $logbook) }}"
                onsubmit="return confirm('Konfirmasi verifikasi logbook ini?')">
                @csrf
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-2.5 rounded-lg text-sm transition">
                    ✅ Verifikasi Logbook Ini
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
