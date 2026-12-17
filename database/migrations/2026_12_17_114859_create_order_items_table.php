<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            // detail pesanan ikut terhapus saat pesanan dihapus
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            // menu yang pernah dipesan tidak boleh dihapus
            $table->foreignId('menu_id')->constrained('menus')->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('price');          // harga satuan saat dipesan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
