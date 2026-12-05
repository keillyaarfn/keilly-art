<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('order_number')->unique();
            $table->string('customer_name');
            $table->string('email');
            $table->string('phone', 30);
            $table->text('shipping_address')->nullable();   // kosong jika semua item digital
            $table->decimal('subtotal', 14, 2);
            $table->decimal('total', 14, 2);
            // status ORDER (pemenuhan pesanan), terpisah dari status PAYMENT
            $table->enum('order_status', ['pending_payment', 'processing', 'completed', 'cancelled'])
                  ->default('pending_payment')->index();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            // nullOnDelete: jika artwork dihapus admin, riwayat order tetap ada (snapshot)
            $table->foreignId('artwork_id')->nullable()->constrained()->nullOnDelete();
            $table->string('artwork_title');                 // snapshot judul
            $table->decimal('unit_price', 12, 2);            // snapshot harga
            $table->unsignedInteger('quantity');
            $table->decimal('line_total', 14, 2);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('method', 50);
            $table->decimal('amount', 14, 2);
            $table->enum('payment_status', ['pending', 'submitted', 'verified', 'rejected'])
                  ->default('pending')->index();
            $table->text('reference_note')->nullable();
            $table->string('proof_image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
