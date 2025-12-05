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
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('reception_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users'); // Quién entrega
            
            $table->timestamp('delivered_at');
            $table->text('work_performed'); // Trabajo realizado
            $table->text('observations')->nullable();
            
            $table->decimal('service_cost', 10, 2)->default(0);
            $table->decimal('parts_cost', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            
            $table->boolean('is_repaired')->default(true);
            $table->integer('warranty_days')->default(30);
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('tenant_id');
            $table->unique(['tenant_id', 'reception_id']); // Una entrega por recepción
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
