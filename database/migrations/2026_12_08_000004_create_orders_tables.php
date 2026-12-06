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
            $table->string('code', 20)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status', 20)->default('baru')->index();
            $table->string('customer_name', 120);
            $table->string('phone', 20);
            $table->text('address');
            $table->text('note')->nullable();
            $table->unsignedBigInteger('total')->default(0);
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            // produk/lapak bisa dihapus admin kelak, riwayat pesanan tetap utuh
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('stall_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name', 150);
            $table->string('stall_name', 120);
            $table->string('stall_whatsapp', 20)->nullable();
            $table->string('unit', 30);
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('quantity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
