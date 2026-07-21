<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDestinationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $destinationId = $this->route('destination')?->id;

        return [
            'province_id' => ['required', 'exists:provinces,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255', 'unique:destinations,title,' . $destinationId],
            'excerpt' => ['required', 'string'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'ticket_price' => ['required', 'integer', 'min:0'],
            'opening_hours' => ['required', 'string', 'max:255'],
            'maps_url' => ['required', 'url'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'status' => ['required', 'in:draft,published'],
        ];
    }

    /**
     * Customize error messages.
     */
    public function messages(): array
    {
        return [
            'province_id.required' => 'Provinsi wajib dipilih.',
            'province_id.exists' => 'Provinsi tidak valid.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'title.required' => 'Nama destinasi wajib diisi.',
            'title.unique' => 'Nama destinasi sudah terdaftar.',
            'location.required' => 'Lokasi wajib diisi.',
            'excerpt.required' => 'Ringkasan wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'ticket_price.required' => 'Harga tiket wajib diisi.',
            'ticket_price.integer' => 'Harga tiket harus berupa angka.',
            'opening_hours.required' => 'Jam operasional wajib diisi.',
            'maps_url.required' => 'Google Maps URL wajib diisi.',
            'maps_url.url' => 'Format Google Maps URL tidak valid.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format foto harus berupa: jpg, jpeg, png.',
            'image.max' => 'Ukuran foto maksimal adalah 2 MB.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ];
    }
}
