<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artworks', function (Blueprint $table) {
            $table->id();
            // restrictOnDelete: artist/kategori yang masih punya karya tidak bisa dihapus
            $table->foreignId('artist_id')->constrained()->restrictOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('title')->index();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->enum('product_type', ['physical', 'digital'])->default('physical')->index();
            $table->string('medium')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->decimal('price', 12, 2);              // decimal, bukan float
            $table->unsignedInteger('stock')->default(0); // unsigned = tidak bisa negatif
            $table->enum('status', ['draft', 'published'])->default('draft')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artworks');
    }
};
