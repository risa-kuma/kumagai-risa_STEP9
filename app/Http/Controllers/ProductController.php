<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Company;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * 商品一覧表示
     */
    public function index(Request $request)
    {
        $products = Product::excludeUser(Auth::id())
            ->filtered($request->name, $request->min_price, $request->max_price)
            ->orderBy('id', 'asc')
            ->get();

        return view('products.index', compact('products'));
    }

    /**
     * 商品登録画面を表示
     */
    public function create()
    {
        $companies = Company::getAllCompanies();
        return view('products.create', compact('companies'));
    }

    /**
     * 商品登録処理
     */
    public function store(ProductStoreRequest $request)
    {
        // バリデーション済みのデータを取得
        $validated = $request->validated();

        if (!empty($validated['company_name'])) {
            $company = Company::findOrCreateByName($validated['company_name']);
            $validated['company_id'] = $company->id;
        }

        $validated['user_id'] = Auth::id();

        // モデル側のメソッドを呼び出して登録（画像処理もモデル側へ委譲）
        Product::createProduct($validated, $request->file('img_path'));
        
        return redirect()->route('mypage.index')->with('success', '商品を登録しました');
    }

    /**
     * 商品詳細表示
     */
    public function show($id)
    {
        // ★ モデル側のメソッドに変更
        $product = Product::findProductOrFail($id);
        
        $is_like = false;
        if (Auth::check()) {
            $is_like = $product->likes()->where('user_id', Auth::id())->exists();
        }
        return view('products.show', compact('product', 'is_like'));
    }

    /**
     * 商品編集画面を表示
     */
    public function edit($id)
    {
        // ★ モデル側のメソッドに変更
        $product = Product::findProductOrFail($id);
        $companies = Company::getAllCompanies();
        return view('products.edit', compact('product', 'companies'));
    }

    /**
     * 商品更新処理
     */
    public function update(ProductUpdateRequest $request, $id)
    {
        // バリデーション済みのデータを取得
        $validated = $request->validated();

        // ★ モデル側のメソッドに変更
        $product = Product::findProductOrFail($id);

        // 自由入力された会社名があれば処理
        if (!empty($validated['company_name'])) {
            $company = Company::findOrCreateByName($validated['company_name']);
            $validated['company_id'] = $company->id;
        }

        // モデル側のメソッドを呼び出して更新（画像処理もモデル側へ委譲）
        $product->updateProduct($validated, $request->file('img_path'));

        return redirect()->route('mypage.show', $product->id)->with('success', '商品を更新しました');
    }

    /**
     * 商品削除処理
     */
    public function destroy($id)
    {
        // ★ モデル側のメソッドに変更
        $product = Product::findProductOrFail($id);
        
        // モデル側のメソッドを呼び出して削除（画像削除もモデル側へ委譲）
        $product->deleteProduct();

        return redirect()->route('mypage.index')->with('success', '削除しました');
    }

    /**
     * お気に入り登録・解除処理
     */
    public function like(Product $product)
    {
        if (!Auth::check()) return redirect()->route('login');
        
        $user = Auth::user();
        $like = $product->likes()->where('user_id', $user->id);

        if ($like->exists()) {
            $like->delete();
            $message = 'いいねを解除しました。';
        } else {
            $product->likes()->create(['user_id' => $user->id]);
            $message = 'いいねしました！';
        }

        return back()->with('success', $message);
    }
}