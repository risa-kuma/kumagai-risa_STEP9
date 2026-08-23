<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Sale;

class MypageController extends Controller
{
    /**
     * マイページ表示
     */
    public function index()
    {
        $user = Auth::user();
        
        // 変数名をスネークケースに統一
        $my_products = Product::ofUser($user->id)->get();
        
        $my_sales = Sale::with('product')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'asc')
            ->get();
        
        // compactで渡す変数名もスネークケースに合わせる
        return view('mypage.index', compact('user', 'my_products', 'my_sales'));
    }

    /**
     * 自分の出品商品詳細表示
     */
    public function show($id)
    {
        // ★ 共通メソッドに置き換え
        $product = Product::findProductOrFail($id);
        
        return view('mypage.show', compact('product'));
    }

    /**
     * 編集画面表示
     */
    public function edit($id)
    {
        // ★ 共通メソッドに置き換え
        $product = Product::findProductOrFail($id);
        return view('products.edit', compact('product'));
    }

    /**
     * 削除処理
     */
    public function destroy($id)
    {
        // ★ 共通メソッドに置き換え
        $product = Product::findProductOrFail($id);
        
        // ログインユーザーが所有者かチェック
        if ($product->user_id !== Auth::id()) {
            return redirect()->route('mypage.index')->with('error', '権限がありません');
        }

        // 商品モデル側の削除メソッドを利用するとさらに綺麗ですが、ここで直接deleteでもOKです
        $product->deleteProduct();
        
        return redirect()->route('mypage.index')->with('success', '商品を削除しました');
    }
}