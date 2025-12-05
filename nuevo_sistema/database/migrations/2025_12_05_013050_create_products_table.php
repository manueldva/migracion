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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_type_id')->nullable()->constrained('product_types');
            
            $table->string('code')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            
            $table->decimal('price', 10, 2)->default(0); // Precio venta público
            $table->decimal('price2', 10, 2)->nullable(); // Precio venta gremio/mayorista
            $table->decimal('cost_price', 10, 2)->default(0); // Precio costo
            
            $table->integer('stock')->default(0);
            $table->integer('min_stock')->default(0);
            
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('tenant_id');
            $table->index(['tenant_id', 'code']);
            $table->index(['tenant_id', 'name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
