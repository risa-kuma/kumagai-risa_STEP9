<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use App\Http\Requests\PurchaseCompleteRequest;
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

        // 変数 $product に代入する
        $product = Product::findProductOrFail($productId);

        return view('purchase.index', compact('product'));
    }

    /**
     * 購入の最終確定処理
     */
    public function complete(PurchaseCompleteRequest $request)
    {
        // FormRequestのバリデーションを通った安全なデータを取得
        $validated = $request->validated();
        
        $productId = $validated['product_id'];
        $quantity = (int) $validated['quantity'];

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
        // 変数 $sales に代入し、セミコロンをつける
        $sales = Sale::getUserPurchases(Auth::id());
            
        return view('mypage.purchases', compact('sales'));
    }
}