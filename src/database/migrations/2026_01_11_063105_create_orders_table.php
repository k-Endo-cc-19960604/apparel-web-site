<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('id'); 
            $table->unsignedBigInteger('user_id'); 
            $table->unsignedBigInteger('total_price'); 
            $table->tinyInteger('status')->default(0); // ステータス: 0=未発送, 1=発送済み, 2=キャンセル
            $table->timestamps(); // created_at と updated_at

            // 外部キー制約（usersテーブルのidを参照）
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
