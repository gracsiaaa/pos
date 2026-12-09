<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Edit Produk') }}
            </h2>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-6 rounded-r-lg" role="alert">
            <p class="font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg" role="alert">
            <p class="font-medium">{{ session('error') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Produk</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Kategori</label>
                    <select name="category_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">SKU</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('sku') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Barcode</label>
                    <input type="text" name="barcode" value="{{ old('barcode', $product->barcode) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('barcode') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Harga Beli</label>
                    <input type="number" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}" required min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('purchase_price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Harga Jual</label>
                    <input type="number" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" required min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('selling_price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Cannot edit stock here directly, only min_stock -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Minimal Stok (Peringatan)</label>
                    <input type="number" name="min_stock" value="{{ old('min_stock', $product->min_stock) }}" required min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('min_stock') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Supplier</label>
                    <select name="supplier_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Supplier --</option>
                        @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}" {{ old('supplier_id', $product->supplier_id) == $sup->id ? 'selected' : '' }}>{{ $sup->name }}</option>
                        @endforeach
                    </select>
                    @error('supplier_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Status Aktif</label>
                    <select name="is_active" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="1" {{ old('is_active', $product->is_active) == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('is_active', $product->is_active) == '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('is_active') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Gambar Produk</label>
                                @if($product->image)
                                    <div class="mb-2">
                                        <img src="{{ str_starts_with($product->image, 'http') ? $product->image : Storage::url('products/' . $product->image) }}" alt="Preview" class="h-20 object-cover rounded">
                                    </div>
                                @endif
                                <input type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                <span class="text-xs text-gray-500">Biarkan kosong jika tidak ingin mengubah gambar.</span>
                                @error('image') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $product->description) }}</textarea>
                    @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

            </div>

            <div class="mt-6 flex justify-end gap-2">
                <a href="{{ route('admin.products.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded shadow hover:bg-gray-300">Batal</a>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded shadow hover:bg-indigo-700">Perbarui Produk</button>
            </div>
        </form>
    </div>

    <!-- Atur Stok -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-6" x-data="{
        currentStock: {{ (int) $product->stock }},
        newStock: {{ (int) old('new_stock', $product->stock) }},
        get diff() { return Number(this.newStock) - this.currentStock; }
    }">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Atur Stok Produk</h3>
                <p class="text-xs text-gray-500">Ganti angka stok langsung untuk menambah atau mengurangi stok. Setiap perubahan tercatat di Riwayat Stok.</p>
            </div>
            <span class="px-3 py-1 rounded-full text-sm font-bold bg-emerald-50 text-emerald-700">
                Stok Saat Ini: {{ $product->stock }}
            </span>
        </div>

        <form action="{{ route('admin.products.updateStock', $product) }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Stok Baru <span class="text-red-500">*</span></label>
                <div class="flex items-center gap-2">
                    <button type="button" @click="if (newStock > 0) newStock--" class="w-10 h-10 flex items-center justify-center rounded-md border border-gray-300 bg-gray-50 hover:bg-gray-100 font-bold text-gray-700">-</button>
                    <input type="number" name="new_stock" min="0" x-model.number="newStock" required class="block w-full text-center font-bold rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    <button type="button" @click="newStock++" class="w-10 h-10 flex items-center justify-center rounded-md border border-gray-300 bg-gray-50 hover:bg-gray-100 font-bold text-gray-700">+</button>
                </div>
                <div class="mt-1.5 text-xs font-semibold">
                    <span x-show="diff > 0" class="text-emerald-600" x-text="'+' + diff + ' (Stok Masuk)'"></span>
                    <span x-show="diff < 0" class="text-amber-600" x-text="diff + ' (Pengurangan / Penyesuaian)'"></span>
                    <span x-show="diff === 0" class="text-gray-400">Belum ada perubahan stok</span>
                </div>
                @error('new_stock') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
                <input type="text" name="note" placeholder="Contoh: Restock supplier / barang rusak / opname" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                @error('note') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div class="md:pt-6">
                <button type="submit" :disabled="diff === 0 || newStock < 0 || newStock === ''" class="w-full md:w-auto bg-primary-600 text-white font-semibold px-5 py-2 rounded-md shadow hover:bg-primary-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    Simpan Stok
                </button>
            </div>
        </form>
    </div>
</x-app-layout>