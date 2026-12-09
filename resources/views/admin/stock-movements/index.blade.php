<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Riwayat Pergerakan Stok') }}
            </h2>
            <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-primary-600 hover:underline">
                Ke Data Produk →
            </a>
        </div>
    </x-slot>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden animate-fade-in">
        <!-- Filter Bar -->
        <form action="{{ route('admin.stock-movements.index') }}" method="GET" class="p-4 border-b border-gray-100 flex flex-wrap gap-3 items-end bg-gray-50/50">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-gray-600 mb-1">Produk</label>
                <select name="product_id" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2">
                    <option value="">Semua Produk</option>
                    @foreach($products as $prod)
                        <option value="{{ $prod->id }}" {{ request('product_id') == $prod->id ? 'selected' : '' }}>
                            {{ $prod->name }} ({{ $prod->sku }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="w-44">
                <label class="block text-xs font-medium text-gray-600 mb-1">Tipe</label>
                <select name="type" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2">
                    <option value="">Semua Tipe</option>
                    <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Masuk (In)</option>
                    <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Keluar (Out)</option>
                    <option value="adjustment" {{ request('type') === 'adjustment' ? 'selected' : '' }}>Penyesuaian</option>
                    <option value="return" {{ request('type') === 'return' ? 'selected' : '' }}>Retur / Void</option>
                </select>
            </div>

            <div class="w-44">
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal</label>
                <input type="date" name="date" value="{{ request('date') }}" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 rounded-lg shadow-sm">
                    Filter
                </button>
                @if(request()->hasAny(['product_id', 'type', 'date']))
                    <a href="{{ route('admin.stock-movements.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Waktu</th>
                        <th class="px-6 py-4 font-semibold">Produk</th>
                        <th class="px-6 py-4 font-semibold text-center">Tipe</th>
                        <th class="px-6 py-4 font-semibold text-center">Perubahan</th>
                        <th class="px-6 py-4 font-semibold text-center">Stok Awal → Akhir</th>
                        <th class="px-6 py-4 font-semibold">Catatan</th>
                        <th class="px-6 py-4 font-semibold">Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($movements as $movement)
                    @php
                        $isIncrease = $movement->stock_after >= $movement->stock_before;
                        $typeStyles = match($movement->type->value) {
                            'in' => 'bg-emerald-50 text-emerald-700 ring-emerald-500/20',
                            'out' => 'bg-red-50 text-red-700 ring-red-500/20',
                            'adjustment' => 'bg-amber-50 text-amber-700 ring-amber-500/20',
                            'return' => 'bg-blue-50 text-blue-700 ring-blue-500/20',
                        };
                        $typeLabel = match($movement->type->value) {
                            'in' => 'Masuk',
                            'out' => 'Keluar',
                            'adjustment' => 'Penyesuaian',
                            'return' => 'Retur / Void',
                        };
                    @endphp
                    <tr class="bg-white hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-600">
                            <div>{{ $movement->created_at->format('d M Y') }}</div>
                            <div class="text-gray-400">{{ $movement->created_at->format('H:i:s') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $movement->product->name ?? '-' }}</div>
                            <div class="text-xs text-gray-400 font-mono">{{ $movement->product->sku ?? '' }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-xs font-bold px-2.5 py-1 rounded-md ring-1 ring-inset {{ $typeStyles }}">
                                {{ $typeLabel }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center font-bold {{ $isIncrease ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ $isIncrease ? '+' : '-' }}{{ $movement->quantity }}
                        </td>
                        <td class="px-6 py-4 text-center font-mono text-xs text-gray-700">
                            <span>{{ $movement->stock_before }}</span>
                            <span class="mx-1 text-gray-400">→</span>
                            <span class="font-bold text-gray-900">{{ $movement->stock_after }}</span>
                        </td>
                        <td class="px-6 py-4 text-gray-700 max-w-xs">{{ $movement->note ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-700 whitespace-nowrap">{{ $movement->user->name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            Belum ada riwayat pergerakan stok.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($movements->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
            {{ $movements->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
