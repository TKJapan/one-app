<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // 親（restaurants）への外部キー。店が消えたらレビューも自動削除
            $table->foreignId('restaurant_id')
                  ->constrained()          // ->references('id')->on('restaurants') の短縮
                  ->cascadeOnDelete();

            $table->string('user_name', 255);
            $table->text('comment');
            $table->unsignedTinyInteger('rating'); // 1〜5 を想定

            $table->timestamps();

            // よく使う条件のための索引（任意）
            $table->index(['restaurant_id', 'rating']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
