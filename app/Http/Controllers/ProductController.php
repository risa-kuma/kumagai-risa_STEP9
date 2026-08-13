<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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
        $companies = Company::all();
        return view('products.create', compact('companies'));
    }

    /**
     * 商品登録処理
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255', // 自由入力用
            'price'        => 'required|integer|min:0|regex:/^[0-9]+$/',
            'stock'        => 'required|integer|min:0|regex:/^[0-9]+$/',
            'description'  => 'nullable|string',
            'img_path'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // 自由入力された会社名があれば処理
        if (!empty($validated['company_name'])) {
            $company = Company::firstOrCreate(['company_name' => $validated['company_name']]);
            $validated['company_id'] = $company->id;
        }

        if ($request->hasFile('img_path')) {
            $validated['img_path'] = $request->file('img_path')->store('products', 'public');
        }
        
        $validated['user_id'] = Auth::id();

        Product::create($validated);
        
        return redirect()->route('mypage.index')->with('success', '商品を登録しました');
    }

    /**
     * 商品詳細表示
     */
    public function show($id)
    {
        $product = Product::with('company')->findOrFail($id);
        
        $is_Like = false;
        if (Auth::check()) {
            $is_Like = $product->likes()->where('user_id', Auth::id())->exists();
        }
        return view('products.show', compact('product', 'is_Like'));
    }

    /**
     * 商品編集画面を表示
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $companies = Company::all();
        return view('products.edit', compact('product', 'companies'));
    }

    /**
     * 商品更新処理
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255', // 自由入力用
            'price'        => 'required|integer|min:0|regex:/^[0-9]+$/',
            'stock'        => 'required|integer|min:0|regex:/^[0-9]+$/',
            'description'  => 'nullable|string',
            'img_path'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product = Product::findOrFail($id);

        // 自由入力された会社名があれば処理
        if (!empty($validated['company_name'])) {
            $company = Company::firstOrCreate(['company_name' => $validated['company_name']]);
            $validated['company_id'] = $company->id;
        }

        if ($request->hasFile('img_path')) {
            if ($product->img_path) {
                Storage::disk('public')->delete($product->img_path);
            }
            $validated['img_path'] = $request->file('img_path')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('mypage.show', $product->id)->with('success', '商品を更新しました');
    }

    /**
     * 商品削除処理
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product->img_path) {
            Storage::disk('public')->delete($product->img_path);
        }
        $product->delete();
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