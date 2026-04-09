@extends('layouts.app')
@section('title', 'Rekap Logbook')

@section('content')
<div>
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-800">Rekap Logbook Semua Staff</h1>
        <p class="text-sm text-gray-500 mt-1">Pantau seluruh logbook yang masuk</p>
    </div>

    {{-- Filter --}}
    <form method="GET" class="bg-white rounded-xl border border-gray-200 p-4 mb-5 flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Staff</label>
            <select name="staff_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="">Semua Staff</option>
                @foreach ($staffList as $s)
                    <option value="{{ $s->id }}" {{ request('staff_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
            <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="">Semua</option>
                <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Submitted</option>
                <option value="verified"  {{ request('status') === 'verified'  ? 'selected' : '' }}>Verified</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Dari</label>
            <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Sampai</label>
            <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
        </div>
        <button type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
            Filter
        </button>
        <a href="{{ route('admin.logbooks.index') }}" class="text-sm text-gray-500 hover:underline self-center">Reset</a>
    </form>

    @if ($logbooks->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 p-12 text-center text-gray-400">
            <p>Tidak ada data logbook</p>
        </div>
    @else
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Staff</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Tanggal</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Kegiatan</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Verifier</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($logbooks as $logbook)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium text-gray-800">{{ $logbook->user->name }}</td>
                            <td class="px-5 py-3 text-gray-600">{{ $logbook->tanggal->format('d/m/Y') }}</td>
                            <td class="px-5 py-3 text-gray-600">{{ $logbook->details->count() }} kegiatan</td>
                            <td class="px-5 py-3">
                                @if ($logbook->isVerified())
                                    <span class="bg-green-100 text-green-700 text-xs font-medium px-2 py-1 rounded-full">Verified</span>
                                @else
                                    <span class="bg-blue-100 text-blue-700 text-xs font-medium px-2 py-1 rounded-full">Submitted</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-gray-500 text-xs">
                                {{ $logbook->verifier?->name ?? '—' }}
                            </td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('admin.logbooks.show', $logbook) }}"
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
