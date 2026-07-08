<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_suggestions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('location_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->decimal('suggested_quantity', 12, 3);
            $table->string('basis');
            $table->decimal('current_stock_snapshot', 12, 3);
            $table->decimal('avg_daily_sales', 12, 3)->nullable();
            $table->timestamp('computed_at');

            $table->unique(['location_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_suggestions');
    }
};
