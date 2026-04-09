@extends('layouts.app')
@section('title', 'Penugasan Staff')

@section('content')
<div>
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-800">Penugasan Staff ke Penanggung Jawab</h1>
        <p class="text-sm text-gray-500 mt-1">Tentukan penanggung jawab untuk setiap staff</p>
    </div>

    <div class="grid grid-cols-2 gap-6">
        {{-- Form penugasan baru --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="font-medium text-gray-700 mb-4">Tambah Penugasan</h2>
            <form method="POST" action="{{ route('admin.assignments.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Staff *</label>
                    <select name="staff_id" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Staff --</option>
                        @foreach ($staff as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Penanggung Jawab *</label>
                    <select name="verifier_id" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Penanggung Jawab --</option>
                        @foreach ($verifiers as $v)
                            <option value="{{ $v->id }}">{{ $v->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded-lg text-sm transition">
                    Simpan Penugasan
                </button>
            </form>
        </div>

        {{-- Daftar penugasan --}}
        <div>
            <h2 class="font-medium text-gray-700 mb-3">Daftar Penugasan ({{ $assignments->count() }})</h2>
            @if ($assignments->isEmpty())
                <div class="bg-white rounded-xl border border-gray-200 p-8 text-center text-gray-400 text-sm">
                    Belum ada penugasan
                </div>
            @else
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="text-left px-4 py-3 font-medium text-gray-600">Staff</th>
                                <th class="text-left px-4 py-3 font-medium text-gray-600">Penanggung Jawab</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($assignments as $assignment)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-gray-800">{{ $assignment->staff->name }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $assignment->verifier->name }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <form method="POST" action="{{ route('admin.assignments.destroy', $assignment) }}"
                                            onsubmit="return confirm('Hapus penugasan ini?')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-500 hover:underline text-xs">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
