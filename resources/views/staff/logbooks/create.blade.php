@extends('layouts.app')
@section('title', 'Isi Logbook Harian')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-semibold text-gray-800">Isi Logbook Harian</h1>
            <p class="text-sm text-gray-500 mt-1">Data yang sudah disubmit tidak dapat diubah</p>
        </div>
        <a href="{{ route('staff.logbooks.index') }}" class="text-sm text-blue-600 hover:underline">← Kembali</a>
    </div>

    @if ($existing)
        <div class="bg-yellow-50 border border-yellow-300 text-yellow-800 text-sm rounded-lg px-4 py-3 mb-6">
            ⚠️ Logbook untuk hari ini sudah ada. Pilih tanggal lain.
        </div>
    @endif

    <form method="POST" action="{{ route('staff.logbooks.store') }}" x-data="logbookForm()">
        @csrf

        {{-- Header --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 mb-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', $today) }}" required
                        max="{{ now()->toDateString() }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                               @error('tanggal') border-red-400 @enderror">
                    @error('tanggal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Staff</label>
                    <input type="text" value="{{ auth()->user()->name }}" disabled
                        class="w-full border border-gray-200 bg-gray-50 rounded-lg px-3 py-2 text-sm text-gray-500">
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (opsional)</label>
                <textarea name="catatan" rows="2" placeholder="Catatan tambahan hari ini..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('catatan') }}</textarea>
            </div>
        </div>

        {{-- Detail Kegiatan --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 mb-4">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-medium text-gray-700">Detail Kegiatan</h2>
                <button type="button" @click="addRow()"
                    class="text-sm bg-blue-50 hover:bg-blue-100 text-blue-700 font-medium px-3 py-1.5 rounded-lg transition">
                    + Tambah Kegiatan
                </button>
            </div>

            @error('details') <p class="text-red-500 text-xs mb-3">{{ $message }}</p> @enderror

            <div class="space-y-3">
                <template x-for="(row, i) in rows" :key="row.id">
                    <div class="border border-gray-200 rounded-lg p-4 relative">
                        <button type="button" @click="removeRow(i)" x-show="rows.length > 1"
                            class="absolute top-3 right-3 text-gray-400 hover:text-red-500 text-lg leading-none">×</button>

                        <div class="grid grid-cols-2 gap-3 mb-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Jam Mulai *</label>
                                <input type="time" :name="`details[${i}][jam_mulai]`" x-model="row.jam_mulai" required
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Jam Selesai *</label>
                                <input type="time" :name="`details[${i}][jam_selesai]`" x-model="row.jam_selesai" required
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Kegiatan *</label>
                            <input type="text" :name="`details[${i}][kegiatan]`" x-model="row.kegiatan"
                                placeholder="Deskripsikan kegiatan yang dilakukan..." required
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Output / Hasil</label>
                            <input type="text" :name="`details[${i}][output]`" x-model="row.output"
                                placeholder="Hasil atau output yang dihasilkan..."
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Confirm & Submit --}}
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-4">
            <p class="text-sm text-amber-800">
                ⚠️ <strong>Perhatian:</strong> Setelah klik <em>Submit Logbook</em>, data tidak dapat diubah atau dihapus.
                Pastikan semua informasi sudah benar.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg text-sm transition">
                📤 Submit Logbook
            </button>
            <a href="{{ route('staff.logbooks.index') }}"
                class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
        </div>
    </form>
</div>

<script>
function logbookForm() {
    return {
        rows: [{ id: Date.now(), jam_mulai: '', jam_selesai: '', kegiatan: '', output: '' }],
        addRow() {
            this.rows.push({ id: Date.now(), jam_mulai: '', jam_selesai: '', kegiatan: '', output: '' });
        },
        removeRow(index) {
            if (this.rows.length > 1) this.rows.splice(index, 1);
        }
    }
}
</script>
@endsection
