<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_ingestion_logs', function (Blueprint $table) {
            $table->id();
            $table->string('source');
            $table->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            $table->text('payload');
            $table->string('status')->default('received');
            $table->text('error_message')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_ingestion_logs');
    }
};
