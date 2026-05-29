@extends('layouts.admin')

@section('title', 'Edit Produk - Konveksi Atzilah')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

    .font-poppins {
        font-family: 'Poppins', sans-serif;
    }
</style>

<div class="font-poppins">

    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-semibold text-gray-800">
                Edit Produk
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Perbarui informasi, harga, status, atau foto produk konveksi.
            </p>
        </div>

        <a href="{{ route('admin.produk.index') }}"
           class="inline-flex items-center px-4 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 transition-all text-sm font-medium shadow-sm">

            <i class="fa-solid fa-arrow-left mr-2 text-xs"></i>
            Kembali

        </a>

    </div>

    <!-- Card -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <form action="{{ route('admin.produk.update', $product->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="p-6">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Form -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Nama Produk -->
                    <div>

                        <label for="name"
                               class="block text-sm font-medium text-gray-700 mb-2">

                            Nama Produk
                            <span class="text-red-500">*</span>

                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $product->name) }}"
                               placeholder="Contoh: Jas Almamater Unsulbar"
                               class="w-full px-4 py-3 border @error('name') border-red-400 @else border-gray-200 @enderror rounded-xl text-sm text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">

                        @error('name')
                            <p class="text-xs text-red-500 mt-2">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    <!-- Deskripsi -->
                    <div>

                        <label for="description"
                               class="block text-sm font-medium text-gray-700 mb-2">

                            Deskripsi Produk
                            <span class="text-red-500">*</span>

                        </label>

                        <textarea id="description"
                                  name="description"
                                  rows="6"
                                  placeholder="Jelaskan spesifikasi bahan, ukuran, warna, dan detail lainnya..."
                                  class="w-full px-4 py-3 border @error('description') border-red-400 @else border-gray-200 @enderror rounded-xl text-sm text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all resize-none">{{ old('description', $product->description) }}</textarea>

                        @error('description')
                            <p class="text-xs text-red-500 mt-2">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    <!-- Harga & Status -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Harga -->
                        <div>

                            <label for="price"
                                   class="block text-sm font-medium text-gray-700 mb-2">

                                Harga Dasar
                                <span class="text-red-500">*</span>

                            </label>

                            <div class="relative">

                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-500">
                                    Rp
                                </span>

                                <input type="number"
                                       id="price"
                                       name="price"
                                       value="{{ old('price', $product->price) }}"
                                       placeholder="0"
                                       class="w-full pl-12 pr-4 py-3 border @error('price') border-red-400 @else border-gray-200 @enderror rounded-xl text-sm text-gray-700 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">

                            </div>

                            @error('price')
                                <p class="text-xs text-red-500 mt-2">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <!-- Status -->
                        <div>

                            <label for="status"
                                   class="block text-sm font-medium text-gray-700 mb-2">

                                Status Produk
                                <span class="text-red-500">*</span>

                            </label>

                            <div class="relative">

                                <select id="status"
                                        name="status"
                                        class="w-full px-4 py-3 border @error('status') border-red-400 @else border-gray-200 @enderror rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all appearance-none bg-white">

                                    <option value="Tersedia"
                                        {{ old('status', $product->status) == 'Tersedia' ? 'selected' : '' }}>
                                        Tersedia
                                    </option>

                                    <option value="Kosong"
                                        {{ old('status', $product->status) == 'Kosong' ? 'selected' : '' }}>
                                        Kosong / Habis
                                    </option>

                                </select>

                                <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>

                            </div>

                            @error('status')
                                <p class="text-xs text-red-500 mt-2">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>

                </div>

                <!-- Upload -->
                <div class="space-y-6">

                    <div>

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Foto Produk
                        </label>

                        <div id="drop-area"
                             onclick="document.getElementById('image_url').click()"
                             class="border-2 border-dashed border-gray-300 rounded-2xl p-6 bg-gray-50/50 hover:border-primary hover:bg-primary/5 transition-all cursor-pointer">

                            <!-- Upload Content -->
                            <div id="upload-content"
                                 class="{{ $product->image_url ? 'hidden' : '' }} text-center">

                                <div class="w-20 h-20 mx-auto rounded-full bg-white border border-gray-200 flex items-center justify-center mb-4">

                                    <i class="fa-solid fa-image text-3xl text-gray-300"></i>

                                </div>

                                <p class="text-sm text-gray-600">
                                    Klik untuk upload foto
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    PNG, JPG, JPEG maksimal 2MB
                                </p>

                            </div>

                            <!-- Preview -->
                            <img id="image-preview"
                                 src="{{ $product->image_url ? asset('storage/products/' . $product->image_url) : '' }}"
                                 class="{{ $product->image_url ? '' : 'hidden' }} w-full max-h-72 object-cover rounded-xl border border-gray-200 shadow-sm">

                        </div>

                        <input id="image_url"
                               name="image_url"
                               type="file"
                               accept="image/png, image/jpeg, image/jpg"
                               class="hidden"
                               onchange="previewImage(this)">

                        @error('image_url')
                            <p class="text-xs text-red-500 mt-2">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    <!-- Info -->
                    <div class="p-4 bg-yellow-50 border border-yellow-100 rounded-xl">

                        <p class="text-xs text-yellow-700 leading-relaxed">

                            <i class="fa-solid fa-circle-info mr-1.5"></i>

                            Upload foto baru jika ingin mengganti tampilan produk yang sebelumnya.

                        </p>

                    </div>

                </div>

            </div>

            <!-- Footer -->
            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">

                <button type="submit"
                        class="inline-flex items-center px-6 py-3 bg-primary text-white rounded-xl hover:bg-[#5a0320] transition-all text-sm font-medium shadow-sm">

                    <i class="fa-solid fa-floppy-disk mr-2 text-xs"></i>
                    Update Produk

                </button>

            </div>

        </form>

    </div>

</div>

<script>
    function previewImage(input) {

        const preview = document.getElementById('image-preview');
        const uploadContent = document.getElementById('upload-content');

        if (input.files && input.files[0]) {

            const reader = new FileReader();

            reader.onload = function(e) {

                preview.src = e.target.result;

                preview.classList.remove('hidden');
                uploadContent.classList.add('hidden');

            }

            reader.readAsDataURL(input.files[0]);

        }
    }
</script>

@endsection