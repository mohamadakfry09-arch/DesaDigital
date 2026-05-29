<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePengajuanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->warga !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'layanan_id' => 'required|exists:layanan,id',
            'alamat' => 'required|string',
            'keterangan' => 'required|string',
            'file_ktp' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_kk' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ];
    }
    
    public function messages(): array
    {
        return [
            'layanan_id.required' => 'Jenis layanan wajib dipilih.',
            'layanan_id.exists' => 'Jenis layanan tidak valid.',
            'alamat.required' => 'Alamat domisili wajib diisi.',
            'keterangan.required' => 'Keterangan/alasan wajib diisi.',
            'file_ktp.required' => 'File KTP wajib diunggah.',
            'file_ktp.mimes' => 'File KTP harus berupa PDF, JPG, atau PNG.',
            'file_ktp.max' => 'Ukuran file KTP maksimal 2MB.',
            'file_kk.required' => 'File KK wajib diunggah.',
            'file_kk.mimes' => 'File KK harus berupa PDF, JPG, atau PNG.',
            'file_kk.max' => 'Ukuran file KK maksimal 2MB.',
            'file_pendukung.mimes' => 'File pendukung harus berupa PDF, JPG, atau PNG.',
            'file_pendukung.max' => 'Ukuran file pendukung maksimal 2MB.',
        ];
    }
}
