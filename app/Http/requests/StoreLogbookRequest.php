<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLogbookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isStaff();
    }

    public function rules(): array
    {
        return [
            'tanggal'               => [
                'required', 'date',
                // Tidak boleh duplikat tanggal untuk staff yang sama
                \Illuminate\Validation\Rule::unique('logbooks')
                    ->where('user_id', auth()->id()),
            ],
            'catatan'               => ['nullable', 'string', 'max:1000'],
            'details'               => ['required', 'array', 'min:1'],
            'details.*.jam_mulai'   => ['required', 'date_format:H:i'],
            'details.*.jam_selesai' => ['required', 'date_format:H:i', 'after:details.*.jam_mulai'],
            'details.*.kegiatan'    => ['required', 'string', 'max:500'],
            'details.*.output'      => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.unique'               => 'Logbook untuk tanggal ini sudah ada.',
            'details.required'             => 'Minimal isi satu kegiatan.',
            'details.*.jam_selesai.after'  => 'Jam selesai harus setelah jam mulai.',
            'details.*.kegiatan.required'  => 'Kolom kegiatan wajib diisi.',
        ];
    }
}
