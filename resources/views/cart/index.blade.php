<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('購入画面') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                <h3 class="text-lg font-semibold mb-4">以下の商品を購入しますか？</h3>

                {{-- 数量の変更や更新を送信するためのフォーム --}}
                <form action="{{ route('cart.update') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <table class="w-full border border-gray-300 mb-6">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2 text-left">商品画像</th>
                                <th class="border px-4 py-2 text-left">商品名</th>
                                <th class="border px-4 py-2 text-left">商品説明</th>
                                <th class="border px-4 py-2 text-left">会社名</th>
                                <th class="border px-4 py-2 text-left">価格</th>
                                <th class="border px-4 py-2 text-left">残り</th>
                                <th class="border px-4 py-2 text-left">数量</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($cart as $id => $item)
                                <tr>
                                    {{-- 商品画像 --}}
                                    <td class="border px-4 py-2">
                                        @if(!empty($item['image']))
                                            <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-16 h-16 object-cover rounded">
                                        @else
                                            <div class="w-16 h-16 bg-gray-200 flex items-center justify-center text-xs text-gray-500 rounded">No Image</div>
                                        @endif
                                    </td>
                                    {{-- 商品名 --}}
                                    <td class="border px-4 py-2">{{ $item['name'] ?? '商品名なし' }}</td>
                                    {{-- 商品説明 (products.description) --}}
                                    <td class="border px-4 py-2 text-sm text-gray-600">{{ $item['description'] ?? '説明なし' }}</td>
                                    {{-- 会社名 --}}
                                    <td class="border px-4 py-2 text-sm">{{ $item['company_name'] ?? '未登録' }}</td>
                                    {{-- 価格 --}}
                                    <td class="border px-4 py-2">¥{{ number_format($item['price'] ?? 0) }}</td>
                                    {{-- 残り在庫 --}}
                                    <td class="border px-4 py-2">{{ $item['stock'] ?? 0 }}個</td>
                                    {{-- 数量（テキストボックスに変更し、入力必須・変更可能に） --}}
                                    <td class="border px-4 py-2">
                                        <input type="number" name="quantities[{{ $id }}]" value="{{ $item['quantity'] ?? 1 }}" min="1" max="{{ $item['stock'] ?? 99 }}" class="w-20 border-gray-300 rounded shadow-sm border p-1 text-center" required>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="border px-4 py-2 text-center text-gray-500">カートに商品は入っていません。</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- アクションボタンエリア --}}
                    <div class="flex items-center justify-between">
                        {{-- 戻るボタン：商品詳細画面（直前のページ、または該当商品の詳細）へ戻る --}}
                        <a href="{{ url()->previous() }}" class="px-6 py-3 bg-gray-500 text-white rounded font-bold hover:bg-gray-600 transition shadow-md">
                            戻る
                        </a>

                        @if(!empty($cart))
                            <div class="flex gap-4">
                                {{-- 数量を反映させるための更新ボタン --}}
                                <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded font-bold hover:bg-blue-700 transition shadow-md">
                                    数量を更新
                                </button>
                                
                                {{-- 購入確定画面等への進むボタン（ルート名に合わせて調整してください） --}}
                                <a href="{{ route('purchase.index') }}" class="px-6 py-3 bg-emerald-600 text-white rounded font-bold hover:bg-emerald-700 transition shadow-md inline-block text-center leading-normal">
                                    購入する
                                </a>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>