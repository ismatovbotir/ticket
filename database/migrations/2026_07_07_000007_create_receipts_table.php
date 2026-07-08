<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('location_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pos_id')->nullable()->constrained('pos')->nullOnDelete();
            $table->string('external_receipt_no')->nullable();
            $table->decimal('total_amount', 12, 2);
            $table->timestamp('sold_at');
            $table->timestamp('received_at');
            $table->text('raw_payload')->nullable();
            $table->timestamps();

            $table->index(['location_id', 'sold_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
