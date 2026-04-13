<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:1',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama Produk harus diisi!',
            'name.min' => 'Nama produk minimal 3 karakter',
            'price.required' => 'Harga Produk harus diisi!',
            'price.numeric' => 'Harga harus berupa angka',
            'stock.required' => 'Stok Produk harus diisi!',
            'stock.min' => 'Stok minimal 1',
            'image.required' => 'Gambar Produk harus diisi!',
            'image.image' => 'File harus berupa gambar',
            'image.max' => 'Ukuran gambar maksimal 2MB',
        ];
    }
}