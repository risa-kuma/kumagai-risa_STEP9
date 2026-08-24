<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Models\Sale;

class Product extends Model
{
    use HasFactory;

    // 対応するテーブル名
    protected $table = 'products';

    /**
     * 更新可能なカラム（ホワイトリスト）
     * 設計書のカラム名に合わせて修正しました
     */
    protected $fillable = [
        'user_id',
        'company_id',
        'product_name', // name から変更
        'price',
        'stock',
        'description',
        'img_path',     // image から変更
    ];

    /**
     * いいねリレーション
     */
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function company()
    {
        return $this->belongsTo(\App\Models\Company::class);
    }

    public function scopeFiltered($query, $name, $minPrice, $maxPrice)
    {
        return $query->when($name, fn($q) => $q->where('product_name', 'like', "%{$name}%"))
                     ->when($minPrice, fn($q) => $q->where('price', '>=', $minPrice))
                     ->when($maxPrice, fn($q) => $q->where('price', '<=', $maxPrice));
    }

    public function scopeOfUser($query, $userId)
    {
        return $query->where('user_id', $userId)->orderBy('id', 'asc');
    }

    public function scopeExcludeUser($query, $userId)
    {
        return $query->where('user_id', '!=', $userId);
    }

    /**
     * 購入確定処理（在庫の排他制御・減算・購入履歴の作成をトランザクション内で実行）
     */
    public static function processPurchase($productId, $userId, $quantity)
    {
        return DB::transaction(function () use ($productId, $userId, $quantity) {
            // 排他制御をかけて商品を取得
            $product = self::where('id', $productId)->lockForUpdate()->firstOrFail();

            // 在庫数のチェック
            if ($product->stock < $quantity) {
                throw new \Exception('在庫が不足しています。');
            }

            // 在庫を減らす
            $product->decrement('stock', $quantity);

            // 購入履歴（Sale）を作成
            return Sale::create([
                'user_id'    => $userId,
                'product_id' => $product->id,
                'quantity'   => $quantity,
            ]);
        });
    }
    /**
     * 商品を登録する
     */
    public static function createProduct(array $data, $imageFile = null)
    {
        if ($imageFile) {
            $data['img_path'] = $imageFile->store('products', 'public');
        }
        return self::create($data);
    }

    /**
     * 商品を更新する
     */
    public function updateProduct(array $data, $imageFile = null)
    {
        if ($imageFile) {
            if ($this->img_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($this->img_path);
            }
            $data['img_path'] = $imageFile->store('products', 'public');
        }

        return $this->update($data);
    }

    /**
     * 商品を削除する（画像も一緒に削除）
     */
    public function deleteProduct()
    {
        if ($this->img_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($this->img_path);
        }
        return $this->delete();
    }
    /**
     * ID指定で商品を取得する（見つからない場合は404エラー、companyリレーション付き）
     */
    public static function findProductOrFail($id): self
    {
        return self::with('company')->findOrFail($id);
    }
    /**
     * 指定したユーザーがお気に入り登録しているか判定する
     */
    public function isLikedBy($userId)
    {
        return $this->likes()->where('user_id', $userId)->exists();
    }

    /**
     * お気に入りの登録・解除を切り替える
     */
    public function toggleLike($userId)
    {
        $like = $this->likes()->where('user_id', $userId);

        if ($like->exists()) {
            $like->delete();
            return 'いいねを解除しました。';
        } else {
            $this->likes()->create(['user_id' => $userId]);
            return 'いいねしました！';
        }
    }
}