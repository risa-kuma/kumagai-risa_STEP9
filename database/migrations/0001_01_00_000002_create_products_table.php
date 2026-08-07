<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // 設計書順
            $table->unsignedBigInteger('company_id'); // 設計書順（NOT NULL）
            $table->string('product_name');
            $table->integer('price');
            $table->integer('stock'); // または ->default(0)
            $table->text('description'); // セミコロンを追加し、nullableはつけない
            $table->string('img_path');  // セミコロンを追加し、nullableはつけない
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};