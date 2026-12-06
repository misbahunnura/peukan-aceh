<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Support\Str;

trait AdminHelpers
{
    /** Pesan validasi berbahasa Indonesia. */
    protected function validationMessages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'email' => 'Format :attribute tidak valid.',
            'unique' => ':attribute sudah dipakai.',
            'exists' => ':attribute yang dipilih tidak valid.',
            'integer' => ':attribute harus berupa angka bulat.',
            'regex' => 'Format :attribute tidak valid.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat :values.',
            'max' => [
                'string' => ':attribute maksimal :max karakter.',
                'numeric' => ':attribute maksimal :max.',
                'file' => 'Ukuran :attribute maksimal :max KB.',
            ],
            'min' => [
                'string' => ':attribute minimal :min karakter.',
                'numeric' => ':attribute minimal :min.',
            ],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'name' => 'Nama',
            'icon' => 'Ikon',
            'owner' => 'Nama pemilik',
            'village' => 'Kota / gampong',
            'description' => 'Deskripsi',
            'whatsapp' => 'Nomor WhatsApp',
            'stall_id' => 'Lapak',
            'category_id' => 'Kategori',
            'price' => 'Harga',
            'unit' => 'Satuan',
            'stock' => 'Stok',
            'image' => 'Gambar',
            'region' => 'Daerah',
            'story' => 'Cerita lapak',
            'photo' => 'Foto',
        ];
    }

    /** Slug unik. Saat edit, slug sendiri diabaikan. */
    protected function uniqueSlug(string $modelClass, string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'item';
        $slug = $base;
        $i = 2;

        while ($modelClass::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
