<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 py-8">
        {{-- カードデザイン --}}
        <div class="bg-white shadow-sm rounded-lg p-8">
            
            <h2 class="text-3xl font-bold text-gray-800 mb-8">商品一覧</h2>

            {{-- Livewireコンポーネントの呼び出し --}}
            <livewire:product-search />

        </div>
    </div>
</x-app-layout>