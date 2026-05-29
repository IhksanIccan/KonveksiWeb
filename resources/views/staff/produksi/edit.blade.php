@extends('layouts.admin')

@section('title', 'Atur Status Produksi - Konveksi Atzilah')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl text-gray-800">
        Atur Status Produksi
    </h1>

    <p class="text-sm text-gray-500 mt-1">
        Kelola perkembangan pengerjaan pesanan {{ $order->order_code }}.
    </p>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    <!-- Detail Pesanan -->
    <div class="xl:col-span-1">

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                <h2 class="text-sm text-gray-700">
                    Detail Pesanan
                </h2>
            </div>

            <div class="p-6 space-y-5">

                <div>
                    <p class="text-xs text-gray-400 mb-1">
                        Kode Pesanan
                    </p>

                    <h3 class="text-sm text-primary">
                        {{ $order->order_code }}
                    </h3>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">
                        Nama Pelanggan
                    </p>

                    <h3 class="text-sm text-gray-700">
                        {{ $order->customer_name }}
                    </h3>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">
                        Produk Dipesan
                    </p>

                    <h3 class="text-sm text-gray-700">
                        {{ $order->product_name }}
                    </h3>
                </div>

                <div class="bg-gray-50 rounded-xl border border-gray-100 p-4 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-400">
                            Jumlah Pesanan
                        </p>
                    </div>

                    <h3 class="text-lg text-gray-800">
                        {{ $order->qty }} Pcs
                    </h3>
                </div>

                @if($order->order_notes)
                <div class="bg-blue-50/50 border border-blue-100 rounded-xl p-4">

                    <p class="text-xs text-blue-500 mb-2">
                        Catatan Pelanggan
                    </p>

                    <p class="text-sm text-blue-900 leading-relaxed">
                        {{ $order->order_notes }}
                    </p>

                </div>
                @endif

                @if($order->additional_file && is_array($order->additional_file) && count($order->additional_file) > 0)

                <div>

                    <p class="text-xs text-gray-400 mb-3">
                        Referensi & Desain
                    </p>

                    <div class="grid grid-cols-2 gap-3">

                        @foreach($order->additional_file as $index => $path)

                            @php
                                $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png']);
                            @endphp

                            <a href="{{ asset('storage/' . $path) }}"
                               target="_blank"
                               class="group border border-gray-100 rounded-xl overflow-hidden hover:border-primary transition-all bg-white">

                                @if($isImage)

                                    <div class="h-24 bg-gray-100 overflow-hidden">
                                        <img src="{{ asset('storage/' . $path) }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    </div>

                                @else

                                    <div class="h-24 flex items-center justify-center bg-gray-50">
                                        <i class="fa-solid fa-file-pdf text-3xl text-gray-300"></i>
                                    </div>

                                @endif

                                <div class="px-3 py-2 bg-gray-50/70 border-t border-gray-100">
                                    <p class="text-[11px] text-gray-500 truncate">
                                        Bahan {{ $index + 1 }}.{{ $ext }}
                                    </p>
                                </div>

                            </a>

                        @endforeach

                    </div>

                </div>

                @endif

            </div>

        </div>

    </div>

    <!-- Form Status -->
    <div class="xl:col-span-2">

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                <h2 class="text-sm text-gray-700">
                    Update Status Produksi
                </h2>
            </div>

            <div class="p-6">

                <form action="{{ route('staff.produksi.update', $order->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="space-y-6">

                        <!-- Status -->
                        <div>

                            <label for="status"
                                   class="block text-sm text-gray-700 mb-2">

                                Status Produksi
                            </label>

                            <div class="relative">

                                <select id="status"
                                        name="status"
                                        class="w-full px-4 py-3 border @error('status') border-red-400 @else border-gray-200 @enderror rounded-xl bg-white text-sm text-gray-700 focus:ring-2 focus:ring-primary focus:border-transparent appearance-none">

                                    <option value="Terverifikasi"
                                        {{ old('status', $order->status) == 'Terverifikasi' ? 'selected' : '' }}>
                                        Terverifikasi
                                    </option>

                                    <option value="Diproduksi"
                                        {{ old('status', $order->status) == 'Diproduksi' ? 'selected' : '' }}>
                                        Sedang Diproduksi
                                    </option>

                                    <option value="Menunggu Pelunasan"
                                        {{ old('status', $order->status) == 'Menunggu Pelunasan' ? 'selected' : '' }}>
                                        Produksi Selesai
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

                        <!-- Upload -->
                        <div>

                            <label for="production_photo"
                                   class="block text-sm text-gray-700 mb-2">

                                Foto Bukti Produksi
                            </label>

                            <input type="file"
                                   id="production_photo"
                                   name="production_photo"
                                   accept="image/*"
                                   onchange="previewImage()"
                                   class="w-full border border-gray-200 rounded-xl bg-white text-sm text-gray-500
                                          file:mr-4
                                          file:px-4
                                          file:py-2.5
                                          file:border-0
                                          file:rounded-lg
                                          file:bg-primary/10
                                          file:text-primary
                                          file:text-xs
                                          hover:file:bg-primary
                                          hover:file:text-white">

                            @error('production_photo')
                                <p class="text-xs text-red-500 mt-2">
                                    {{ $message }}
                                </p>
                            @enderror

                            <p class="text-xs text-gray-400 mt-2">
                                Foto akan ditampilkan kepada pelanggan sebagai progres produksi.
                            </p>

                            <!-- Preview -->
                            <div class="flex flex-wrap gap-4 mt-5">

                                <div id="preview-container"
                                     class="hidden border border-primary/20 bg-primary/5 rounded-xl p-3">

                                    <p class="text-xs text-primary mb-2">
                                        Pratinjau Baru
                                    </p>

                                    <img id="image-preview"
                                         src="#"
                                         alt="Preview"
                                         class="w-28 h-28 object-cover rounded-lg border border-gray-200">

                                </div>

                                @if($order->production_photo)

                                <div id="current-photo-container"
                                     class="border border-gray-100 bg-gray-50 rounded-xl p-3">

                                    <p class="text-xs text-gray-500 mb-2">
                                        Foto Saat Ini
                                    </p>

                                    <img src="{{ asset('storage/' . $order->production_photo) }}"
                                         alt="Foto Produksi"
                                         class="w-28 h-28 object-cover rounded-lg border border-gray-200">

                                </div>

                                @endif

                            </div>

                        </div>

                        <!-- Info -->
                        <div class="bg-blue-50/50 border border-blue-100 rounded-xl p-4">

                            <div class="flex items-start gap-3">

                                <div class="mt-0.5 text-blue-500">
                                    <i class="fa-solid fa-circle-info"></i>
                                </div>

                                <p class="text-sm text-blue-900 leading-relaxed">
                                    Mengubah status menjadi
                                    <span class="text-blue-700">
                                        "Produksi Selesai"
                                    </span>
                                    akan mengirim pesanan ke admin untuk proses pelunasan.
                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- Button -->
                    <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">

                        <button type="submit"
                                class="inline-flex items-center px-6 py-3 bg-primary text-white rounded-xl hover:bg-[#5a0320] transition-colors text-sm">

                            <i class="fa-solid fa-floppy-disk mr-2"></i>
                            Simpan Perubahan

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<script>
    function previewImage() {

        const input = document.getElementById('production_photo');
        const previewContainer = document.getElementById('preview-container');
        const previewImage = document.getElementById('image-preview');
        const currentPhotoContainer = document.getElementById('current-photo-container');

        if (input.files && input.files[0]) {

            const reader = new FileReader();

            reader.onload = function(e) {

                previewImage.src = e.target.result;

                previewContainer.classList.remove('hidden');

                if (currentPhotoContainer) {
                    currentPhotoContainer.classList.add('opacity-50');
                }

            }

            reader.readAsDataURL(input.files[0]);

        } else {

            previewContainer.classList.add('hidden');

            if (currentPhotoContainer) {
                currentPhotoContainer.classList.remove('opacity-50');
            }

        }

    }
</script>

@endsection