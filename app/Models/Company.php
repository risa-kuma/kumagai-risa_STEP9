<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    // カラム名を 'company_name' に統一します
    protected $fillable = ['company_name'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * 会社名を更新するメソッド
     */
    public function updateName(string $newName): bool
    {
        $this->company_name = $newName;
        return $this->save();
    }
    /**
     * 全ての会社情報を取得する
     */
    public static function getAllCompanies()
    {
        return self::all();
    }
    /**
     * 会社名から既存データを取得するか、なければ新規作成する
     */
    public static function findOrCreateByName(string $companyName): self
    {
        return self::firstOrCreate(['company_name' => $companyName]);
    }
}