<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PurchaseController extends Controller
{
    /**
     * 購入確認画面を表示
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'カートが空です');
        }
        return view('purchase.index', ['cart' => $cart]);
    }

    /**
     * 購入の最終確定処理
     */
    public function complete(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'カートが空です');
        }

        try {
            DB::transaction(function () use ($cart) {
                foreach ($cart as $id => $item) {
                    // DB操作はすべて Product モデル側の processPurchase メソッドに委譲
                    Product::processPurchase($id, Auth::id(), $item['quantity']);
                }
            });

            // 成功したらカートを空にする
            session()->forget('cart');

            return redirect()->route('products.index')->with('success', 'ご購入ありがとうございました！');

        } catch (\Exception $e) {
            // エラーが発生した場合はエラーメッセージと共に戻す
            return redirect()->route('purchase.index')->with('error', $e->getMessage());
        }
    }

    /**
     * マイページの購入履歴画面を表示
     */
    public function mypage()
    {
        $sales = Sale::with('product')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'asc')
            ->paginate(10);
            
        return view('mypage.purchases', compact('sales'));
    }
}