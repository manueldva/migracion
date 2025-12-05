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
        Schema::create('cash_registers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users'); // Quién abre la caja
            
            $table->timestamp('opened_at');
            $table->timestamp('closed_at')->nullable();
            
            $table->decimal('initial_amount', 10, 2)->default(0);
            $table->decimal('final_amount', 10, 2)->nullable(); // Monto real contado
            $table->decimal('expected_amount', 10, 2)->nullable(); // Monto calculado por sistema
            $table->decimal('difference', 10, 2)->nullable();
            
            $table->string('status')->default('open'); // open, closed
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            $table->index('tenant_id');
            $table->index(['tenant_id', 'status']);
        });

        Schema::create('cash_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('cash_register_id')->constrained()->onDelete('cascade');
            
            $table->string('type'); // income, expense
            $table->decimal('amount', 10, 2);
            $table->string('concept');
            $table->string('payment_method_code')->nullable(); // cash, card, etc.
            
            // Polymorphic relation to source (Sale, Payment, Expense)
            $table->nullableMorphs('movementable');
            
            $table->timestamps();
            
            $table->index('tenant_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_tables');
    }
};
