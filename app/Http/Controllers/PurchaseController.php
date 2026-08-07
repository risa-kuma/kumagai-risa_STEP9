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
     * 購入画面を表示
     */
    public function index(Request $request)
    {
        $productId = $request->input('product_id');
        
        if (!$productId) {
            return redirect()->route('products.index')->with('error', '商品が指定されていません');
        }

        $product = Product::with('company')->findOrFail($productId);

        return view('purchase.index', compact('product'));
    }

    /**
     * 購入の最終確定処理
     */
    public function complete(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = (int) $request->input('quantity', 1);

        if (!$productId) {
            return redirect()->route('products.index')->with('error', '商品が指定されていません');
        }

        $product = Product::findOrFail($productId);

        try {
            DB::transaction(function () use ($productId, $quantity) {
                // Product モデル側の処理メソッドに委譲（在庫減算や sales への登録）
                Product::processPurchase($productId, Auth::id(), $quantity);
            });

            return redirect()->route('products.index')->with('success', 'ご購入ありがとうございました！');

        } catch (\Exception $e) {
            // エラーが発生した場合は元の購入画面にエラーを戻す
            return redirect()->route('purchase.index', ['product_id' => $productId])->with('error', $e->getMessage());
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