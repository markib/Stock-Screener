<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_id')->constrained()->cascadeOnDelete();
            $table->decimal('price', 15, 4);
            $table->decimal('open', 15, 4)->nullable();
            $table->decimal('day_high', 15, 4)->nullable();
            $table->decimal('day_low', 15, 4)->nullable();
            $table->decimal('previous_close', 15, 4)->nullable();
            $table->bigInteger('volume');
            $table->decimal('price_change', 15, 4)->nullable();
            $table->decimal('percent_change', 10, 4)->nullable();
            $table->timestamp('timestamp');
            $table->timestamps();

            $table->index(['stock_id', 'timestamp']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_prices');
    }
};
