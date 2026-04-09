@extends('layouts.app')
@section('title', 'Dashboard Staff')

@section('content')
@php
    $userId       = auth()->id();
    $totalLogbook = \App\Models\Logbook::where('user_id', $userId)->count();
    $belumVerif   = \App\Models\Logbook::where('user_id', $userId)->where('status', 'submitted')->count();
    $sudahVerif   = \App\Models\Logbook::where('user_id', $userId)->where('status', 'verified')->count();
    $sudahHariIni = \App\Models\Logbook::where('user_id', $userId)->where('tanggal', today())->exists();
    $recent       = \App\Models\Logbook::where('user_id', $userId)->with('details','verifier')->latest('tanggal')->take(5)->get();
@endphp

<div>
    <div class="mb-7">
        <h1 class="text-xl font-semibold text-gray-800">Dashboard</h1>
        <p class="text-sm text-gray-500 mt-1">Selamat datang, {{ auth()->user()->name }} 👋 — {{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    {{-- CTA hari ini --}}
    @if (!$sudahHariIni)
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 mb-6 flex items-center justify-between">
            <div>
                <p class="font-medium text-blue-800">Anda belum mengisi logbook hari ini</p>
                <p class="text-sm text-blue-600 mt-0.5">Isi sekarang sebelum akhir hari</p>
            </div>
            <a href="{{ route('staff.logbooks.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm px-5 py-2.5 rounded-lg transition whitespace-nowrap">
                + Isi Logbook
            </a>
        </div>
    @else
        <div class="bg-green-50 border border-green-200 rounded-xl p-5 mb-6">
            <p class="font-medium text-green-800">✅ Logbook hari ini sudah diisi</p>
        </div>
    @endif

    {{-- Statistik --}}
    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5 text-center">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Logbook</p>
            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalLogbook }}</p>
        </div>
        <div class="bg-white rounded-xl border border-orange-200 bg-orange-50 p-5 text-center">
            <p class="text-xs font-medium text-orange-500 uppercase tracking-wide">Menunggu Verifikasi</p>
            <p class="text-3xl font-bold text-orange-700 mt-1">{{ $belumVerif }}</p>
        </div>
        <div class="bg-white rounded-xl border border-green-200 bg-green-50 p-5 text-center">
            <p class="text-xs font-medium text-green-500 uppercase tracking-wide">Sudah Diverifikasi</p>
            <p class="text-3xl font-bold text-green-700 mt-1">{{ $sudahVerif }}</p>
        </div>
    </div>

    {{-- Riwayat terbaru --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-medium text-gray-700">Logbook Terbaru</h2>
            <a href="{{ route('staff.logbooks.index') }}" class="text-xs text-blue-600 hover:underline">Lihat semua →</a>
        </div>
        @if ($recent->isEmpty())
            <p class="text-sm text-gray-400 text-center py-8">Belum ada logbook</p>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Tanggal</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Kegiatan</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($recent as $logbook)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium text-gray-800">{{ $logbook->tanggal->format('d/m/Y') }}</td>
                            <td class="px-5 py-3 text-gray-600">{{ $logbook->details->count() }} kegiatan</td>
                            <td class="px-5 py-3">
                                @if ($logbook->isVerified())
                                    <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full font-medium">✅ Verified</span>
                                @else
                                    <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full font-medium">📤 Submitted</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('staff.logbooks.show', $logbook) }}" class="text-blue-600 hover:underline text-xs">Lihat</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
