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
        Schema::create('receptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->foreignId('equipment_type_id')->constrained('equipment_types');
            $table->foreignId('reason_id')->constrained('reasons');
            $table->foreignId('user_id')->nullable()->constrained('users'); // Técnico asignado
            
            $table->string('reception_number')->nullable(); // Número legible
            $table->text('description'); // Problema reportado
            $table->text('accessories')->nullable();
            $table->decimal('estimated_cost', 10, 2)->nullable();
            
            // Equipment details
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('imei')->nullable();
            $table->string('password')->nullable(); // Desbloqueo
            $table->string('battery_status')->nullable();
            $table->boolean('has_charger')->default(false);
            $table->boolean('turns_on')->default(false);
            
            $table->string('status')->default('waiting'); // waiting, in_diagnosis, pending_approval, approved, in_repair, repaired, delivered, cancelled
            $table->timestamp('status_changed_at')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('tenant_id');
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'client_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receptions');
    }
};
