<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'message',
    ];
    /**
     * お問い合わせデータを登録する
     */
    public static function createInquiry(array $data): self
    {
        return self::create($data);
    }
}