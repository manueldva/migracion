<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('receptions', function (Blueprint $table) {
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('device_model_id')->nullable()->constrained('device_models')->nullOnDelete();
            
            // Make existing string columns nullable to allow transition
            $table->string('brand')->nullable()->change();
            $table->string('model')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('receptions', function (Blueprint $table) {
            $table->dropForeign(['brand_id']);
            $table->dropForeign(['device_model_id']);
            $table->dropColumn(['brand_id', 'device_model_id']);
            
            // Revert columns to not nullable (might fail if nulls exist)
            // $table->string('brand')->nullable(false)->change();
            // $table->string('model')->nullable(false)->change();
        });
    }
};
