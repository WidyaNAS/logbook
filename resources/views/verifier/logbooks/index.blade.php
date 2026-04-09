@extends('layouts.app')
@section('title', 'Verifikasi Logbook')

@section('content')
<div>
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-800">Verifikasi Logbook</h1>
        <p class="text-sm text-gray-500 mt-1">Logbook staff yang menjadi tanggung jawab Anda</p>
    </div>

    {{-- Tab --}}
    <div class="flex gap-1 mb-5 bg-gray-100 p-1 rounded-lg w-fit">
        <a href="{{ route('verifier.logbooks.index', ['status' => 'submitted']) }}"
            class="px-4 py-1.5 text-sm rounded-md font-medium transition
                {{ $status === 'submitted' ? 'bg-white shadow text-blue-700' : 'text-gray-600 hover:text-gray-800' }}">
            Belum Diverifikasi
            @if ($countSubmitted > 0)
                <span class="ml-1.5 bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full">{{ $countSubmitted }}</span>
            @endif
        </a>
        <a href="{{ route('verifier.logbooks.index', ['status' => 'verified']) }}"
            class="px-4 py-1.5 text-sm rounded-md font-medium transition
                {{ $status === 'verified' ? 'bg-white shadow text-green-700' : 'text-gray-600 hover:text-gray-800' }}">
            Sudah Diverifikasi ({{ $countVerified }})
        </a>
    </div>

    @if ($logbooks->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 p-12 text-center text-gray-400">
            <div class="text-4xl mb-3">{{ $status === 'submitted' ? '🎉' : '📋' }}</div>
            <p class="font-medium">{{ $status === 'submitted' ? 'Semua logbook sudah diverifikasi!' : 'Belum ada logbook terverifikasi' }}</p>
        </div>
    @else
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Staff</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Tanggal</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Kegiatan</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Disubmit</th>
                        @if ($status === 'verified')
                            <th class="text-left px-5 py-3 font-medium text-gray-600">Diverifikasi</th>
                        @endif
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($logbooks as $logbook)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium text-gray-800">{{ $logbook->user->name }}</td>
                            <td class="px-5 py-3 text-gray-600">{{ $logbook->tanggal->format('d/m/Y') }}</td>
                            <td class="px-5 py-3 text-gray-600">{{ $logbook->details->count() }} kegiatan</td>
                            <td class="px-5 py-3 text-gray-500 text-xs">
                                {{ $logbook->submitted_at->format('d/m/Y H:i') }}
                            </td>
                            @if ($status === 'verified')
                                <td class="px-5 py-3 text-gray-500 text-xs">
                                    {{ $logbook->verified_at->format('d/m/Y H:i') }}
                                </td>
                            @endif
                            <td class="px-5 py-3 text-right flex items-center gap-2 justify-end">
                                <a href="{{ route('verifier.logbooks.show', $logbook) }}"
                                    class="text-blue-600 hover:underline text-xs">Lihat</a>
                                @if ($status === 'submitted')
                                    <form method="POST" action="{{ route('verifier.logbooks.verify', $logbook) }}"
                                        onsubmit="return confirm('Verifikasi logbook {{ $logbook->user->name }} tanggal {{ $logbook->tanggal->format(\'d/m/Y\') }}?')">
                                        @csrf
                                        <button type="submit"
                                            class="bg-green-600 hover:bg-green-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition">
                                            ✅ Verifikasi
                                        </button>
                                    </form>
                                @endif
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
