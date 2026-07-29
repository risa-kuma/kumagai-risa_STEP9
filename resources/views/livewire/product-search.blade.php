<div class="max-w-4xl mx-auto p-6">
    {{-- 検索フォーム --}}
    <div class="mb-6 flex flex-wrap items-center gap-4 bg-white p-4 rounded-lg shadow-sm border border-gray-100">
        {{-- 商品名検索 --}}
        <input type="text" wire:model.live.debounce.300ms="name" placeholder="商品名で検索" 
               class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 w-full md:w-auto flex-1">
        
        {{-- 最低価格 --}}
        <input type="number" wire:model.live.debounce.300ms="min_price" placeholder="最低価格" 
               class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 w-full md:w-32">
        
        <span class="text-gray-500 hidden md:inline">〜</span>

        {{-- 最高価格 --}}
        <input type="number" wire:model.live.debounce.300ms="max_price" placeholder="最高価格" 
               class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 w-full md:w-32">
        
        {{-- 検索ボタンを追加 --}}
        <button type="button" wire:click="search" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-2 rounded-md shadow transition duration-150 w-full md:w-auto">
            検索
        </button>
    </div>

    {{-- 商品リストテーブル --}}
    <div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-100">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-3 text-sm font-bold text-gray-700">商品番号</th>
                    <th class="px-6 py-3 text-sm font-bold text-gray-700">商品名</th>
                    <th class="px-6 py-3 text-sm font-bold text-gray-700">商品説明</th>
                    <th class="px-6 py-3 text-sm font-bold text-gray-700">画像</th>
                    <th class="px-6 py-3 text-sm font-bold text-gray-700">料金(¥)</th>
                    <th class="px-6 py-3 text-sm font-bold text-gray-700">詳細</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($products as $product)
                    <tr class="hover:bg-gray-50 transition">
                        {{-- 商品番号 (id) --}}
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $product->id }}</td>
                        
                        {{-- 商品名 --}}
                        <td class="px-6 py-4 text-sm font-bold text-gray-900">{{ $product->product_name }}</td>
                        
                        {{-- 商品説明 --}}
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $product->description }}</td>
                        
                        {{-- 画像 --}}
                        <td class="px-6 py-4 text-sm text-gray-600">
                            @if(!empty($product->img_path))
                                <img src="{{ asset('storage/' . $product->img_path) }}" alt="{{ $product->product_name }}" class="w-16 h-16 object-cover rounded">
                            @else
                                <span class="text-gray-400">画像なし</span>
                            @endif
                        </td>
                        
                        {{-- 料金(¥) --}}
                        <td class="px-6 py-4 text-sm text-gray-600">¥{{ number_format($product->price) }}</td>
                        
                        {{-- 詳細ボタン --}}
                        <td class="px-6 py-4 text-sm">
                            <a href="{{ route('products.show', $product->id) }}" class="btn-emerald text-sm py-1 px-3">
                                詳細
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            該当する商品が見つかりませんでした
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>