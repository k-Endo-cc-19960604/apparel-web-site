<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('id'); 
            $table->string('name', 255); 
            $table->string('description', 255)->nullable(); 
            $table->string('category', 255)->nullable(); 
            $table->unsignedBigInteger('price'); 
            $table->unsignedBigInteger('stock_quantity'); 
            $table->string('image_path')->nullable(); // ← 画像パスを追加
            $table->timestamps(); // created_at と updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
