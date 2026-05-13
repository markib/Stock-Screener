<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('screening_criteria', function (Blueprint $table) {
            $table->json('criteria_data')->nullable()->after('name');
            $table->dropColumn(['field', 'operator', 'value', 'value_to', 'group_name', 'condition']);
        });
    }

    public function down(): void
    {
        Schema::table('screening_criteria', function (Blueprint $table) {
            $table->string('field');
            $table->enum('operator', ['gt', 'gte', 'lt', 'lte', 'eq', 'neq', 'between']);
            $table->decimal('value', 15, 4);
            $table->decimal('value_to', 15, 4)->nullable();
            $table->string('group_name')->default('default');
            $table->enum('condition', ['and', 'or'])->default('and');
            $table->dropColumn('criteria_data');
        });
    }
};