<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductSearch extends Component
{
    public $name = '';
    public $min_price = '';
    public $max_price = '';

    /**
     * 検索ボタンが押されたときや、入力時に動的に発火させるメソッド
     */
    public function search()
    {
        // 処理は render 側でクエリを構築するため、ここではトリガー用として定義
    }

    public function render()
    {
        // スコープを利用してスッキリ書き換え
        $query = Product::excludeUser(Auth::id())
            ->filtered($this->name, $this->min_price, $this->max_price);

        return view('livewire.product-search', [
            'products' => $query->orderBy('id', 'asc')->get(),
        ]);
    }
}