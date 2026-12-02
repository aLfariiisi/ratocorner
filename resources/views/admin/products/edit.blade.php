@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
@php
    $rawImg = $product->image_path ?? $product->image ?? '';
    $cleanImg = ltrim(preg_replace('#^(storage/|public/)#', '', $rawImg), '/');
    $isChecked = old('is_active', $product->is_active ?? $product->is_available ?? false);
@endphp

<div class="max-w-3xl bg-white rounded-xl shadow-sm border border-orange-100 p-6">
    <h1 class="text-xl font-bold text-gray-800 mb-4">Form Edit Produk & Resep</h1>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Produk</label>
            @if($cleanImg && file_exists(storage_path('app/public/' . $cleanImg)))
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $cleanImg) }}" alt="Current Image" class="h-24 w-24 object-cover rounded border">
                </div>
            @endif
            <input type="file" name="image" accept="image/*" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#c28455]">
            <p class="text-xs text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengubah gambar.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#c28455]">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">SKU (Kode Unik)</label>
                <input type="text" value="{{ $product->sku }}" disabled class="w-full border border-gray-200 bg-gray-50 rounded-lg px-3 py-2 text-sm text-gray-500 cursor-not-allowed">
                <p class="text-xs text-gray-400 mt-1">SKU tidak dapat diubah.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                <select name="category_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#c28455] bg-white">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Jual (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" step="any" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#c28455]">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#c28455]">{{ old('description', $product->description) }}</textarea>
        </div>

        <!-- BAGIAN RESEP BAHAN BAKU (BOM) EDIT -->
        <div class="mb-6 bg-orange-50/60 p-4 rounded-xl border border-orange-200">
            <div class="flex justify-between items-center mb-3">
                <div>
                    <h3 class="font-bold text-gray-800 text-sm">Resep & Komposisi Bahan Baku</h3>
                    <p class="text-xs text-gray-500">Sesuaikan takaran bahan mentah untuk menu ini.</p>
                </div>
                <button type="button" id="btnAddIngredientRow" class="bg-[#c28455] hover:bg-[#a66a40] text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                    <i class="fa-solid fa-plus mr-1"></i> Tambah Bahan
                </button>
            </div>

            <div id="ingredients-container" class="space-y-2">
                @foreach($product->recipes as $index => $recipeItem)
                <div class="flex items-center gap-2 ingredient-row">
                    <select name="recipes[{{ $index }}][ingredient_id]" required class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full bg-white focus:outline-none focus:border-[#c28455]">
                        <option value="">-- Pilih Bahan Baku --</option>
                        @foreach($ingredients as $ing)
                            <option value="{{ $ing->id }}" {{ $recipeItem->ingredient_id == $ing->id ? 'selected' : '' }}>
                                {{ $ing->name }} (Satuan: {{ $ing->unit }})
                            </option>
                        @endforeach
                    </select>
                    <input type="number" name="recipes[{{ $index }}][quantity]" value="{{ $recipeItem->quantity }}" step="any" min="0.01" required placeholder="Takaran" class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-44 focus:outline-none focus:border-[#c28455]">
                    <button type="button" class="btn-remove-row bg-red-500 text-white px-3.5 py-2 rounded-lg text-sm hover:bg-red-600 transition">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
                @endforeach
            </div>
        </div>

        <div class="mb-6 flex items-center">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" id="is_active" {{ $isChecked ? 'checked' : '' }} class="h-4 w-4 text-[#c28455] focus:ring-[#c28455] border-gray-300 rounded">
            <label for="is_active" class="ml-2 block text-sm text-gray-900">
                Produk Aktif (Tampilkan di Katalog Frontend)
            </label>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-sm font-medium hover:bg-gray-200">Batal</a>
            <button type="submit" class="px-4 py-2 bg-[#c28455] text-white rounded-lg text-sm font-medium hover:bg-[#a66a40]">Simpan Perubahan</button>
        </div>
    </form>
</div>

<template id="ingredient-row-template">
    <div class="flex items-center gap-2 ingredient-row">
        <select name="recipes[__INDEX__][ingredient_id]" required class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full bg-white focus:outline-none focus:border-[#c28455]">
            <option value="">-- Pilih Bahan Baku --</option>
            @foreach($ingredients as $ing)
                <option value="{{ $ing->id }}">{{ $ing->name }} (Satuan: {{ $ing->unit }})</option>
            @endforeach
        </select>
        <input type="number" name="recipes[__INDEX__][quantity]" step="any" min="0.01" required placeholder="Takaran" class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-44 focus:outline-none focus:border-[#c28455]">
        <button type="button" class="btn-remove-row bg-red-500 text-white px-3.5 py-2 rounded-lg text-sm hover:bg-red-600 transition">
            <i class="fa-solid fa-trash"></i>
        </button>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('ingredients-container');
    const template = document.getElementById('ingredient-row-template');
    const addBtn = document.getElementById('btnAddIngredientRow');
    let rowIndex = container ? container.querySelectorAll('.ingredient-row').length : 0;

    function bindRemoveButtons() {
        container.querySelectorAll('.btn-remove-row').forEach(function (btn) {
            btn.onclick = function () {
                const row = btn.closest('.ingredient-row');
                if (row) row.remove();
            };
        });
    }

    if (addBtn && template && container) {
        addBtn.addEventListener('click', function () {
            const html = template.innerHTML.replace(/__INDEX__/g, rowIndex++);
            container.insertAdjacentHTML('beforeend', html);
            bindRemoveButtons();
        });
    }

    bindRemoveButtons();
});
</script>
@endsection