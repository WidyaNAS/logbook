@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
@php
    $totalStaff    = \App\Models\User::where('role', 'staff')->count();
    $totalVerifier = \App\Models\User::where('role', 'verifier')->count();
    $totalLogbook  = \App\Models\Logbook::count();
    $belumVerif    = \App\Models\Logbook::where('status', 'submitted')->count();
    $sudahVerif    = \App\Models\Logbook::where('status', 'verified')->count();
    $recentLogs    = \App\Models\Logbook::with('user')->latest('submitted_at')->take(8)->get();
@endphp

<div>
    <div class="mb-7">
        <h1 class="text-xl font-semibold text-gray-800">Dashboard Admin</h1>
        <p class="text-sm text-gray-500 mt-1">Selamat datang, {{ auth()->user()->name }} 👋</p>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-2 gap-4 mb-8 lg:grid-cols-4">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Staff</p>
            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalStaff }}</p>
            <a href="{{ route('admin.users.index') }}" class="text-xs text-blue-600 hover:underline mt-2 inline-block">Kelola →</a>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Verifier</p>
            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalVerifier }}</p>
            <a href="{{ route('admin.users.index') }}" class="text-xs text-blue-600 hover:underline mt-2 inline-block">Kelola →</a>
        </div>
        <div class="bg-white rounded-xl border border-orange-200 p-5 bg-orange-50">
            <p class="text-xs font-medium text-orange-600 uppercase tracking-wide">Belum Diverifikasi</p>
            <p class="text-3xl font-bold text-orange-700 mt-1">{{ $belumVerif }}</p>
            <a href="{{ route('admin.logbooks.index', ['status' => 'submitted']) }}" class="text-xs text-orange-600 hover:underline mt-2 inline-block">Lihat →</a>
        </div>
        <div class="bg-white rounded-xl border border-green-200 p-5 bg-green-50">
            <p class="text-xs font-medium text-green-600 uppercase tracking-wide">Sudah Diverifikasi</p>
            <p class="text-3xl font-bold text-green-700 mt-1">{{ $sudahVerif }}</p>
            <a href="{{ route('admin.logbooks.index', ['status' => 'verified']) }}" class="text-xs text-green-600 hover:underline mt-2 inline-block">Lihat →</a>
        </div>
    </div>

    {{-- Logbook terbaru --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-medium text-gray-700">Logbook Terbaru</h2>
            <a href="{{ route('admin.logbooks.index') }}" class="text-xs text-blue-600 hover:underline">Lihat semua →</a>
        </div>
        @if ($recentLogs->isEmpty())
            <p class="text-sm text-gray-400 text-center py-8">Belum ada logbook masuk</p>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Staff</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Tanggal</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Disubmit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($recentLogs as $log)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium text-gray-800">{{ $log->user->name }}</td>
                            <td class="px-5 py-3 text-gray-600">{{ $log->tanggal->format('d/m/Y') }}</td>
                            <td class="px-5 py-3">
                                @if ($log->isVerified())
                                    <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full font-medium">Verified</span>
                                @else
                                    <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full font-medium">Submitted</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-gray-500 text-xs">{{ $log->submitted_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
