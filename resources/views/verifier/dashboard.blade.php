@extends('layouts.app')
@section('title', 'Dashboard Verifier')

@section('content')
@php
    $userId      = auth()->id();
    $belumVerif  = \App\Models\Logbook::forVerifier($userId)->where('status','submitted')->count();
    $sudahVerif  = \App\Models\Logbook::forVerifier($userId)->where('status','verified')->count();
    $totalStaff  = \App\Models\StaffAssignment::where('verifier_id', $userId)->count();
    $pending     = \App\Models\Logbook::forVerifier($userId)
                    ->where('status','submitted')
                    ->with('user')
                    ->latest('submitted_at')
                    ->take(8)
                    ->get();
@endphp

<div>
    <div class="mb-7">
        <h1 class="text-xl font-semibold text-gray-800">Dashboard</h1>
        <p class="text-sm text-gray-500 mt-1">Selamat datang, {{ auth()->user()->name }} 👋</p>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5 text-center">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Staff Tanggung Jawab</p>
            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalStaff }}</p>
        </div>
        <div class="bg-white rounded-xl border border-orange-200 bg-orange-50 p-5 text-center">
            <p class="text-xs font-medium text-orange-500 uppercase tracking-wide">Perlu Diverifikasi</p>
            <p class="text-3xl font-bold text-orange-700 mt-1">{{ $belumVerif }}</p>
        </div>
        <div class="bg-white rounded-xl border border-green-200 bg-green-50 p-5 text-center">
            <p class="text-xs font-medium text-green-500 uppercase tracking-wide">Sudah Diverifikasi</p>
            <p class="text-3xl font-bold text-green-700 mt-1">{{ $sudahVerif }}</p>
        </div>
    </div>

    {{-- Logbook menunggu --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <h2 class="font-medium text-gray-700">Menunggu Verifikasi</h2>
                @if ($belumVerif > 0)
                    <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $belumVerif }}</span>
                @endif
            </div>
            <a href="{{ route('verifier.logbooks.index') }}" class="text-xs text-blue-600 hover:underline">Lihat semua →</a>
        </div>

        @if ($pending->isEmpty())
            <div class="py-10 text-center">
                <div class="text-3xl mb-2">🎉</div>
                <p class="text-sm font-medium text-gray-600">Semua logbook sudah diverifikasi</p>
                <p class="text-xs text-gray-400 mt-1">Tidak ada logbook yang menunggu</p>
            </div>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Staff</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Tanggal</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Disubmit</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($pending as $logbook)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium text-gray-800">{{ $logbook->user->name }}</td>
                            <td class="px-5 py-3 text-gray-600">{{ $logbook->tanggal->format('d/m/Y') }}</td>
                            <td class="px-5 py-3 text-gray-500 text-xs">{{ $logbook->submitted_at->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-3 text-right flex items-center gap-2 justify-end">
                                <a href="{{ route('verifier.logbooks.show', $logbook) }}"
                                    class="text-blue-600 hover:underline text-xs">Lihat</a>
                                <form method="POST" action="{{ route('verifier.logbooks.verify', $logbook) }}"
                                    onsubmit="return confirm('Verifikasi logbook ini?')">
                                    @csrf
                                    <button type="submit"
                                        class="bg-green-600 hover:bg-green-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                        ✅ Verifikasi
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
