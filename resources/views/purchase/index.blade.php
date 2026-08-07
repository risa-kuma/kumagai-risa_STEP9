<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">購入画面</h2>
    </x-slot>

    <div class="py-12" x-data="{ showModal: false }">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                {{-- 商品情報の表示（単一商品） --}}
                <div class="mb-6 space-y-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-700">商品名</h3>
                        <p class="text-xl text-gray-900">{{ $product->product_name }}</p>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-gray-700">会社</h3>
                        <p class="text-gray-900">{{ $product->company->company_name ?? 'TNG' }}</p>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-gray-700">説明</h3>
                        <p class="text-gray-900">{{ $product->description }}</p>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-gray-700">金額</h3>
                        <p class="text-gray-900">¥{{ number_format($product->price) }}</p>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-gray-700">残り在庫</h3>
                        <p class="text-gray-900">{{ $product->stock }} 個</p>
                    </div>

                    @if($product->img_path)
                        <div>
                            <h3 class="text-lg font-bold text-gray-700">画像</h3>
                            <img src="{{ asset('storage/' . $product->img_path) }}" class="w-32 h-32 object-cover mt-2 rounded">
                        </div>
                    @endif
                </div>

                {{-- 購入フォーム（数量テキストボックスと購入確定モーダルへのトリガー） --}}
                <form action="{{ route('purchase.complete') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="mb-6">
                        <label for="quantity" class="block text-lg font-bold text-gray-700 mb-2">数量</label>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" 
                               class="w-32 border-gray-300 rounded-md shadow-sm text-center">
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="button" @click="showModal = true" class="px-8 py-3 bg-emerald-600 text-white rounded font-bold hover:bg-emerald-700">
                            購入する
                        </button>
                        <a href="{{ route('products.show', $product->id) }}" class="px-6 py-3 bg-gray-300 text-gray-700 rounded font-bold hover:bg-gray-400">
                            戻る
                        </a>
                    </div>

                    {{-- 購入確認モーダル --}}
                    <div x-show="showModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center p-4" style="display: none;">
                        <div class="bg-white p-6 rounded-lg max-w-lg w-full">
                            <h3 class="text-xl font-bold mb-4">⚠️ 購入の確定</h3>
                            <p class="mb-6">本当にこの内容で購入してもよろしいですか？</p>
                            <div class="flex gap-4">
                                <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded font-bold">購入を確定する</button>
                                <button type="button" @click="showModal = false" class="px-6 py-2 bg-gray-300 rounded">キャンセル</button>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>