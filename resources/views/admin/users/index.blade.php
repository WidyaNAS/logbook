@extends('layouts.app')
@section('title', 'Manajemen User')

@section('content')
<div>
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-semibold text-gray-800">Manajemen User</h1>
        <a href="{{ route('admin.users.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
            + Tambah User
        </a>
    </div>

    {{-- Staff --}}
    <h2 class="font-medium text-gray-700 mb-3">Staff ({{ $staff->count() }})</h2>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-7">
        @if ($staff->isEmpty())
            <p class="text-sm text-gray-400 text-center py-8">Belum ada staff</p>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Nama</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Email</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($staff as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium text-gray-800">{{ $user->name }}</td>
                            <td class="px-5 py-3 text-gray-600">{{ $user->email }}</td>
                            <td class="px-5 py-3">
                                <span class="text-xs px-2 py-1 rounded-full font-medium
                                    {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right flex gap-3 justify-end">
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600 hover:underline text-xs">Edit</a>
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                    onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:underline text-xs">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{-- Verifier --}}
    <h2 class="font-medium text-gray-700 mb-3">Penanggung Jawab / Verifier ({{ $verifiers->count() }})</h2>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @if ($verifiers->isEmpty())
            <p class="text-sm text-gray-400 text-center py-8">Belum ada verifier</p>
        @else
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Nama</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Email</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($verifiers as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium text-gray-800">{{ $user->name }}</td>
                            <td class="px-5 py-3 text-gray-600">{{ $user->email }}</td>
                            <td class="px-5 py-3">
                                <span class="text-xs px-2 py-1 rounded-full font-medium
                                    {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right flex gap-3 justify-end">
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600 hover:underline text-xs">Edit</a>
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                    onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:underline text-xs">Hapus</button>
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
