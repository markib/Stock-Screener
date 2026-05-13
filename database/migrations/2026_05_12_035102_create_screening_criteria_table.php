<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('screening_criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('field');
            $table->enum('operator', ['gt', 'gte', 'lt', 'lte', 'eq', 'neq', 'between']);
            $table->decimal('value', 15, 4);
            $table->decimal('value_to', 15, 4)->nullable();
            $table->string('group_name')->default('default');
            $table->enum('condition', ['and', 'or'])->default('and');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('user_id');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('screening_criteria');
    }
};
