<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paths', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('label', 120);
            $table->string('emoji', 16)->nullable();
            $table->string('brand_color_a', 9)->nullable();
            $table->string('brand_color_b', 9)->nullable();
            $table->string('brand_color_c', 9)->nullable();
            $table->string('title', 200)->nullable();
            $table->text('intro')->nullable();
            $table->json('popular')->nullable();
            $table->json('steps')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paths');
    }
};
