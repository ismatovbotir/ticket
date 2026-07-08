<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('one_c_id')->unique();
            $table->string('sku')->unique();
            $table->string('name');
            $table->string('unit')->nullable();
            $table->foreignId('group_id')->nullable()->constrained()->nullOnDelete();
            $table->string('class_code')->nullable();
            $table->string('package_code')->nullable();
            $table->decimal('price', 10, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
