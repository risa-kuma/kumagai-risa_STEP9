<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PurchaseStoreRequest;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function store(PurchaseStoreRequest $request)
    {
        try {
            // Product モデル側の共通購入処理メソッドを利用
            Product::processPurchase(
                $request->product_id, 
                $request->user()->id ?? 1, 
                $request->quantity
            );

            return response()->json(['message' => '購入処理が完了しました'], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}