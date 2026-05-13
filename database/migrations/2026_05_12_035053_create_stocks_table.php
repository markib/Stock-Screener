<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->string('symbol', 10)->unique();
            $table->string('name');
            $table->string('sector')->nullable();
            $table->string('industry')->nullable();
            $table->decimal('market_cap', 20, 2)->nullable();
            $table->decimal('pe_ratio', 15, 2)->nullable();
            $table->decimal('dividend_yield', 10, 4)->nullable();
            $table->decimal('week_52_high', 15, 2)->nullable();
            $table->decimal('week_52_low', 15, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('symbol');
            $table->index('sector');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
